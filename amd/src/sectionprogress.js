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
 * Keep the progress of the section header up to date when an activity is marked as done on the section page.
 *
 * @module     format_customtiles/sectionprogress
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

import Fragment from 'core/fragment';
import Templates from 'core/templates';
import * as CourseEvents from 'core_course/events';

// Only the answer to the latest change may be shown.
let request = 0;

/**
 * Draw the header again and tell assistive technology the new figures.
 *
 * @param {HTMLElement} holder
 */
const refresh = async(holder) => {
    const current = ++request;
    try {
        // The header template carries no JavaScript, so only the HTML of the fragment is needed.
        const html = await Fragment.loadFragment('format_customtiles', 'sectionheader',
            parseInt(holder.dataset.contextid, 10), {sectionid: holder.dataset.sectionid});
        if (current !== request || !html) {
            return;
        }
        Templates.replaceNodeContents(holder, html, '');
        const bar = holder.querySelector('[role="progressbar"]');
        const status = document.querySelector('[data-region="fct-secstatus"]');
        if (bar && status) {
            status.textContent = bar.getAttribute('aria-label');
        }
    } catch (error) {
        // The activity is already saved: the figures will be right the next time the page loads.
        return;
    }
};

/**
 * Listen for activities marked as done or not done.
 */
export const init = () => {
    const holder = document.querySelector('[data-region="fct-sechead"]');
    if (!holder || holder.dataset.fctReady) {
        return;
    }
    holder.dataset.fctReady = '1';
    document.addEventListener(CourseEvents.manualCompletionToggled, () => refresh(holder));
};
