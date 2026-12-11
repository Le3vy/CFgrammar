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

namespace mod_cfgrammar\external;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir . '/externallib.php');

use external_api;
use external_function_parameters;
use external_value;
use external_single_structure;
/**
 * Placeholder
 *
 * @package   mod_cfgrammar
 * @copyright  2025 Levente Posa
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class submit_attempt extends external_api {
    /**
     * Placeholder
     */
    public static function execute_parameters() {
        return new external_function_parameters([
            'activityid' => new external_value(
                PARAM_INT,
                'Activity id'
            ),
            'answersjson' => new external_value(
                PARAM_RAW,
                'Answers'
            ),
        ]);
    }
    /**
     * Placeholder
     */
    public static function execute(
        int $activityid,
        string $answersjson
    ) {
        global $DB, $USER;

        self::validate_parameters(
            self::execute_parameters(),
            [
                'activityid' => $activityid,
                'answersjson' => $answersjson,
            ]
        );

        $activity = $DB->get_record(
            'cfgrammar',
            ['id' => $activityid],
            '*',
            MUST_EXIST
        );

        $answers = json_decode(
            $answersjson,
            true
        );

        $attemptnumber =
            self::get_next_attempt_number(
                $activityid,
                $USER->id
            );

        if (
            $attemptnumber >
            $activity->maxattempts &&
            $maxattempts != 0
        ) {
            throw new \moodle_exception(
                'maxattemptsreached',
                'mod_cfgrammar'
            );
        }

        foreach ($answers as $exerciseid => $answer) {
            $DB->insert_record(
                'cfgrammar_attempts',
                (object)[
                    'exerciseid' => $exerciseid,
                    'userid' => $USER->id,
                    'attemptnumber' => $attemptnumber,
                    'answerjson' => json_encode(
                        $answer
                    ),
                    'score' => 0,
                    'timecreated' => time(),
                ]
            );
        }

        return [
            'success' => true,
            'attemptnumber' => $attemptnumber,
        ];
    }
    /**
     * Placeholder
     */
    private static function get_next_attempt_number(
        int $activityid,
        int $userid
    ): int {

        global $DB;

        $sql = "
            SELECT MAX(a.attemptnumber)
              FROM {cfgrammar_attempts} a
              JOIN {cfgrammar_exercises} e
                ON e.id = a.exerciseid
             WHERE e.cfgrammarid = ?
               AND a.userid = ?
        ";

        $current = $DB->get_field_sql(
            $sql,
            [
                $activityid,
                $userid,
            ]
        );

        return ((int)$current) + 1;
    }
    /**
     * Placeholder
     */
    public static function execute_returns() {
        return new external_single_structure([
            'success' =>
                new external_value(
                    PARAM_BOOL,
                    'Success'
                ),
            'attemptnumber' =>
                new external_value(
                    PARAM_INT,
                    'Attempt number'
                ),
        ]);
    }
}
