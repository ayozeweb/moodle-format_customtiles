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
 * Follow-up report of the current user, for the course or for one section.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require_once(__DIR__ . '/../../../config.php');

$courseid = required_param('id', PARAM_INT);
$sectionid = optional_param('section', 0, PARAM_INT);
$course = get_course($courseid);
require_login($course);
$context = context_course::instance($courseid);
$courseurl = new moodle_url('/course/view.php', ['id' => $courseid]);
if ($course->format !== 'customtiles' || isguestuser()) {
    redirect($courseurl);
}

$params = ['id' => $courseid] + ($sectionid ? ['section' => $sectionid] : []);
$PAGE->set_url(new moodle_url('/course/format/customtiles/progress.php', $params));
$PAGE->set_context($context);
$PAGE->set_pagelayout('incourse');
$PAGE->add_body_class('fct-reportpage');

$report = \format_customtiles\local\progress_report::export(course_get_format($course), $sectionid);
if ($report === null) {
    redirect($courseurl);
}
$title = get_string('myprogress', 'format_customtiles');
$parts = array_filter([$title, $report['sectionname'], $report['coursename']]);
$PAGE->set_title(implode(' · ', array_map([\format_customtiles\local\text::class, 'plain'], $parts)));
$PAGE->set_heading($course->fullname);
$PAGE->navbar->add($title);

echo $OUTPUT->header();
echo $PAGE->get_renderer('format_customtiles')->render_from_template('format_customtiles/local/report', $report);
echo $OUTPUT->footer();
