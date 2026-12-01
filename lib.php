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
 * Cfgrammar module core interaction API
 *
 * @package   mod_cfgrammar
 * @copyright  2025 Levente Posa
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
defined('MOODLE_INTERNAL') || die();
require_once(__DIR__ . '/locallib.php');

/**
 * Add Cfgrammar instance.
 *
 * @package mod_cfgrammar
 * @param stdClass $data
 * @param stdClass $mform
 */
function cfgrammar_add_instance($data, $mform) {

    return cfgrammar_create_activity($data, $mform);
}


/**
 * Update Cfgrammar instance.
 *
 * @package mod_cfgrammar
 * @param stdClass $data
 * @param stdClass $mform
 */
function cfgrammar_update_instance($data, $mform) {

    return cfgrammar_update_activity($data, $mform);
}

/**
 * Delete Cfgrammar instance by activity id.
 *
 * @param int $id
 * @package mod_cfgrammar
 */
function cfgrammar_delete_instance($id) {

    return cfgrammar_delete_activity($id);
}
