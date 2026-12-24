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
 * Tests for the course structure and progress API and its web services.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_customtiles;

use core_external\external_api;
use format_customtiles\external\get_course_structure;
use format_customtiles\external\get_user_progress;

/**
 * Course structure and progress API tests.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \format_customtiles\api
 * @covers     \format_customtiles\external\get_course_structure
 * @covers     \format_customtiles\external\get_user_progress
 */
final class progress_api_test extends \advanced_testcase {
    /**
     * Course with tracked pages in section 1, in a unit inside it and in section 2 (hidden).
     *
     * @param int $pages pages in section 1
     * @param array $options course options
     * @return array [course, cmids of section 1, unit record, unit cmid]
     */
    private function setup_course(int $pages = 2, array $options = []): array {
        global $DB;
        $gen = $this->getDataGenerator();
        $course = $gen->create_course(
            $options + ['format' => 'customtiles', 'numsections' => 2, 'enablecompletion' => 1],
            ['createsections' => true]
        );
        $manual = ['course' => $course->id, 'completion' => COMPLETION_TRACKING_MANUAL];
        $cmids = [];
        for ($i = 0; $i < $pages; $i++) {
            $cmids[] = (int)$gen->create_module('page', $manual + ['section' => 1])->cmid;
        }
        $sub = $gen->create_module('subsection', ['course' => $course->id, 'section' => 1, 'name' => 'Unit A']);
        $unit = $DB->get_record('course_sections', ['course' => $course->id, 'component' => 'mod_subsection',
            'itemid' => $sub->id], '*', MUST_EXIST);
        $unitcmid = (int)$gen->create_module('page', $manual + ['section' => $unit->section])->cmid;
        $gen->create_module('page', $manual + ['section' => 2]);
        \core_courseformat\formatactions::section($course->id)->set_visibility(
            get_fast_modinfo($course->id)->get_section_info(2),
            false
        );
        return [$course, $cmids, $unit, $unitcmid];
    }

    /**
     * Mark an activity as done by a user.
     *
     * @param \stdClass $course
     * @param int $cmid
     * @param int $userid
     */
    private function complete(\stdClass $course, int $cmid, int $userid): void {
        $cm = get_fast_modinfo($course->id)->get_cm($cmid);
        (new \completion_info(get_course($course->id)))->update_state($cm, COMPLETION_COMPLETE, $userid);
    }

    /**
     * Structure: units after their section, categories, and hidden sections only for who may see them.
     */
    public function test_structure(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        api::load_sepe_preset();
        [$course, $cmids, $unit] = $this->setup_course();
        api::set_activity_category((int)$course->id, $cmids[0], (int)api::get_category_by_code('AF')->id);
        $gen = $this->getDataGenerator();

        $this->setUser($gen->create_and_enrol($course, 'editingteacher'));
        $result = external_api::clean_returnvalue(
            get_course_structure::execute_returns(),
            get_course_structure::execute((int)$course->id)
        );
        $sections = $result['sections'];
        $this->assertCount(4, $sections);
        $this->assertSame((int)$unit->id, $sections[2]['id']);
        $this->assertSame($sections[1]['id'], $sections[2]['parentid']);
        $this->assertSame('Unit A', $sections[2]['name']);
        $this->assertFalse($sections[3]['visible']);
        $this->assertSame($cmids, array_column($sections[1]['activities'], 'cmid'));
        $this->assertSame(['AF', ''], array_column($sections[1]['activities'], 'category'));
        $this->assertTrue($sections[1]['activities'][0]['tracked']);

        // Non-editing teachers do not see hidden sections.
        $this->setUser($gen->create_and_enrol($course, 'teacher'));
        $this->assertCount(3, api::get_course_structure((int)$course->id));

        // Trusted callers get everything, whoever the current user is.
        $this->setUser($gen->create_and_enrol($course, 'student'));
        $this->assertCount(4, api::get_course_structure((int)$course->id, false));
        $this->expectException(\required_capability_exception::class);
        get_course_structure::execute((int)$course->id);
    }

    /**
     * A teacher gets the figures that the student sees, not their own.
     */
    public function test_user_progress(): void {
        $this->resetAfterTest();
        [$course, $cmids, $unit, $unitcmid] = $this->setup_course();
        $gen = $this->getDataGenerator();
        $student = $gen->create_and_enrol($course, 'student');
        $teacher = $gen->create_and_enrol($course, 'editingteacher');
        $this->complete($course, $cmids[0], (int)$student->id);
        $this->complete($course, $unitcmid, (int)$student->id);

        $this->setUser($teacher);
        $result = external_api::clean_returnvalue(
            get_user_progress::execute_returns(),
            get_user_progress::execute((int)$course->id, (int)$student->id)
        );
        // The hidden section does not count for the student.
        $this->assertSame([true, 2, 3, 66], [$result['enabled'], $result['done'], $result['total'], $result['percent']]);
        $sections = array_column($result['sections'], null, 'id');
        $this->assertSame(100, $sections[$unit->id]['percent']);
        $bysection = array_values($result['sections']);
        $this->assertNull($bysection[0]['percent']);
        $this->assertSame([2, 3], [$bysection[1]['done'], $bysection[1]['total']]);
        $activities = array_column($result['activities'], null, 'cmid');
        $this->assertCount(3, $activities);
        $this->assertTrue($activities[$cmids[0]]['completed']);
        $this->assertGreaterThan(0, $activities[$cmids[0]]['timecompleted']);
        $this->assertFalse($activities[$cmids[1]]['completed']);
        $this->assertSame(0, $activities[$cmids[1]]['timecompleted']);

        // The student gets the same figures, with an empty cache as well.
        \cache::make('format_customtiles', 'progress')->purge();
        $this->setUser($student);
        $own = external_api::clean_returnvalue(
            get_user_progress::execute_returns(),
            get_user_progress::execute((int)$course->id)
        );
        $this->assertEquals($result, $own);
    }

    /**
     * Who can see whose progress.
     */
    public function test_permissions(): void {
        $this->resetAfterTest();
        [$course] = $this->setup_course(1, ['groupmode' => SEPARATEGROUPS, 'groupmodeforce' => 1]);
        $courseid = (int)$course->id;
        $gen = $this->getDataGenerator();
        $one = $gen->create_and_enrol($course, 'student');
        $two = $gen->create_and_enrol($course, 'student');
        $tutor = $gen->create_and_enrol($course, 'teacher');
        $editor = $gen->create_and_enrol($course, 'editingteacher');
        $outsider = $gen->create_user();
        $group = $gen->create_group(['courseid' => $courseid]);
        $gen->create_group_member(['groupid' => $group->id, 'userid' => $one->id]);
        $gen->create_group_member(['groupid' => $group->id, 'userid' => $tutor->id]);

        $this->setUser($one);
        $this->assertTrue(api::can_view_progress($courseid, (int)$one->id));
        $this->assertFalse(api::can_view_progress($courseid, (int)$two->id));
        // With separate groups the tutor sees only their own ones.
        $this->setUser($tutor);
        $this->assertTrue(api::can_view_progress($courseid, (int)$one->id));
        $this->assertFalse(api::can_view_progress($courseid, (int)$two->id));
        $this->setUser($editor);
        $this->assertTrue(api::can_view_progress($courseid, (int)$two->id));
        // Nobody asks about people who are not in the course.
        $this->assertFalse(api::can_view_progress($courseid, (int)$outsider->id));

        $this->setUser($one);
        $this->expectException(\required_capability_exception::class);
        get_user_progress::execute($courseid, (int)$two->id);
    }

    /**
     * Only courses in this format.
     */
    public function test_other_formats(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course(['format' => 'topics']);
        $this->expectException(\moodle_exception::class);
        $this->expectExceptionMessage('does not use the Custom tiles format');
        api::get_course_structure((int)$course->id);
    }

    /**
     * Reading the progress of a student does not cost more queries in a course with more activities.
     */
    public function test_queries_do_not_grow(): void {
        global $DB;
        $this->resetAfterTest();
        $gen = $this->getDataGenerator();
        $reads = [];
        foreach ([2, 25] as $pages) {
            [$course] = $this->setup_course($pages);
            $student = $gen->create_and_enrol($course, 'student');
            $this->setUser($gen->create_and_enrol($course, 'editingteacher'));
            get_fast_modinfo($course->id);
            get_fast_modinfo($course->id, $student->id);
            $start = $DB->perf_get_reads();
            $this->assertSame($pages + 1, api::get_user_progress((int)$course->id, (int)$student->id)['total']);
            $reads[$pages] = $DB->perf_get_reads() - $start;
        }
        // On the command line the core checks once per activity whether the roles of the other user have changed
        // (get_user_accessdata); web requests do not. Nothing else may depend on the number of activities.
        $this->assertLessThanOrEqual($reads[2] + (25 - 2) + 3, $reads[25], json_encode($reads));
    }
}
