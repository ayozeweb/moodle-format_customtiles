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
 * Form element: choose a layout or a visual theme from cards with a thumbnail.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace format_customtiles\form;

use format_customtiles\local\layouts;
use format_customtiles\local\skin;

defined('MOODLE_INTERNAL') || die();

global $CFG;
require_once($CFG->libdir . '/form/select.php');

/**
 * A select shown as a group of native radio buttons, each on a card with a thumbnail and a description.
 *
 * It keeps the name, the values and the validation of the select it replaces, and needs no JavaScript:
 * keyboard and assistive technology support are those of the browser's own radio buttons.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class preview_choice extends \MoodleQuickForm_select {
    /** @var string Name the element is registered with in the forms library. */
    public const TYPE = 'format_customtiles_previewchoice';

    /** @var string What is chosen: 'layout' or 'skin'. */
    protected string $kind = 'layout';

    /**
     * Constructor.
     *
     * @param string|null $elementname
     * @param mixed $elementlabel
     * @param string|null $kind 'layout' or 'skin'
     * @param mixed $attributes
     */
    public function __construct($elementname = null, $elementlabel = null, $kind = null, $attributes = null) {
        $options = null;
        if ($kind !== null) {
            $this->kind = $kind;
            $options = $kind === 'skin' ? skin::get_options() : layouts::get_options();
        }
        parent::__construct($elementname, $elementlabel, $options, $attributes);
        // The core only looks for element templates in core_form; "static" wraps any HTML with its label and help.
        $this->_type = 'static';
    }

    /**
     * Make the element available to MoodleQuickForm::addElement().
     */
    public static function register(): void {
        \MoodleQuickForm::registerElementType(self::TYPE, __FILE__, self::class);
    }

    /**
     * Option shown as chosen: the current value or, if it no longer exists (for example a theme the
     * administrator removed), the default one, which is what the course page falls back to.
     *
     * @return string
     */
    protected function get_selected_option(): string {
        $current = (string)(((array)$this->getValue())[0] ?? '');
        foreach ($this->_options as $option) {
            if ((string)$option['attr']['value'] === $current) {
                return $current;
            }
        }
        return $this->kind === 'skin' ? skin::DEFAULT : layouts::DEFAULT;
    }

    /**
     * Data of the cards.
     *
     * @return array context of the preview_choice template
     */
    public function export_choices(): array {
        $this->_generateId();
        $id = $this->getAttribute('id');
        $selected = $this->get_selected_option();
        $custom = $this->kind === 'skin' ? skin::parse_custom()['skins'] : [];
        $choices = [];
        foreach ($this->_options as $option) {
            $value = (string)$option['attr']['value'];
            $choice = [
                'id' => $id . '_' . $value,
                'value' => $value,
                'name' => $option['text'],
                'checked' => $value === $selected,
            ];
            if ($this->kind === 'layout') {
                $choice['description'] = get_string('layout_' . $value . '_desc', 'format_customtiles');
                $choice['layout'] = ['is' . $value => true];
            } else {
                $choice['description'] = isset($custom[$value])
                    ? get_string('skincustom_desc', 'format_customtiles', get_string(
                        'skin_' . $custom[$value]['base'],
                        'format_customtiles'
                    ))
                    : get_string('skin_' . $value . '_desc', 'format_customtiles');
                $choice['skin'] = ['tokens' => skin::css_variables($value)];
            }
            $choices[] = $choice;
        }
        return [
            'id' => $id,
            'elementname' => $this->getName(),
            'label' => $this->getLabel(),
            'choices' => $choices,
        ];
    }

    /**
     * HTML of the element.
     *
     * @return string
     */
    public function toHtml() { // phpcs:ignore moodle.NamingConventions.ValidFunctionName.LowercaseMethod
        global $OUTPUT;
        if ($this->_flagFrozen) {
            return $this->getFrozenHtml();
        }
        return $OUTPUT->render_from_template('format_customtiles/local/preview_choice', $this->export_choices());
    }

    /**
     * Context of the core "static" element template.
     *
     * @param \renderer_base $output
     * @return array
     */
    public function export_for_template(\renderer_base $output) {
        $context = parent::export_for_template($output);
        $context['html'] = $this->toHtml();
        $context['staticlabel'] = true;
        return $context;
    }
}
