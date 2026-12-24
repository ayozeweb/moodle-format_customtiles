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
 * Tests of the layout and theme picker of the course settings.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_customtiles;

use format_customtiles\form\preview_choice;
use format_customtiles\local\layouts;
use format_customtiles\local\skin;

/**
 * Picker tests.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 * @covers     \format_customtiles\form\preview_choice
 * @covers     \format_customtiles\local\skin
 */
final class preview_choice_test extends \advanced_testcase {
    /**
     * A form with the options of a new course in this format.
     *
     * @param array $data current values
     * @return \MoodleQuickForm
     */
    private function get_form(array $data = []): \MoodleQuickForm {
        global $CFG, $PAGE;
        require_once($CFG->libdir . '/formslib.php');
        $PAGE->set_url('/course/edit.php');
        $mform = new \MoodleQuickForm('test', 'post', '');
        $course = $this->getDataGenerator()->create_course(['format' => 'customtiles']);
        \core_courseformat\base::instance($course)->create_edit_form_elements($mform);
        $mform->setDefaults($data);
        return $mform;
    }

    /**
     * Radio buttons of a picker, as value => checked.
     *
     * @param \MoodleQuickForm $mform
     * @param string $name
     * @return bool[]
     */
    private function get_radios(\MoodleQuickForm $mform, string $name): array {
        $xpath = $this->parse($mform->getElement($name)->toHtml());
        $radios = [];
        foreach ($xpath->query("//input[@type='radio' and @name='$name']") as $radio) {
            $radios[$radio->getAttribute('value')] = $radio->hasAttribute('checked');
        }
        return $radios;
    }

    /**
     * Parse a piece of HTML.
     *
     * @param string $html
     * @return \DOMXPath
     */
    private function parse(string $html): \DOMXPath {
        $dom = new \DOMDocument();
        $dom->loadHTML('<?xml encoding="utf-8"?>' . $html, LIBXML_NOERROR);
        return new \DOMXPath($dom);
    }

    /**
     * Every layout and every theme has a card, and the current one is checked.
     */
    public function test_cards_cover_every_option(): void {
        $this->resetAfterTest();
        $mform = $this->get_form(['layout' => 'path', 'skin' => 'dark']);
        $layouts = $this->get_radios($mform, 'layout');
        $this->assertSame(layouts::get_ids(), array_keys($layouts));
        $this->assertSame(['path'], array_keys(array_filter($layouts)));
        $skins = $this->get_radios($mform, 'skin');
        $this->assertSame(array_keys(skin::get_builtin()), array_keys($skins));
        $this->assertSame(['dark'], array_keys(array_filter($skins)));
    }

    /**
     * Each radio button has a label, a description and a drawing hidden from assistive technology,
     * and the group has a name.
     */
    public function test_accessible_markup(): void {
        $this->resetAfterTest();
        $mform = $this->get_form();
        foreach (['layout' => 'svg', 'skin' => 'div[contains(@class, "fct-skinthumb") and @style]'] as $name => $thumb) {
            $xpath = $this->parse($mform->getElement($name)->toHtml());
            $this->assertNotSame('', trim($xpath->evaluate('string(//fieldset/legend)')));
            $radios = $xpath->query('//input[@type="radio"]');
            $this->assertGreaterThan(5, $radios->length);
            foreach ($radios as $radio) {
                $id = $radio->getAttribute('id');
                $this->assertNotSame('', trim($xpath->evaluate("string(//label[@for='$id'])")), $id);
                $describedby = $radio->getAttribute('aria-describedby');
                $this->assertNotSame('', trim($xpath->evaluate("string(//*[@id='$describedby'])")), $id);
            }
            $drawings = $xpath->query('//' . $thumb);
            $this->assertSame($radios->length, $drawings->length);
            foreach ($drawings as $drawing) {
                $this->assertSame('true', $drawing->getAttribute('aria-hidden'));
                $this->assertGreaterThan(0, $xpath->query('*', $drawing)->length, "Empty drawing in $name");
            }
        }
    }

    /**
     * Themes of the administrator are offered with their name, base and own colours, safely escaped.
     */
    public function test_administrator_themes(): void {
        $this->resetAfterTest();
        set_config('customskins', "ocean|Ocean & sea|light|#0e7490\n2026|Year|dark|#112233", 'format_customtiles');
        $mform = $this->get_form(['skin' => '2026']);
        $radios = $this->get_radios($mform, 'skin');
        $this->assertArrayHasKey('ocean', $radios);
        $this->assertSame([2026], array_keys(array_filter($radios)));
        $html = $mform->getElement('skin')->toHtml();
        $this->assertStringContainsString('Ocean &amp; sea', $html);
        $this->assertStringContainsString(s(get_string('skincustom_desc', 'format_customtiles', 'Dark')), $html);
        $this->assertStringContainsString('--fct-primary:' . skin::get_tokens('ocean')['primary'], $html);
    }

    /**
     * A stored value that no longer exists shows the default, as the course page does.
     */
    public function test_missing_value_falls_back_to_default(): void {
        $this->resetAfterTest();
        $mform = $this->get_form(['layout' => 'gone', 'skin' => 'removed']);
        $this->assertSame([layouts::DEFAULT], array_keys(array_filter($this->get_radios($mform, 'layout'))));
        $this->assertSame([skin::DEFAULT], array_keys(array_filter($this->get_radios($mform, 'skin'))));
    }

    /**
     * Only offered values are accepted from the browser.
     */
    public function test_submitted_values(): void {
        $this->resetAfterTest();
        $element = $this->get_form()->getElement('layout');
        $valid = ['layout' => 'carousel'];
        $this->assertSame('carousel', $element->exportValue($valid));
        $invalid = ['layout' => '<script>'];
        $this->assertNull($element->exportValue($invalid));
    }

    /**
     * A frozen form shows the name of the chosen option and no controls.
     */
    public function test_frozen(): void {
        $this->resetAfterTest();
        $element = $this->get_form(['skin' => 'dark'])->getElement('skin');
        $element->freeze();
        $this->assertStringContainsString(get_string('skin_dark', 'format_customtiles'), $element->toHtml());
        $this->assertStringNotContainsString('type="radio"', $element->toHtml());
    }
}
