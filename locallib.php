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
 * Book module local lib functions
 *
 * @package   mod_cfgrammar
 * @copyright  2025 Levente Posa
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

require_once(__DIR__ . '/lib.php');
require_once($CFG->libdir . '/filelib.php');
require_once(__DIR__ . '/classes/local/generator.php');

/**
 * Create Cfgrammar activity.
 *
 * @package mod_cfgrammar
 * @param stdClass $data
 * @param stdClass $mform
 * @return int new Cfgrammar instance id
 */
function cfgrammar_create_activity($data, $mform) {

    global $DB;

    $activity = new stdClass();
    $activity->course = $data->course;
    $activity->name = $data->name;
    $activity->intro = $data->intro;
    $activity->introformat = $data->introformat;
    $activity->timecreated = time();

    $activityid = $DB->insert_record(
        'cfgrammar',
        $activity
    );

    $exercise = new stdClass();

    $exercise->cfgrammarid = $activityid;
    $exercise->position = 1;

    $exercise->type = $data->type;
    $exercise->minnonterminal = $data->minnonterminal;
    $exercise->maxnonterminal = $data->maxnonterminal;
    $exercise->terminalnumber = $data->terminalnumber;
    $exercise->inputstringlength = $data->inputstringlength;

    $exercise->maxgrade = 1;
    $exercise->timecreated = time();

    $exerciseid = $DB->insert_record(
        'cfgrammar_exercises',
        $exercise
    );

    $rules = cfgrammar_generator::generate_random_cfg_grammar(
        $exercise->minnonterminal,
        $exercise->maxnonterminal,
        $exercise->terminalnumber
    );

    foreach ($rules as $rule) {
        $DB->insert_record('cfgrammar_rules', (object) [
            'exerciseid' => $exerciseid,
            'lhs' => $rule['lhs'],
            'rhs' => $rule['rhs'],
        ]);
    }

    $dbrules = $DB->get_records(
        'cfgrammar_rules',
        ['exerciseid' => $exerciseid]
    );

    $word = cfgrammar_generator::generate_cyk_word(
        $dbrules,
        'S',
        $exercise->inputstringlength
    );

    if (empty($word) || $word === 'error') {
        $word = 'a';
    }

    $DB->update_record(
        'cfgrammar_exercises',
        (object) [
            'id' => $exerciseid,
            'inputstring' => $word,
        ]
    );

    return $activityid;
}

/**
 * Update Cfgrammar activity.
 *
 * @package mod_cfgrammar
 * @param stdClass $data
 * @param stdClass $mform
 * @return bool true
 */
function cfgrammar_update_activity($data, $mform) {

    global $DB;

    $activity = new stdClass();

    $activity->id = $data->instance;
    $activity->name = $data->name;
    $activity->intro = $data->intro;
    $activity->introformat = $data->introformat;
    $activity->timemodified = time();

    $DB->update_record(
        'cfgrammar',
        $activity,
    );

    $exercise = $DB->get_record(
        'cfgrammar_exercises',
        ['cfgrammarid' => $data->instance],
        '*',
        MUST_EXIST
    );

    $exercise->type = $data->type;
    $exercise->minnonterminal = $data->minnonterminal;
    $exercise->maxnonterminal = $data->maxnonterminal;
    $exercise->terminalnumber = $data->terminalnumber;
    $exercise->inputstringlength = $data->inputstringlength;

    $DB->update_record(
        'cfgrammar_exercises',
        $exercise
    );

    return true;
}

/**
 * Delete Cfgrammar activity by activity id.
 *
 * @param int $id
 * @package mod_cfgrammar
 * @return bool true
 */
function cfgrammar_delete_activity($id) {

    global $DB;

    if (!$DB->record_exists('cfgrammar', ['id' => $id])) {
        return false;
    }

    $exercises = $DB->get_records(
        'cfgrammar_exercises',
        ['cfgrammarid' => $id],
    );

    foreach ($exercises as $exercise) {
        $DB->delete_records(
            'cfgrammar_attempts',
            ['exerciseid' => $exercise->id],
        );

        $DB->delete_records(
            'cfgrammar_rules',
            ['exerciseid' => $exercise->id],
        );
    }

    $DB->delete_records(
        'cfgrammar_exercises',
        ['cfgrammarid' => $id],
    );

    $DB->delete_records(
        'cfgrammar',
        ['id' => $id],
    );

    return true;
}

/**
 * Generate a word for a cfg exercise
 *
 * @param int $exerciseid
 * @package mod_cfgrammar
 * @return $word
 */
function cfgrammar_generate_cfg_word($exerciseid) {

    global $DB;

    $rules = $DB->get_records(
        'cfgrammar_rules',
        ['exerciseid' => $exerciseid]
    );

    $exercise = $DB->get_record(
        'cfgrammar_exercises',
        ['id' => $exerciseid],
        '*',
        MUST_EXIST
    );

    $word = cfgrammar_generator::generate_cfg_words(
        $rules,
        'S',
        $exercise->inputstringlength
    );

    return $word;
}
