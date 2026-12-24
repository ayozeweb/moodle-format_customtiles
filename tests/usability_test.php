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

namespace format_customtiles;

use format_customtiles\local\context_info;
use format_customtiles\local\course_data;

/**
 * What the course page tells the student has to be true: states, numbers, locked sections and progress.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
#[\PHPUnit\Framework\Attributes\CoversClass(course_data::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\format_customtiles::class)]
#[\PHPUnit\Framework\Attributes\CoversClass(\format_customtiles\output\courseformat\content::class)]
final class usability_test extends \advanced_testcase {
    /**
     * Course with four sections: open, hidden, locked by a future date and open. One tracked page in each.
     *
     * @return array [course, student, cms by section number]
     */
    private function setup_course(): array {
        global $CFG, $DB;
        $this->resetAfterTest();
        $CFG->enableavailability = 1;
        $gen = $this->getDataGenerator();
        $course = $gen->create_course(
            ['format' => 'customtiles', 'numsections' => 4, 'enablecompletion' => 1],
            ['createsections' => true]
        );
        $user = $gen->create_and_enrol($course, 'student');
        $cms = [];
        foreach ([1, 2, 3, 4] as $num) {
            $cms[$num] = $gen->create_module('page', ['course' => $course->id, 'section' => $num,
                'completion' => COMPLETION_TRACKING_MANUAL]);
        }
        $DB->set_field('course_sections', 'visible', 0, ['course' => $course->id, 'section' => 2]);
        $DB->set_field('course_sections', 'availability', json_encode(['op' => '&', 'showc' => [true],
            'c' => [['type' => 'date', 'd' => '>=', 't' => time() + WEEKSECS]]]), ['course' => $course->id, 'section' => 3]);
        rebuild_course_cache($course->id, true);
        return [$course, $user, $cms];
    }

    /**
     * Section by its number in the course.
     *
     * @param course_data $model
     * @param int $num
     * @return array
     */
    private function section(course_data $model, int $num): array {
        return array_column($model->get_sections(), null, 'num')[$num];
    }

    /**
     * The number of a section, "Section x of y" and the total agree when a section is hidden and another one locked.
     */
    public function test_numbers_agree(): void {
        [$course, $user] = $this->setup_course();
        $this->setUser($user);
        $format = course_get_format($course->id);
        $model = new course_data($format);
        $this->assertSame(3, $model->get_context_figures()['sections']);
        $this->assertSame('2', $this->section($model, 3)['displaynum']);
        $this->assertSame('3', $this->section($model, 4)['displaynum']);
        $last = get_fast_modinfo($course->id)->get_section_info(4);
        $this->assertSame(['Section 3 of 3'], context_info::for_section($format, $last));

        // Teachers see the hidden section, so their numbers are those of the course.
        $this->setUser($this->getDataGenerator()->create_and_enrol($course, 'editingteacher'));
        \core_courseformat\base::reset_course_cache($course->id);
        $model = new course_data(course_get_format($course->id));
        $this->assertSame('4', $this->section($model, 4)['displaynum']);
    }

    /**
     * A locked section does not say that it is empty.
     */
    public function test_locked_section_is_not_called_empty(): void {
        global $PAGE;
        [$course, $user] = $this->setup_course();
        $this->setUser($user);
        $section = $this->section(new course_data(course_get_format($course->id)), 3);
        $this->assertSame('locked', $section['state']);
        $this->assertSame('', $section['activitieslabel']);

        $PAGE->set_url('/course/section.php', ['id' => $section['id']]);
        $format = course_get_format($course->id);
        $format->set_sectionid($section['id']);
        $content = new output\courseformat\content($format);
        $data = $content->export_for_template($PAGE->get_renderer('format_customtiles'));
        $this->assertFalse($data->emptysection);
    }

    /**
     * Without tracked activities there is no state: "Not started" would never change.
     */
    public function test_no_state_without_tracking(): void {
        [$course, $user] = $this->setup_course();
        $this->setUser($user);
        $model = new course_data(course_get_format($course->id));
        $this->assertSame(course_data::STATE_NONE, $this->section($model, 0)['state']);
        $this->assertSame('', $this->section($model, 0)['statelabel']);
        $this->assertSame(course_data::STATE_PENDING, $this->section($model, 1)['state']);

        $plain = $this->getDataGenerator()->create_course(['format' => 'customtiles', 'numsections' => 1]);
        $this->getDataGenerator()->create_module('page', ['course' => $plain->id, 'section' => 1]);
        $model = new course_data(course_get_format($plain->id));
        $this->assertSame(course_data::STATE_NONE, $this->section($model, 1)['state']);
    }

    /**
     * The header of a section page can be drawn again after completing an activity, with the new figures.
     */
    public function test_section_header_fragment(): void {
        global $CFG, $PAGE;
        require_once($CFG->dirroot . '/course/format/customtiles/lib.php');
        [$course, $user, $cms] = $this->setup_course();
        $this->setUser($user);
        $PAGE->set_url('/course/view.php', ['id' => $course->id]);
        $args = [
            'context' => \context_course::instance($course->id),
            'sectionid' => get_fast_modinfo($course->id)->get_section_info(1)->id,
        ];
        $this->assertStringContainsString('0 of 1 completed', format_customtiles_output_fragment_sectionheader($args));
        $cm = get_fast_modinfo($course->id)->get_cm($cms[1]->cmid);
        (new \completion_info($course))->update_state($cm, COMPLETION_COMPLETE);
        $this->assertStringContainsString('1 of 1 completed', format_customtiles_output_fragment_sectionheader($args));

        // Hidden sections, and sections of another course, give nothing.
        $args['sectionid'] = get_fast_modinfo($course->id)->get_section_info(2)->id;
        $this->assertSame('', format_customtiles_output_fragment_sectionheader($args));
        $other = $this->getDataGenerator()->create_course(['format' => 'customtiles', 'numsections' => 1]);
        $args['sectionid'] = get_fast_modinfo($other->id)->get_section_info(0)->id;
        $this->assertSame('', format_customtiles_output_fragment_sectionheader($args));
    }

    /**
     * The carousel opens where the student is, and at the beginning when they have not started.
     */
    public function test_start_section(): void {
        [$course, $user, $cms] = $this->setup_course();
        $this->setUser($user);
        $this->assertSame(0, (new course_data(course_get_format($course->id)))->get_start_section());
        $modinfo = get_fast_modinfo($course->id);
        (new \completion_info($course))->update_state($modinfo->get_cm($cms[1]->cmid), COMPLETION_COMPLETE);
        $this->assertSame(
            (int)$modinfo->get_section_info(4)->id,
            (new course_data(course_get_format($course->id)))->get_start_section()
        );
    }

    /**
     * An accent colour that is not a colour is an error in the course form.
     */
    public function test_accent_colour_validation(): void {
        $this->resetAfterTest();
        $format = course_get_format($this->getDataGenerator()->create_course(['format' => 'customtiles'])->id);
        $this->assertArrayHasKey('basecolor', $format->edit_form_validation(['basecolor' => 'red'], [], []));
        $this->assertSame([], $format->edit_form_validation(['basecolor' => ''], [], []));
        $this->assertSame([], $format->edit_form_validation(['basecolor' => '#1d4ed8'], [], []));
    }
}
