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
 * Grammar generation utilities
 *
 * @package   mod_cfgrammar
 * @copyright  2025 Levente Posa
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cfgrammar_generator {
    /**
     * Generate a random CFG word.
     */
    public static function generate_cfg_words($rules, $start, $maxlen) {

        return 'aabb';
    }

    /**
     * Generate a random CFG grammar
     */
    public static function generate_random_cfg_grammar($minnt, $maxnt, $terminalcount) {

        $rules = [
        ['lhs' => 'S', 'rhs' => 'AS\''],
        ['lhs' => 'S', 'rhs' => 'B'],
        ['lhs' => 'S\'', 'rhs' => 'SB'],
        ['lhs' => 'A', 'rhs' => 'a'],
        ['lhs' => 'B', 'rhs' => 'b'],
        ];

        return $rules;
    }

    /**
     * Placeholder
     */
    public static function generate_cyk_word($rules, $start, $maxlen) {
        return 'aabb';
    }

    /**
     * Placeholder
     */
    public static function generate_random_cyk_grammar($minnt, $maxnt, $terminalcount) {

        $rules = [
        ['lhs' => 'S', 'rhs' => 'AS\''],
        ['lhs' => 'S', 'rhs' => 'B'],
        ['lhs' => 'S\'', 'rhs' => 'SB'],
        ['lhs' => 'A', 'rhs' => 'a'],
        ['lhs' => 'B', 'rhs' => 'b'],
        ];

        return $rules;
    }
}
