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
 * Data for the course map.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_customtiles\local;

use core_courseformat\base as format_base;

/**
 * Exports the whole course structure (sections and activities) with their state.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class course_map {
    /**
     * Template data.
     *
     * @param format_base $format
     * @param bool $embedded true when shown inside the map panel (no page chrome around it)
     * @return array
     */
    public static function export(format_base $format, bool $embedded = false): array {
        $model = new course_data($format);
        $list = new activity_list($format, $model);
        $sections = [];
        foreach ($model->get_sections() as $tile) {
            $tile['activitylist'] = $tile['locked'] ? [] : $list->for_section($tile['num']);
            $tile['hasactivities'] = !empty($tile['activitylist']);
            // Units are listed under their section, each with its own activities.
            foreach ($tile['units'] as $index => $unit) {
                $tile['units'][$index]['activitylist'] = $unit['locked'] ? [] : $list->for_section($unit['num']);
                $tile['units'][$index]['hasactivities'] = !empty($tile['units'][$index]['activitylist']);
            }
            $sections[] = $tile;
        }
        $overall = $model->get_overall();
        return skin::for_format($format) + [
            'embedded' => $embedded,
            'title' => format_string($format->get_course()->fullname),
            'courseurl' => (new \moodle_url('/course/view.php', ['id' => $format->get_courseid()]))->out(false),
            'sections' => $sections,
            'hasoverall' => (bool)$overall,
            'overall' => $overall,
            'overalllabel' => $overall ? get_string(
                'sectionprogress',
                'format_customtiles',
                ['done' => $overall['done'], 'total' => $overall['total']]
            ) : '',
        ];
    }
}
