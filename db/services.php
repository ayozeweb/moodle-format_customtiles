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
 * Web services of format_customtiles.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$functions = [
    'format_customtiles_get_course_structure' => [
        'classname' => \format_customtiles\external\get_course_structure::class,
        'description' => 'Sections, units and activities of a course in Custom tiles format.',
        'type' => 'read',
        'capabilities' => 'format/customtiles:viewprogress',
    ],
    'format_customtiles_get_user_progress' => [
        'classname' => \format_customtiles\external\get_user_progress::class,
        'description' => 'Progress of a user per section, unit and activity. Other users need the capability.',
        'type' => 'read',
        'capabilities' => 'format/customtiles:viewprogress',
    ],
];
