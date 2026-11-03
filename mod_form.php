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

defined('MOODLE_INTERNAL') || die();
require_once($CFG->dirroot . '/course/moodleform_mod.php');

/**
 * Placeholder
 *
 * @package   mod_cfgrammar
 * @copyright  2025 Levente Posa
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class mod_cfgrammar_mod_form extends moodleform_mod
{
    /**
     * Placeholder
     */
    public function definition() {
        global $PAGE;

        $mform = $this->_form;

        $mform->addElement('text', 'name', get_string('name', 'cfgrammar'));
        $mform->setType('name', PARAM_TEXT);
        $mform->addRule('name', null, 'required');

        $mform->addElement('text', 'maxnonterminal', get_string('maxnonterminal', 'cfgrammar'));
        $mform->setType('maxnonterminal', PARAM_INT);
        $mform->addRule('maxnonterminal', null, 'required');
        $mform->addRule('maxnonterminal', null, 'numeric');

        $mform->addElement('text', 'minnonterminal', get_string('minnonterminal', 'cfgrammar'));
        $mform->setType('minnonterminal', PARAM_INT);
        $mform->addRule('minnonterminal', null, 'required');
        $mform->addRule('minnonterminal', null, 'numeric');

        $mform->addElement('text', 'inputstringlength', get_string('inputstringlength', 'cfgrammar'));
        $mform->setType('inputstringlength', PARAM_INT);
        $mform->addRule('inputstringlength', null, 'required');
        $mform->addRule('inputstringlength', null, 'numeric');

        $mform->addElement('text', 'terminalnumber', get_string('terminalnumber', 'cfgrammar'));
        $mform->setType('terminalnumber', PARAM_INT);
        $mform->addRule('terminalnumber', null, 'required');
        $mform->addRule('terminalnumber', null, 'numeric');

        $this->standard_coursemodule_elements();

        $this->add_action_buttons();
    }
}
