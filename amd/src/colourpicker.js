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
 * A native colour picker next to each colour field of a form, kept in sync with its text.
 *
 * @module     format_customtiles/colourpicker
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import {normalise} from 'format_customtiles/local/colour';

/**
 * Add the picker to every colour field that has none yet.
 *
 * @param {ParentNode} root
 */
export const attach = (root) => {
    root.querySelectorAll('[data-fct-colour]').forEach((input) => {
        if (input.nextElementSibling && input.nextElementSibling.dataset.fctPicker) {
            return;
        }
        const picker = document.createElement('input');
        picker.type = 'color';
        picker.className = 'fct-colourpicker';
        picker.dataset.fctPicker = '1';
        const label = root.querySelector('label[for="' + input.id + '"]');
        picker.setAttribute('aria-label', label ? label.textContent.trim() : input.name);
        picker.value = normalise(input.value) || '#1d4ed8';
        picker.addEventListener('input', () => {
            input.value = picker.value;
            input.dispatchEvent(new Event('input', {bubbles: true}));
        });
        input.addEventListener('input', () => {
            const hex = normalise(input.value);
            if (hex) {
                picker.value = hex;
            }
        });
        input.after(picker);
    });
};

/**
 * Add the pickers to the whole page.
 */
export const init = () => attach(document);
