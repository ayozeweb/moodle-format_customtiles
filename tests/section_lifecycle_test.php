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

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->dirroot . '/course/lib.php');

use format_customtiles\local\context_info;
use format_customtiles\local\course_data;
use format_customtiles\local\section_style;
use format_customtiles\output\mobile;

/**
 * Behaviour of sections over time: duplicated, deleted, reset, and with special characters in their names.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \format_customtiles
 * @covers     \format_customtiles\observer
 * @covers     \format_customtiles\output\mobile
 */
final class section_lifecycle_test extends \advanced_testcase {
    /**
     * Give a section a cover image.
     *
     * @param \stdClass $course
     * @param int $sectionid
     */
    private function add_cover(\stdClass $course, int $sectionid): void {
        global $USER;
        $image = imagecreatetruecolor(1000, 600);
        ob_start();
        imagepng($image);
        $content = ob_get_clean();
        $draftid = file_get_unused_draft_itemid();
        get_file_storage()->create_file_from_string(['contextid' => \context_user::instance($USER->id)->id,
            'component' => 'user', 'filearea' => 'draft', 'itemid' => $draftid, 'filepath' => '/',
            'filename' => 'cover.png'], $content);
        course_get_format($course)->update_section_format_options(['id' => $sectionid, 'ct_cover_filemanager' => $draftid,
            'ct_focus' => '20,80']);
    }

    /**
     * Paths and names of the cover files of a section.
     *
     * @param \stdClass $course
     * @param int $sectionid
     * @return string[]
     */
    private function cover_files(\stdClass $course, int $sectionid): array {
        $files = get_file_storage()->get_area_files(
            \context_course::instance($course->id)->id,
            'format_customtiles',
            section_style::FILEAREA,
            $sectionid,
            'filepath, filename',
            false
        );
        return array_values(array_map(fn($f) => $f->get_filepath() . $f->get_filename(), $files));
    }

    /**
     * A duplicated section keeps its cover: the files are copied, not only the option with their name.
     */
    public function test_duplicate_section_copies_cover(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course(['format' => 'customtiles', 'numsections' => 2]);
        $original = get_fast_modinfo($course)->get_section_info(1);
        $this->add_cover($course, (int)$original->id);
        $expected = $this->cover_files($course, (int)$original->id);
        $this->assertNotEmpty($expected);

        $format = course_get_format($course);
        $new = $format->duplicate_section($format->get_modinfo()->get_section_info(1));
        $this->assertNotEquals($original->id, $new->id);
        $this->assertSame($expected, $this->cover_files($course, (int)$new->id));

        $sections = get_fast_modinfo($course);
        $first = section_style::export($sections->get_section_info_by_id($original->id), (int)$course->id);
        $second = section_style::export($sections->get_section_info_by_id($new->id), (int)$course->id);
        $this->assertTrue($second['hascover']);
        $this->assertSame($first['focus'], $second['focus']);
        $this->assertSame($first['haswebp'] ?? false, $second['haswebp'] ?? false);
    }

    /**
     * A unit (sub-section) duplicated with its section, or on its own, keeps its cover too.
     */
    public function test_duplicate_unit_keeps_cover(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        \core\plugininfo\mod::enable_plugin('subsection', 1);
        $course = $this->getDataGenerator()->create_course(['format' => 'customtiles', 'numsections' => 1]);
        $sub = $this->getDataGenerator()->create_module('subsection', ['course' => $course->id, 'section' => 1]);
        $unit = get_fast_modinfo($course)->get_cm($sub->cmid)->get_delegated_section_info();
        $this->add_cover($course, (int)$unit->id);
        $expected = $this->cover_files($course, (int)$unit->id);

        $format = course_get_format($course);
        $new = $format->duplicate_section($format->get_modinfo()->get_section_info(1));
        $modinfo = get_fast_modinfo($course);
        $copy = $modinfo->get_cm($modinfo->sections[$new->section][0])->get_delegated_section_info();
        $this->assertNotEquals($unit->id, $copy->id);
        $this->assertSame('cover.png', $copy->ct_cover);
        $this->assertSame($expected, $this->cover_files($course, (int)$copy->id));
    }

    /**
     * Deleting a section deletes its cover files, and only its own.
     */
    public function test_delete_section_deletes_cover(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $course = $this->getDataGenerator()->create_course(['format' => 'customtiles', 'numsections' => 2]);
        $first = get_fast_modinfo($course)->get_section_info(1);
        $second = get_fast_modinfo($course)->get_section_info(2);
        $this->add_cover($course, (int)$first->id);
        $this->add_cover($course, (int)$second->id);

        course_delete_section($course, get_fast_modinfo($course)->get_section_info(1), true);
        $this->assertSame([], $this->cover_files($course, (int)$first->id));
        $this->assertNotEmpty($this->cover_files($course, (int)$second->id));
    }

    /**
     * Resetting the completion of a course resets the progress shown at once, not when the cache expires.
     */
    public function test_course_reset_refreshes_progress(): void {
        $this->resetAfterTest();
        $this->setAdminUser();
        $gen = $this->getDataGenerator();
        $course = $gen->create_course(['format' => 'customtiles', 'numsections' => 1, 'enablecompletion' => 1]);
        $page = $gen->create_module('page', ['course' => $course->id, 'section' => 1,
            'completion' => COMPLETION_TRACKING_MANUAL]);
        $student = $gen->create_and_enrol($course, 'student');
        $this->setUser($student);
        $cm = get_fast_modinfo($course)->get_cm($page->cmid);
        (new \completion_info($course))->update_state($cm, COMPLETION_COMPLETE);
        $progress = fn() => (new course_data(course_get_format($course->id)))->get_overall()['percent'];
        $this->assertSame(100, $progress());

        $this->setAdminUser();
        reset_course_userdata((object)['id' => $course->id, 'reset_completion' => 1, 'courseid' => $course->id]);
        $this->setUser($student);
        $this->assertSame(0, $progress());
    }

    /**
     * Names with "&" are escaped once: in the section page, the activity page and the app.
     */
    public function test_names_are_escaped_once(): void {
        global $PAGE;
        $this->resetAfterTest();
        $this->setAdminUser();
        $gen = $this->getDataGenerator();
        $course = $gen->create_course(['format' => 'customtiles', 'numsections' => 2, 'fullname' => 'Uno & dos']);
        $page = $gen->create_module('page', ['course' => $course->id, 'section' => 1, 'name' => 'Texto & imagen']);
        $gen->create_module('page', ['course' => $course->id, 'section' => 2]);
        course_update_section($course, get_fast_modinfo($course)->get_section_info(1), ['name' => 'Salud & riesgos']);
        $id = api::save_category((object)['code' => 'QA', 'name' => 'Pregunta & respuesta', 'color' => '#112233']);
        api::set_activity_category((int)$course->id, (int)$page->cmid, $id);
        $student = $gen->create_and_enrol($course, 'student');
        $this->setUser($student);

        // Moodle app.
        $html = mobile::mobile_course_view(['courseid' => $course->id])['templates'][0]['html'];
        $this->assertStringContainsString('Salud &amp; riesgos', $html);
        $this->assertStringContainsString('Texto &amp; imagen', $html);
        $this->assertStringNotContainsString('&amp;amp;', $html);

        // Course page and section page.
        foreach ([null, 1] as $sectionnum) {
            $PAGE = new \moodle_page();
            $PAGE->set_url('/course/view.php', ['id' => $course->id]);
            $PAGE->set_course($course);
            $format = course_get_format($course->id);
            if ($sectionnum !== null) {
                $format->set_sectionnum($sectionnum);
            }
            $renderer = $PAGE->get_renderer('format_customtiles');
            $class = $format->get_output_classname('content');
            $html = $renderer->render(new $class($format));
            // Only what the plugin prints: the core escapes twice in some attributes of its own lists.
            preg_match_all('~<nav class="fct-ctxbar".*?</nav>|<details class="fct-legend".*?</details>~s', $html, $own);
            $own = implode('', $own[0]);
            $this->assertStringContainsString('Pregunta &amp; respuesta', $own);
            $this->assertStringNotContainsString('&amp;amp;', $own);
            if ($sectionnum !== null) {
                $this->assertStringContainsString('Uno &amp; dos', $own);
            }
        }

        // Activity page: the context line is plain text, escaped by its template.
        $cm = get_fast_modinfo($course)->get_cm($page->cmid);
        $this->assertSame('Salud & riesgos', context_info::for_cm(course_get_format($course->id), $cm)[0]);
    }
}
