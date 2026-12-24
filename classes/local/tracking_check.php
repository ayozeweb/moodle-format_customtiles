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
 * Notice for teachers when the progress of the course cannot be measured.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_customtiles\local;

/**
 * Finds out why progress is missing: site setting, course setting or sections without tracked activities.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class tracking_check {
    /** @var int Sections named in the notice; the rest are counted. */
    private const MAX_NAMES = 5;

    /**
     * Template data of the notice.
     *
     * @param course_data $model
     * @param \stdClass $course
     * @return array|null null when there is nothing to say
     */
    public static function export(course_data $model, \stdClass $course): ?array {
        global $CFG;
        // Every key is set: in Mustache a missing one would take the value of the page around the notice.
        $notice = ['text' => '', 'hassections' => false, 'sections' => [], 'more' => '', 'url' => '', 'linktext' => ''];
        if (empty($CFG->enablecompletion)) {
            return ['text' => get_string('trackingoffsite', 'format_customtiles')] + $notice;
        }
        if (empty($course->enablecompletion)) {
            return [
                'text' => get_string('trackingoffcourse', 'format_customtiles'),
                'url' => (new \moodle_url('/course/edit.php', ['id' => $course->id]))->out(false),
                'linktext' => get_string('trackingcoursesettings', 'format_customtiles'),
            ] + $notice;
        }
        $names = [];
        foreach ($model->get_sections() as $section) {
            // The general section usually holds announcements and guides, which are not tracked.
            if ($section['num'] === 0) {
                continue;
            }
            foreach (array_merge([$section], $section['units']) as $item) {
                if ($item['activities'] > 0 && $item['tracked'] === 0) {
                    $names[] = $item['name'];
                }
            }
        }
        if (!$names) {
            return null;
        }
        $more = count($names) - self::MAX_NAMES;
        return [
            'text' => get_string('trackingmissing', 'format_customtiles'),
            'hassections' => true,
            'sections' => array_slice($names, 0, self::MAX_NAMES),
            'more' => $more > 0 ? get_string('trackingmore', 'format_customtiles', $more) : '',
            'url' => (new \moodle_url('/course/bulkcompletion.php', ['id' => $course->id]))->out(false),
            'linktext' => get_string('trackingactivities', 'format_customtiles'),
        ];
    }
}
