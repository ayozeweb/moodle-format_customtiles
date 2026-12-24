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

namespace format_customtiles\local;

use core_availability\info;
use core_courseformat\base as format_base;

/**
 * Activities of a section or unit as the user sees them, with their completion state.
 *
 * Shared by the course map and the progress report.
 *
 * @package    format_customtiles
 * @copyright  2026 Ayoze M de Paz Paz
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class activity_list {
    /** @var format_base */
    private $format;
    /** @var \completion_info */
    private $completion;
    /** @var bool */
    private $tracking;

    /**
     * Constructor.
     *
     * @param format_base $format
     * @param course_data $model
     */
    public function __construct(format_base $format, course_data $model) {
        $this->format = $format;
        $this->completion = new \completion_info($format->get_course());
        $this->tracking = $model->has_tracking();
    }

    /**
     * Activities with a page of their own, in order. Those the user cannot open yet are listed as locked,
     * with the reason, when the course page shows them too.
     *
     * @param int $sectionnum
     * @return array[]
     */
    public function for_section(int $sectionnum): array {
        $modinfo = $this->format->get_modinfo();
        $activities = [];
        foreach ($modinfo->sections[$sectionnum] ?? [] as $cmid) {
            $cm = $modinfo->cms[$cmid];
            if (!$cm->url || $cm->is_stealth() || $cm->get_delegated_section_info()) {
                continue;
            }
            $locked = !$cm->uservisible;
            if ($locked && (!$cm->is_visible_on_course_page() || !$cm->availableinfo)) {
                continue;
            }
            $tracked = !$locked && $this->tracking && $this->completion->is_enabled($cm);
            $done = false;
            $completedtime = 0;
            if ($tracked) {
                $data = $this->completion->get_data($cm, true);
                $done = in_array((int)$data->completionstate, [COMPLETION_COMPLETE, COMPLETION_COMPLETE_PASS]);
                $completedtime = $done ? (int)$data->timemodified : 0;
            }
            $state = $locked ? course_data::STATE_LOCKED
                : ($done ? course_data::STATE_COMPLETED : course_data::STATE_PENDING);
            $activities[] = [
                'cmid' => (int)$cm->id,
                'name' => $cm->get_formatted_name(),
                'url' => $locked ? '' : $cm->url->out(false),
                'icon' => $cm->get_icon_url()->out(false),
                'tracked' => $tracked,
                'done' => $done,
                'completedtime' => $completedtime,
                'locked' => $locked,
                'reason' => $locked ? info::format_info($cm->availableinfo, $this->format->get_course()) : '',
                'state' => $state,
                'statelabel' => get_string('state_' . $state, 'format_customtiles'),
                'stateicon' => course_data::STATE_ICONS[$state],
                'showstate' => $tracked || $locked,
            ];
        }
        return $activities;
    }
}
