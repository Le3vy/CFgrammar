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
 * Placeholder
 *
 * @package   mod_cfgrammar
 * @copyright  2025 Levente Posa
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

require('../../config.php');
require_login();

$cfgrammarid = required_param('cfgrammarid', PARAM_INT);

$exercise = $DB->get_record(
    'cfgrammar_exercises',
    ['cfgrammarid' => $cfgrammarid],
    '*',
    MUST_EXIST
);

$rulecount = $DB->count_records(
    'cfgrammar_rules',
    ['exerciseid' => $exercise->id]
);

header('Content-Type: application/json');

echo json_encode([
    'rulecount' => $rulecount,
]);
