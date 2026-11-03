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
function xmldb_cfgrammar_upgrade($oldversion) {

    global $DB;

    $dbman = $DB->get_manager();

    if ($oldversion < 2026101701) {
        $table = new xmldb_table('cfgrammar');

        $fields = [
            new xmldb_field('minnonterminal', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '3'),
            new xmldb_field('maxnonterminal', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '4'),
            new xmldb_field('terminalnumber', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '2'),
            new xmldb_field('inputstringlength', XMLDB_TYPE_INTEGER, '10', null, XMLDB_NOTNULL, null, '3'),
        ];

        foreach ($fields as $field) {
            if (!$dbman->field_exists($table, $field)) {
                $dbman->add_field($table, $field);
            }
        }

        upgrade_mod_savepoint(true, 2026101701, 'cfgrammar');
    }
    return true;
}
