<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

namespace format_customtiles\local;

use core_courseformat\base as format_base;
use format_customtiles\api;

/**
 * Follow-up report of the current user: the whole course or one section (module) or unit, printable.
 *
 * It only ever shows the user their own data.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class progress_report {
    /**
     * URL of the report.
     *
     * @param int $courseid
     * @param int $sectionid 0 for the whole course
     * @return string
     */
    public static function url(int $courseid, int $sectionid = 0): string {
        $params = ['id' => $courseid] + ($sectionid ? ['section' => $sectionid] : []);
        return (new \moodle_url('/course/format/customtiles/progress.php', $params))->out(false);
    }

    /**
     * Template data.
     *
     * @param format_base $format
     * @param int $sectionid section or unit, 0 for the whole course
     * @return array|null null when the section does not exist, is hidden or is locked for the user
     */
    public static function export(format_base $format, int $sectionid = 0): ?array {
        global $USER;
        $course = $format->get_course();
        $courseid = (int)$course->id;
        $model = new course_data($format);
        $totals = $model->get_overall();
        $items = $model->get_sections();
        if ($sectionid) {
            $item = $model->get_section_view($sectionid)['item'] ?? null;
            if (!$item || $item['locked']) {
                return null;
            }
            $items = [$item];
            $totals = $item['hasprogress'] ? ['done' => $item['done'], 'total' => $item['tracked'],
                'percent' => $item['percent']] : null;
        }

        $list = new activity_list($format, $model);
        $grades = self::get_grades($course);
        $assignments = api::get_course_assignments($courseid);
        $categories = [];
        $activitiesof = function (array $item) use ($list, $grades, $assignments, &$categories): array {
            if ($item['locked']) {
                return [];
            }
            $activities = $list->for_section($item['num']);
            foreach ($activities as &$activity) {
                $cmid = $activity['cmid'];
                $activity['completedon'] = $activity['completedtime']
                    ? userdate($activity['completedtime'], get_string('strftimedatefullshort', 'langconfig')) : '';
                $activity['grade'] = $activity['locked'] ? '' : ($grades[$cmid] ?? '');
                if (!isset($assignments[$cmid])) {
                    continue;
                }
                $badge = api::export_badge($assignments[$cmid]);
                $badge['label'] = get_string('catbadgelabel', 'format_customtiles', $badge['name']);
                $activity['badge'] = $badge;
                if ($activity['tracked']) {
                    $code = $badge['code'];
                    $categories[$code] ??= $badge + ['done' => 0, 'total' => 0];
                    $categories[$code]['total']++;
                    $categories[$code]['done'] += $activity['done'] ? 1 : 0;
                }
            }
            return $activities;
        };

        $sections = [];
        foreach ($items as $item) {
            $item = self::link($item, $courseid, $sectionid);
            $item['activitylist'] = $activitiesof($item);
            foreach ($item['units'] as $index => $unit) {
                $unit = self::link($unit, $courseid, $sectionid);
                $item['units'][$index] = ['activitylist' => $activitiesof($unit)] + $unit;
            }
            if ($item['num'] === 0 && !$item['tracked']) {
                // The general section usually holds announcements: without progress it says nothing here.
                continue;
            }
            $sections[] = $item;
        }
        foreach ($categories as &$category) {
            $category['progresslabel'] = get_string(
                'sectionprogress',
                'format_customtiles',
                ['done' => $category['done'], 'total' => $category['total']]
            );
        }
        unset($category);
        ksort($categories);

        return skin::for_format($format) + [
            'coursename' => format_string($course->fullname, true, ['context' => \context_course::instance($courseid)]),
            'courseurl' => (new \moodle_url('/course/view.php', ['id' => $courseid]))->out(false),
            'issection' => (bool)$sectionid,
            'sectionname' => $sectionid ? $items[0]['name'] : '',
            'allurl' => self::url($courseid),
            'fullname' => fullname($USER),
            'date' => userdate(time(), get_string('strftimedatetimeshort', 'langconfig')),
            'hastotals' => (bool)$totals,
            'totals' => $totals,
            'totalslabel' => $totals ? get_string('sectionprogress', 'format_customtiles', $totals) : '',
            'hascategories' => (bool)$categories,
            'categories' => array_values($categories),
            'hassections' => (bool)$sections,
            'sections' => $sections,
        ];
    }

    /**
     * Add the link to the report of a section or unit, unless it is the one being shown.
     *
     * @param array $item
     * @param int $courseid
     * @param int $current id of the section shown, 0 for the whole course
     * @return array
     */
    private static function link(array $item, int $courseid, int $current): array {
        $haslink = $item['hasprogress'] && !$item['locked'] && $item['id'] !== $current;
        $item['reporturl'] = $haslink ? self::url($courseid, $item['id']) : '';
        $item['reportlabel'] = $haslink
            ? get_string('reportsectionlink', 'format_customtiles', text::plain((string)$item['name'])) : '';
        return $item;
    }

    /**
     * Grades of the user the gradebook lets them see, for all the activities of the course in two queries.
     *
     * @param \stdClass $course
     * @return string[] cmid => formatted grade
     */
    private static function get_grades(\stdClass $course): array {
        global $CFG, $DB, $USER;
        require_once($CFG->libdir . '/gradelib.php');
        if (empty($course->showgrades) || !has_capability('moodle/grade:view', \context_course::instance($course->id))) {
            return [];
        }
        $items = \grade_item::fetch_all(['courseid' => $course->id, 'itemtype' => 'mod', 'itemnumber' => 0]);
        if (!$items) {
            return [];
        }
        [$insql, $params] = $DB->get_in_or_equal(array_keys($items), SQL_PARAMS_NAMED);
        $records = $DB->get_records_select(
            'grade_grades',
            "userid = :userid AND itemid $insql",
            $params + ['userid' => $USER->id]
        );
        $instances = get_fast_modinfo($course)->get_instances();
        $out = [];
        foreach ($records as $record) {
            $item = $items[$record->itemid];
            $cm = $instances[$item->itemmodule][$item->iteminstance] ?? null;
            if (!$cm || $record->finalgrade === null || $item->needsupdate) {
                continue;
            }
            $grade = new \grade_grade($record, false);
            $grade->grade_item = $item;
            if ($grade->is_hidden() || (int)$item->gradetype === GRADE_TYPE_NONE) {
                continue;
            }
            $out[(int)$cm->id] = grade_format_gradevalue($grade->finalgrade, $item, true);
        }
        return $out;
    }
}
