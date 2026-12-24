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
 * Tests for the progress report, the list of activities and the notice about missing tracking.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_customtiles;

use format_customtiles\local\course_data;
use format_customtiles\local\course_map;
use format_customtiles\local\progress_report;
use format_customtiles\local\tracking_check;

/**
 * Progress report tests.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \format_customtiles\local\progress_report
 * @covers     \format_customtiles\local\activity_list
 * @covers     \format_customtiles\local\course_map
 * @covers     \format_customtiles\local\tracking_check
 */
final class progress_report_test extends \advanced_testcase {
    /**
     * Course with a page and an assignment in section 1, a unit in it with one page, and a page in section 2.
     *
     * @return array [course, student, activities by key, unit section record]
     */
    private function setup_course(): array {
        global $DB;
        $gen = $this->getDataGenerator();
        $course = $gen->create_course(
            ['format' => 'customtiles', 'numsections' => 3, 'enablecompletion' => 1],
            ['createsections' => true]
        );
        $student = $gen->create_and_enrol($course, 'student');
        $manual = ['course' => $course->id, 'completion' => COMPLETION_TRACKING_MANUAL];
        $mods = [
            'page' => $gen->create_module('page', $manual + ['section' => 1, 'name' => 'Page one']),
            'assign' => $gen->create_module('assign', $manual + ['section' => 1, 'name' => 'Essay', 'grade' => 10]),
        ];
        $sub = $gen->create_module('subsection', ['course' => $course->id, 'section' => 1, 'name' => 'Unit A']);
        $unit = $DB->get_record('course_sections', ['course' => $course->id, 'component' => 'mod_subsection',
            'itemid' => $sub->id], '*', MUST_EXIST);
        $mods['unitpage'] = $gen->create_module('page', $manual + ['section' => $unit->section, 'name' => 'Unit page']);
        $mods['other'] = $gen->create_module('page', $manual + ['section' => 2, 'name' => 'Page two']);
        return [$course, $student, $mods, $unit];
    }

    /**
     * Mark an activity as done by a user.
     *
     * @param \stdClass $course
     * @param \stdClass $mod
     * @param \stdClass $user
     */
    private function complete(\stdClass $course, \stdClass $mod, \stdClass $user): void {
        $cm = get_fast_modinfo($course->id)->get_cm($mod->cmid);
        (new \completion_info(get_course($course->id)))->update_state($cm, COMPLETION_COMPLETE, $user->id);
    }

    /**
     * Id of a section.
     *
     * @param \stdClass $course
     * @param int $num
     * @return int
     */
    private function sectionid(\stdClass $course, int $num): int {
        return (int)get_fast_modinfo($course->id)->get_section_info($num)->id;
    }

    /**
     * Restrict a section or activity with date conditions in the future.
     *
     * @param string $table course_sections or course_modules
     * @param int $id
     * @param int $courseid
     * @param int $conditions how many
     * @param bool $show whether students see it with the reason
     */
    private function restrict(string $table, int $id, int $courseid, int $conditions = 1, bool $show = true): void {
        global $DB;
        $c = [];
        for ($i = 1; $i <= $conditions; $i++) {
            $c[] = (object)['type' => 'date', 'd' => '>=', 't' => time() + $i * WEEKSECS];
        }
        $DB->set_field($table, 'availability', json_encode(['op' => '&', 'c' => $c,
            'showc' => array_fill(0, $conditions, $show)]), ['id' => $id]);
        rebuild_course_cache($courseid, true);
    }

    /**
     * Render a template with the format's renderer.
     *
     * @param string $name
     * @param array $data
     * @return string
     */
    private function render(string $name, array $data): string {
        global $PAGE;
        return $PAGE->get_renderer('format_customtiles')->render_from_template('format_customtiles/local/' . $name, $data);
    }

    /**
     * Whole course: totals, sections with their units, completion dates, grades and categories.
     */
    public function test_course_report(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        api::load_sepe_preset();
        [$course, $student, $mods] = $this->setup_course();
        $other = $this->getDataGenerator()->create_and_enrol($course, 'student');
        $ae = (int)api::get_category_by_code('AE')->id;
        api::set_activity_category((int)$course->id, (int)$mods['assign']->cmid, $ae);
        api::set_activity_category((int)$course->id, (int)$mods['other']->cmid, $ae);
        $this->complete($course, $mods['assign'], $student);
        $this->complete($course, $mods['page'], $other);
        grade_update('mod/assign', $course->id, 'mod', 'assign', $mods['assign']->id, 0, [
            $student->id => (object)['userid' => $student->id, 'rawgrade' => 8],
            $other->id => (object)['userid' => $other->id, 'rawgrade' => 3],
        ]);
        grade_regrade_final_grades($course->id);

        $this->setUser($student);
        $report = progress_report::export(course_get_format($course->id));
        $this->assertSame(['done' => 1, 'total' => 4, 'percent' => 25], $report['totals']);
        // The general section has nothing tracked and is left out.
        $this->assertSame([1, 2, 3], array_column($report['sections'], 'num'));
        [$page, $assign] = $report['sections'][0]['activitylist'];
        $this->assertFalse($page['done']);
        $this->assertSame('', $page['completedon']);
        $this->assertTrue($assign['done']);
        $this->assertNotSame('', $assign['completedon']);
        $this->assertSame('8.00', $assign['grade']);
        $this->assertSame('AE', $assign['badge']['code']);
        $this->assertCount(1, $report['categories']);
        $this->assertSame('1 of 2 completed', $report['categories'][0]['progresslabel']);
        $unit = $report['sections'][0]['units'][0];
        $this->assertSame('Unit page', $unit['activitylist'][0]['name']);
        $this->assertNotSame('', $unit['reporturl']);

        $html = $this->render('report', $report);
        $this->assertStringContainsString('Grade: 8.00', $html);
        $this->assertStringContainsString(fullname($student), $html);
        $this->assertStringNotContainsString(fullname($other), $html);
    }

    /**
     * Report of one section and of one unit.
     */
    public function test_section_and_unit_report(): void {
        $this->resetAfterTest();
        [$course, $student, $mods, $unit] = $this->setup_course();
        $this->complete($course, $mods['unitpage'], $student);
        $this->setUser($student);
        $format = course_get_format($course->id);

        $report = progress_report::export($format, $this->sectionid($course, 1));
        $this->assertTrue($report['issection']);
        $this->assertCount(1, $report['sections']);
        $this->assertSame(['done' => 1, 'total' => 3, 'percent' => 33], $report['totals']);
        $this->assertSame('', $report['sections'][0]['reporturl']);

        $report = progress_report::export($format, (int)$unit->id);
        $this->assertSame('Unit A', $report['sectionname']);
        $this->assertSame(100, $report['totals']['percent']);

        // A section without tracked activities has a report that says so.
        $report = progress_report::export($format, $this->sectionid($course, 3));
        $this->assertFalse($report['hastotals']);
        $this->assertStringContainsString('There is no progress to show', $this->render('report', $report));
    }

    /**
     * No report for sections that are locked, hidden or of another course.
     */
    public function test_no_report_for_closed_sections(): void {
        $this->resetAfterTest();
        [$course, $student] = $this->setup_course();
        $foreign = $this->getDataGenerator()->create_course(
            ['format' => 'customtiles', 'numsections' => 1],
            ['createsections' => true]
        );
        $this->restrict('course_sections', $this->sectionid($course, 1), (int)$course->id);
        \core_courseformat\formatactions::section($course->id)->set_visibility(
            get_fast_modinfo($course->id)->get_section_info(2),
            false
        );
        $this->setUser($student);
        $format = course_get_format($course->id);
        $this->assertNull(progress_report::export($format, $this->sectionid($course, 1)));
        $this->assertNull(progress_report::export($format, $this->sectionid($course, 2)));
        $this->assertNull(progress_report::export($format, $this->sectionid($foreign, 1)));
        $this->assertNull(progress_report::export($format, 999999));
    }

    /**
     * Grades follow the gradebook: hidden grades and courses that do not show grades.
     */
    public function test_hidden_grades(): void {
        $this->resetAfterTest();
        [$course, $student, $mods] = $this->setup_course();
        grade_update('mod/assign', $course->id, 'mod', 'assign', $mods['assign']->id, 0, (object)[
            'userid' => $student->id, 'rawgrade' => 8]);
        grade_regrade_final_grades($course->id);
        $grade = function () use ($course, $student): string {
            $this->setUser($student);
            $report = progress_report::export(course_get_format($course->id));
            return $report['sections'][0]['activitylist'][1]['grade'];
        };
        $this->assertSame('8.00', $grade());

        $item = \grade_item::fetch(['courseid' => $course->id, 'itemmodule' => 'assign',
            'iteminstance' => $mods['assign']->id]);
        $item->set_hidden(1, true);
        $this->assertSame('', $grade());

        $item->set_hidden(0, true);
        $this->assertSame('8.00', $grade());
        update_course((object)['id' => $course->id, 'showgrades' => 0]);
        $this->assertSame('', $grade());
    }

    /**
     * Restricted activities are listed as locked with their reason; those hidden entirely are not listed.
     */
    public function test_restricted_activities(): void {
        $this->resetAfterTest();
        [$course, $student, $mods] = $this->setup_course();
        $this->restrict('course_modules', (int)$mods['page']->cmid, (int)$course->id, 2);
        $this->restrict('course_modules', (int)$mods['other']->cmid, (int)$course->id, 1, false);
        $this->setUser($student);
        $map = course_map::export(course_get_format($course->id));
        $page = $map['sections'][1]['activitylist'][0];
        $this->assertSame('Page one', $page['name']);
        $this->assertTrue($page['locked']);
        $this->assertSame('locked', $page['state']);
        $this->assertSame('', $page['url']);
        $this->assertStringContainsString('It is after', $page['reason']);
        $this->assertFalse($map['sections'][1]['activitylist'][1]['locked']);
        $this->assertSame([], $map['sections'][2]['activitylist']);
        $this->assertStringContainsString('It is after', $this->render('map', $map));
    }

    /**
     * A section locked by several conditions, one of them on an activity, shows every reason in plain words.
     */
    public function test_section_with_several_restrictions(): void {
        global $DB;
        $this->resetAfterTest();
        [$course, $student, $mods] = $this->setup_course();
        $availability = ['op' => '&', 'showc' => [true, true], 'c' => [
            ['type' => 'date', 'd' => '>=', 't' => time() + WEEKSECS],
            ['type' => 'completion', 'cm' => (int)$mods['page']->cmid, 'e' => COMPLETION_COMPLETE],
        ]];
        $DB->set_field('course_sections', 'availability', json_encode($availability), ['id' => $this->sectionid($course, 2)]);
        rebuild_course_cache($course->id, true);
        $this->setUser($student);
        $section = (new course_data(course_get_format($course->id)))->get_sections()[2];
        $this->assertTrue($section['locked']);
        $this->assertStringContainsString('It is after', $section['reason']);
        $this->assertStringContainsString('Page one', $section['reason']);
        $this->assertStringNotContainsString('AVAILABILITY_', $section['reason']);
    }

    /**
     * The notice tells apart the site setting, the course setting and the sections without tracked activities.
     */
    public function test_tracking_notice(): void {
        global $CFG;
        $this->resetAfterTest();
        $this->setAdminUser();
        [$course] = $this->setup_course();
        $notice = function () use ($course): ?array {
            $format = course_get_format($course->id);
            return tracking_check::export(new course_data($format), $format->get_course());
        };
        // Every section with activities has at least one tracked; the empty one does not count.
        $this->assertNull($notice());

        $this->getDataGenerator()->create_module('page', ['course' => $course->id, 'section' => 3]);
        $data = $notice();
        $this->assertCount(1, $data['sections']);
        $this->assertStringContainsString('/course/bulkcompletion.php', $data['url']);
        $this->assertStringContainsString('Set up completion', $this->render('trackingnotice', $data));

        update_course((object)['id' => $course->id, 'enablecompletion' => 0]);
        $this->assertStringContainsString('/course/edit.php', $notice()['url']);

        $CFG->enablecompletion = 0;
        $this->assertSame('', $notice()['url']);
    }
}
