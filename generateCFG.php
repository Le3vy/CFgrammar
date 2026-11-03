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

$id = required_param('id', PARAM_INT);

$cm = get_coursemodule_from_id('cfgrammar', $id, 0, false, MUST_EXIST);
$moduleinstance = $DB->get_record('cfgrammar', ['id' => $cm->instance], '*', MUST_EXIST);
$rules = $DB->get_records('cfgrammar_rules', ['cfgrammarid' => $cm->instance]);

require_once(__DIR__ . '/classes/local/generator.php');

$word = cfgrammar_generator::generate_cfg_words(
    $rules,
    'S',
    $moduleinstance->inputstringlength
);

header('Content-Type: application/json');

echo json_encode([
    'word' => $word,
]);
exit;
