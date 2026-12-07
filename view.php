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
 * Cfgrammar view page
 *
 * @package   mod_cfgrammar
 * @copyright  2025 Levente Posa
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require('../../config.php');

$cmid = required_param('id', PARAM_INT);

$cm = get_coursemodule_from_id(
    'cfgrammar',
    $cmid,
    0,
    false,
    MUST_EXIST
);

$course = $DB->get_record(
    'course',
    ['id' => $cm->course],
    '*',
    MUST_EXIST
);

require_login($course, false, $cm);

$activity = $DB->get_record(
    'cfgrammar',
    ['id' => $cm->instance],
    '*',
    MUST_EXIST
);

$exercises = $DB->get_records(
    'cfgrammar_exercises',
    ['cfgrammarid' => $activity->id],
    'position ASC'
);

$PAGE->set_url(
    '/mod/cfgrammar/view.php',
    ['id' => $cm->id]
);
$PAGE->set_title(
    format_string($activity->name)
);
$PAGE->set_heading(
    format_string($course->fullname)
);

echo $OUTPUT->header();

foreach ($exercises as $exercise) {
    $context = [
        'inputstring' => $exercise->inputstring,
        'exerciseid' => $exercise->id,
        'iscfg' => $exercise->cfgtype === 'cfg',
        'iscyk' => $exercise->cfgtype === 'cyk',
        'table' => null,
        'cfgtype' => $exercise->cfgtype,
    ];

    $rules = $DB->get_records(
        'cfgrammar_rules',
        ['exerciseid' => $context['exerciseid']]
    ) ?? [];

    if ($context['iscfg']) {
        $PAGE->requires->js_call_amd(
            'mod_cfgrammar/grammar',
            'init',
            [
                count($rules),
            ]
        );

        $PAGE->requires->js_call_amd(
            'mod_cfgrammar/student',
            'init',
            [
                'exerciseid' => $context['exerciseid'],
            ]
        );
    } else {
        $rulelist = array_values(
            array_map(
                function ($r) {
                    return $r->lhs . ' → ' . $r->rhs;
                },
                $rules
            )
        );

        $lhslist = array_values(
            array_map(
                function ($r) {
                    return $r->lhs;
                },
                $rules
            )
        );

        $chars = preg_split('//u', trim($context['inputstring']), -1, PREG_SPLIT_NO_EMPTY);
        $input = array_map('strval', $chars);
        $n = count($input);
        $rows = [];

        for ($l = 1; $l <= $n; $l++) {
            $cells = [];
            for ($i = 1; $i <= $n - $l + 1; $i++) {
                $cells[] = [
                    'id' => "cell_{$l}_{$i}",
                    'value' => '',
                    'lhrules' => $lhslist,
                ];
            }
            $rows[] = [
                'length' => $l,
                'cells' => $cells,
            ];
        }
        $context['symbols'] = $input;

        $context['rules'] = $rulelist;

        $context['lhrules'] = $lhslist;

        $context['rows'] = array_reverse($rows);
    }
    echo $OUTPUT->render_from_template(
        'mod_cfgrammar/exercise',
        $context
    );
}

echo html_writer::tag(
    'button',
    get_string('submitall', 'cfgrammar'),
    [
        'id' => 'cfgrammar-submit-all',
        'class' => 'btn btn-primary mt-3',
    ]
);

$PAGE->requires->js_call_amd(
    'mod_cfgrammar/submission',
    'init',
    [
        'activityid' => $activity->id,
    ]
);

echo $OUTPUT->footer();
