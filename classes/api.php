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

/**
 * Public API: activity categories, course structure and progress.
 *
 * Other plugins (for example local_customreport) can use this class to read the categories assigned to the
 * activities of a course, its structure and the progress of its students. The contract is in docs/api.md.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_customtiles;

use format_customtiles\local\color;
use format_customtiles\local\course_data;
use format_customtiles\local\section_style;
use format_customtiles\local\text;

/**
 * Activity categories, course structure and progress API.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class api {
    /** @var array[] The SEPE preset: code => [name string id, colour, icon]. */
    public const SEPE_PRESET = [
        'AF' => ['sepe_af', '#1d4ed8', 'book-open'],
        'AE' => ['sepe_ae', '#b45309', 'pen-to-square'],
        'PP' => ['sepe_pp', '#0f766e', 'wrench'],
        'PO' => ['sepe_po', '#7e22ce', 'clipboard-check'],
    ];

    /**
     * All categories ordered for display.
     *
     * @return \stdClass[] indexed by id
     */
    public static function get_categories(): array {
        global $DB;
        return $DB->get_records('format_customtiles_cat', null, 'sortorder, code');
    }

    /**
     * One category by code.
     *
     * @param string $code
     * @return \stdClass|null
     */
    public static function get_category_by_code(string $code): ?\stdClass {
        global $DB;
        return $DB->get_record('format_customtiles_cat', ['code' => $code]) ?: null;
    }

    /**
     * Categories assigned to the activities of a course, in one query.
     *
     * @param int $courseid
     * @return array[] cmid => ['id', 'code', 'name', 'color', 'icon']
     */
    public static function get_course_assignments(int $courseid): array {
        global $DB;
        $cache = \cache::make('format_customtiles', 'assignments');
        $cached = $cache->get($courseid);
        if (is_array($cached)) {
            return $cached;
        }
        $rows = $DB->get_records_sql(
            "SELECT m.cmid, c.id, c.code, c.name, c.color, c.icon
               FROM {format_customtiles_cmcat} m
               JOIN {format_customtiles_cat} c ON c.id = m.categoryid
              WHERE m.courseid = :courseid",
            ['courseid' => $courseid]
        );
        $out = [];
        foreach ($rows as $row) {
            $out[(int)$row->cmid] = [
                'id' => (int)$row->id, 'code' => $row->code, 'name' => format_string($row->name),
                'color' => $row->color, 'icon' => $row->icon,
            ];
        }
        $cache->set($courseid, $out);
        return $out;
    }

    /**
     * Assign (or clear, with null) the category of an activity.
     *
     * The caller needs format/customtiles:assigncategories in the course, and the activity must belong to it.
     *
     * @param int $courseid
     * @param int $cmid
     * @param int|null $categoryid
     * @param bool $checkcapability false only for trusted internal callers (restore)
     */
    public static function set_activity_category(
        int $courseid,
        int $cmid,
        ?int $categoryid,
        bool $checkcapability = true
    ): void {
        global $DB;
        if ($checkcapability) {
            require_capability('format/customtiles:assigncategories', \context_course::instance($courseid));
        }
        if (!$DB->record_exists('course_modules', ['id' => $cmid, 'course' => $courseid])) {
            throw new \coding_exception('The activity does not belong to the course');
        }
        if ($categoryid && !$DB->record_exists('format_customtiles_cat', ['id' => $categoryid])) {
            throw new \coding_exception('Unknown activity category');
        }
        \cache::make('format_customtiles', 'assignments')->delete($courseid);
        $existing = $DB->get_record('format_customtiles_cmcat', ['cmid' => $cmid]);
        if (!$categoryid) {
            if ($existing) {
                $DB->delete_records('format_customtiles_cmcat', ['id' => $existing->id]);
            }
            return;
        }
        if ($existing) {
            if ((int)$existing->categoryid !== $categoryid) {
                $DB->update_record('format_customtiles_cmcat', (object)[
                    'id' => $existing->id, 'categoryid' => $categoryid, 'timemodified' => time()]);
            }
        } else {
            $DB->insert_record('format_customtiles_cmcat', (object)[
                'courseid' => $courseid, 'cmid' => $cmid, 'categoryid' => $categoryid, 'timemodified' => time()]);
        }
    }

    /**
     * Create or update a category.
     *
     * @param \stdClass $data code, name, color, icon (id to update)
     * @param bool $checkcapability false only for trusted internal callers
     * @return int id
     */
    public static function save_category(\stdClass $data, bool $checkcapability = true): int {
        global $DB;
        self::require_manage($checkcapability);
        $now = time();
        $icon = (string)($data->icon ?? '');
        $record = (object)[
            'code' => \core_text::substr(preg_replace('/[^A-Za-z0-9_-]/', '', strtoupper(trim($data->code))), 0, 20),
            'name' => \core_text::substr(trim(clean_param($data->name, PARAM_TEXT)), 0, 100),
            'color' => color::normalise($data->color ?? '') ?? '#1d4ed8',
            'icon' => isset(section_style::get_icons()[$icon]) ? $icon : '',
            'timemodified' => $now,
        ];
        if (!empty($data->id)) {
            $record->id = $data->id;
            \cache::make('format_customtiles', 'assignments')->purge();
            $DB->update_record('format_customtiles_cat', $record);
            return (int)$data->id;
        }
        $record->sortorder = (int)$DB->get_field_sql('SELECT COALESCE(MAX(sortorder), 0) + 1 FROM {format_customtiles_cat}');
        $record->timecreated = $now;
        return (int)$DB->insert_record('format_customtiles_cat', $record);
    }

    /**
     * Delete a category and its assignments.
     *
     * @param int $id
     */
    public static function delete_category(int $id): void {
        global $DB;
        self::require_manage(true);
        \cache::make('format_customtiles', 'assignments')->purge();
        $DB->delete_records('format_customtiles_cmcat', ['categoryid' => $id]);
        $DB->delete_records('format_customtiles_cat', ['id' => $id]);
    }

    /**
     * Load the SEPE preset (AF, AE, PP, PO); existing codes are left untouched.
     *
     * @return int number of categories created
     */
    public static function load_sepe_preset(): int {
        self::require_manage(true);
        $created = 0;
        foreach (self::SEPE_PRESET as $code => [$stringid, $colour, $icon]) {
            if (self::get_category_by_code($code)) {
                continue;
            }
            self::save_category((object)[
                'code' => $code, 'name' => get_string($stringid, 'format_customtiles'), 'color' => $colour, 'icon' => $icon]);
            $created++;
        }
        return $created;
    }

    /**
     * Managing the site-wide categories needs format/customtiles:managecategories.
     *
     * @param bool $check
     */
    private static function require_manage(bool $check): void {
        if ($check) {
            require_capability('format/customtiles:managecategories', \context_system::instance());
        }
    }

    /**
     * Structure of a course: its sections, each followed by its units, with their activities.
     *
     * @param int $courseid
     * @param bool $checkcapability false only for trusted internal callers (reports with their own permissions,
     *                              scheduled tasks): they get the hidden sections and activities as well
     * @return array[] sections ['id', 'num', 'parentid' (0 for sections), 'name', 'visible', 'minutes',
     *                 'activities' => [['cmid', 'modname', 'name', 'visible', 'tracked', 'category' (code or '')]]]
     */
    public static function get_course_structure(int $courseid, bool $checkcapability = true): array {
        $format = self::require_format($courseid);
        $context = \context_course::instance($courseid);
        $seehiddensections = true;
        $seehiddenactivities = true;
        if ($checkcapability) {
            require_capability('format/customtiles:viewprogress', $context);
            $seehiddensections = has_capability('moodle/course:viewhiddensections', $context);
            $seehiddenactivities = has_capability('moodle/course:viewhiddenactivities', $context);
        }
        $modinfo = get_fast_modinfo($courseid);
        $completion = new \completion_info($modinfo->get_course());
        $categories = self::get_course_assignments($courseid);

        $export = function (
            \section_info $section,
            int $parentid
        ) use (
            $format,
            $modinfo,
            $completion,
            $categories,
            $seehiddenactivities
        ): array {
            $activities = [];
            foreach ($modinfo->sections[$section->section] ?? [] as $cmid) {
                $cm = $modinfo->cms[$cmid];
                if (!$cm->url || $cm->get_delegated_section_info() || (!$cm->visible && !$seehiddenactivities)) {
                    continue;
                }
                $activities[] = [
                    'cmid' => (int)$cm->id,
                    'modname' => $cm->modname,
                    'name' => text::plain($cm->get_formatted_name()),
                    'visible' => (bool)$cm->visible,
                    'tracked' => $completion->is_enabled($cm) != COMPLETION_TRACKING_NONE,
                    'category' => $categories[(int)$cm->id]['code'] ?? '',
                ];
            }
            return [
                'id' => (int)$section->id,
                'num' => (int)$section->section,
                'parentid' => $parentid,
                'name' => text::plain((string)$format->get_section_name($section)),
                'visible' => (bool)$section->visible,
                'minutes' => (int)(section_style::export($section, (int)$modinfo->get_course_id())['minutes'] ?? 0),
                'activities' => $activities,
            ];
        };

        $out = [];
        foreach ($modinfo->get_listed_section_info_all() as $num => $section) {
            if (!$section->visible && !$seehiddensections) {
                continue;
            }
            $out[] = $export($section, 0);
            foreach ($modinfo->sections[$num] ?? [] as $cmid) {
                $unit = $modinfo->cms[$cmid]->get_delegated_section_info();
                if ($unit && ($unit->visible || $seehiddensections)) {
                    $out[] = $export($unit, (int)$section->id);
                }
            }
        }
        return $out;
    }

    /**
     * Whether the current user may see the progress of a user in a course: their own, or that of the
     * participants of their groups with format/customtiles:viewprogress.
     *
     * @param int $courseid
     * @param int $userid
     * @return bool
     */
    public static function can_view_progress(int $courseid, int $userid): bool {
        global $CFG, $USER;
        require_once($CFG->libdir . '/grouplib.php');
        if (!isloggedin() || isguestuser() || isguestuser($userid)) {
            return false;
        }
        $context = \context_course::instance($courseid);
        if (!is_enrolled($context, $userid)) {
            return false;
        }
        if ((int)$USER->id === $userid) {
            return true;
        }
        return has_capability('format/customtiles:viewprogress', $context)
            && groups_user_groups_visible(get_course($courseid), $userid);
    }

    /**
     * Progress of a user in a course, with the same figures the user sees on the course page.
     *
     * Only what the user can open is counted. The figures of a section include those of its units, so
     * sections and units must not be added together.
     *
     * @param int $courseid
     * @param int $userid
     * @param bool $checkcapability false only for trusted internal callers (reports with their own permissions,
     *                              scheduled tasks)
     * @return array ['enabled' (completion is on), 'done', 'total', 'percent' (null when nothing is tracked),
     *               'sections' => [['id', 'done', 'total', 'percent']],
     *               'activities' => [['cmid', 'completed', 'timecompleted' (0 if not completed)]]]
     */
    public static function get_user_progress(int $courseid, int $userid, bool $checkcapability = true): array {
        global $DB;
        $format = self::require_format($courseid);
        if ($checkcapability && !self::can_view_progress($courseid, $userid)) {
            throw new \required_capability_exception(
                \context_course::instance($courseid),
                'format/customtiles:viewprogress',
                'nopermissions',
                ''
            );
        }
        $model = new course_data($format, $userid);
        $progress = $model->get_progress();
        $percent = fn(int $done, int $total): ?int => $total ? (int)floor(100 * $done / $total) : null;

        $sections = [];
        foreach (get_fast_modinfo($courseid, $userid)->get_section_info_all() as $num => $section) {
            $row = $progress['sections'][$num] ?? null;
            if (!$row) {
                continue;
            }
            $sections[] = ['id' => (int)$section->id, 'done' => $row['done'], 'total' => $row['tracked'],
                'percent' => $percent($row['done'], $row['tracked'])];
        }

        $activities = [];
        if ($model->has_tracking()) {
            $times = $DB->get_records_sql_menu(
                "SELECT cmc.coursemoduleid, cmc.timemodified
                   FROM {course_modules_completion} cmc
                   JOIN {course_modules} cm ON cm.id = cmc.coursemoduleid
                  WHERE cm.course = :courseid AND cmc.userid = :userid",
                ['courseid' => $courseid, 'userid' => $userid]
            );
            $pending = array_flip($progress['pending']);
            $cms = get_fast_modinfo($courseid)->cms;
            $completion = new \completion_info($format->get_course());
            foreach ($progress['all'] as $cmid) {
                if (!isset($cms[$cmid]) || !$completion->is_enabled($cms[$cmid])) {
                    continue;
                }
                $completed = !isset($pending[$cmid]);
                $activities[] = ['cmid' => $cmid, 'completed' => $completed,
                    'timecompleted' => $completed ? (int)($times[$cmid] ?? 0) : 0];
            }
        }
        return [
            'enabled' => $model->has_tracking(),
            'done' => $progress['done'],
            'total' => $progress['tracked'],
            'percent' => $percent($progress['done'], $progress['tracked']),
            'sections' => $sections,
            'activities' => $activities,
        ];
    }

    /**
     * The format object of a course that uses Custom tiles.
     *
     * @param int $courseid
     * @return \core_courseformat\base
     */
    private static function require_format(int $courseid): \core_courseformat\base {
        global $CFG;
        require_once($CFG->dirroot . '/course/lib.php');
        require_once($CFG->libdir . '/completionlib.php');
        $format = course_get_format($courseid);
        if ($format->get_format() !== 'customtiles') {
            throw new \moodle_exception('notcustomtiles', 'format_customtiles');
        }
        return $format;
    }

    /**
     * Badge presentation of a category: background and a readable foreground.
     *
     * @param array|\stdClass $category
     * @return array
     */
    public static function export_badge($category): array {
        $category = (array)$category;
        $bg = color::normalise($category['color'] ?? '') ?? '#1d4ed8';
        return [
            'code' => $category['code'], 'name' => text::plain((string)$category['name']), 'icon' => $category['icon'] ?? '',
            'hasicon' => !empty($category['icon']), 'style' => '--fct-cat-bg:' . $bg . ';--fct-cat-fg:' . color::readable_on($bg),
        ];
    }
}
