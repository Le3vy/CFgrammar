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

namespace mod_cfgrammar\output;

use renderable;
use templatable;
use renderer_base;

/**
 * Placeholder
 *
 * @package   mod_cfgrammar
 * @copyright  2025 Levente Posa
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class cyk_table_renderer implements renderable, templatable
{
    /**
     * @var input
     */
    private $input;

    /**
     * @var rules
     */
    private $rules;

    /**
     * @var lhrules
     */
    private $lhrules;

    /**
     * Placeholder
     */
    public function __construct($inputstring, $rules, $lhrules) {
        $chars = preg_split('//u', trim($inputstring), -1, PREG_SPLIT_NO_EMPTY);
        $this->input = array_map('strval', $chars);
        $this->rules = $rules;
        $this->lhrules = $lhrules;
    }

    /**
     * Placeholder
     */
    public function export_for_template(renderer_base $output) {
        $n = count($this->input);
        $rows = [];

        for ($l = 1; $l <= $n; $l++) {
            $cells = [];
            for ($i = 1; $i <= $n - $l + 1; $i++) {
                $cells[] = [
                    'id' => "cell_{$l}_{$i}",
                    'value' => '',
                    'lhrules' => $this->lhrules,
                ];
            }
            $rows[] = [
                'length' => $l,
                'cells' => $cells,
            ];
        }

        return [
            'rows' => array_reverse($rows),
            'symbols' => $this->input,
            'rules' => $this->rules,
            'lhrules' => $this->lhrules,
        ];
    }
}
