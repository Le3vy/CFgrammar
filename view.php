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
require_once($CFG->dirroot . '/mod/cfgrammar/classes/output/cyk_table_renderer.php');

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

        $context['table'] = $OUTPUT->render_from_template(
            'mod_cfgrammar/exercise',
            [
                'iscfg' => $context['iscfg'],
                'inputstring' => $context['inputstring'],
                'exerciseid' => $context['exerciseid'],
                'cfgtype' => $context['cfgtype'],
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

        $table = new \mod_cfgrammar\output\cyk_table_renderer(
            $exercise->inputstring,
            $rulelist,
            $lhslist
        );

        $context['table'] = $OUTPUT->render($table);
    }
    echo $context['table'];
}

echo $OUTPUT->footer();
