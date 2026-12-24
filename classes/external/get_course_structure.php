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
 * Web service: structure of a course.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_customtiles\external;

use core_external\external_api;
use core_external\external_function_parameters;
use core_external\external_multiple_structure;
use core_external\external_single_structure;
use core_external\external_value;
use format_customtiles\api;

/**
 * Sections, units and activities of a course, for reports.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class get_course_structure extends external_api {
    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'courseid' => new external_value(PARAM_INT, 'Course id'),
        ]);
    }

    /**
     * Structure of the course.
     *
     * @param int $courseid
     * @return array
     */
    public static function execute(int $courseid): array {
        ['courseid' => $courseid] = self::validate_parameters(self::execute_parameters(), ['courseid' => $courseid]);
        self::validate_context(\context_course::instance($courseid));
        return ['sections' => api::get_course_structure($courseid)];
    }

    /**
     * Result.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        return new external_single_structure([
            'sections' => new external_multiple_structure(new external_single_structure([
                'id' => new external_value(PARAM_INT, 'Section id'),
                'num' => new external_value(PARAM_INT, 'Section number'),
                'parentid' => new external_value(PARAM_INT, 'Id of the section that contains this unit, 0 for sections'),
                'name' => new external_value(PARAM_TEXT, 'Name'),
                'visible' => new external_value(PARAM_BOOL, 'Whether students can see it'),
                'minutes' => new external_value(PARAM_INT, 'Estimated time in minutes, 0 if not set'),
                'activities' => new external_multiple_structure(new external_single_structure([
                    'cmid' => new external_value(PARAM_INT, 'Course module id'),
                    'modname' => new external_value(PARAM_PLUGIN, 'Activity type'),
                    'name' => new external_value(PARAM_TEXT, 'Name'),
                    'visible' => new external_value(PARAM_BOOL, 'Whether students can see it'),
                    'tracked' => new external_value(PARAM_BOOL, 'Whether its completion is tracked'),
                    'category' => new external_value(PARAM_ALPHANUMEXT, 'Category code, empty without category'),
                ])),
            ])),
        ]);
    }
}
