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
 * Web service: progress of a user in a course.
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
 * Progress per section, unit and activity, for reports.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class get_user_progress extends external_api {
    /**
     * Parameters.
     *
     * @return external_function_parameters
     */
    public static function execute_parameters(): external_function_parameters {
        return new external_function_parameters([
            'courseid' => new external_value(PARAM_INT, 'Course id'),
            'userid' => new external_value(PARAM_INT, 'User id, 0 for the current user', VALUE_DEFAULT, 0),
        ]);
    }

    /**
     * Progress of the user.
     *
     * @param int $courseid
     * @param int $userid
     * @return array
     */
    public static function execute(int $courseid, int $userid = 0): array {
        global $USER;
        ['courseid' => $courseid, 'userid' => $userid] = self::validate_parameters(
            self::execute_parameters(),
            ['courseid' => $courseid, 'userid' => $userid]
        );
        self::validate_context(\context_course::instance($courseid));
        return api::get_user_progress($courseid, $userid ?: (int)$USER->id);
    }

    /**
     * Result.
     *
     * @return external_single_structure
     */
    public static function execute_returns(): external_single_structure {
        $figures = [
            'done' => new external_value(PARAM_INT, 'Completed activities'),
            'total' => new external_value(PARAM_INT, 'Tracked activities the user can open'),
            'percent' => new external_value(
                PARAM_INT,
                'Percentage, null when nothing is tracked',
                VALUE_REQUIRED,
                null,
                NULL_ALLOWED
            ),
        ];
        return new external_single_structure([
            'enabled' => new external_value(PARAM_BOOL, 'Whether completion is tracked in the course'),
        ] + $figures + [
            'sections' => new external_multiple_structure(new external_single_structure([
                'id' => new external_value(PARAM_INT, 'Section or unit id'),
            ] + $figures)),
            'activities' => new external_multiple_structure(new external_single_structure([
                'cmid' => new external_value(PARAM_INT, 'Course module id'),
                'completed' => new external_value(PARAM_BOOL, 'Whether it is completed'),
                'timecompleted' => new external_value(PARAM_INT, 'Completion time, 0 if not completed'),
            ])),
        ]);
    }
}
