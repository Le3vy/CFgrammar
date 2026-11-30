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
 * Instance add/edit form
 *
 * @package   mod_cfgrammar
 * @copyright  2025 Levente Posa
 * @license   http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class mod_cfgrammar_mod_form extends moodleform_mod
{
    /**
     * Definition of add/edit form.
     */
    public function definition() {

        $mform = $this->_form;

        // Name of the activity instance.
        $mform->addElement(
            'text',
            'name',
            get_string('name', 'cfgrammar')
        );

        $mform->setType('name', PARAM_TEXT);

        $mform->addRule(
            'name',
            null,
            'required'
        );

        // Standard moodle introduction elements for the activity instance.
        $this->standard_intro_elements();

        // Type fo the exercise cfg/cyk.
        $mform->addElement(
            'select',
            'type',
            get_string('type', 'cfgrammar'),
            [
                'cfg' => 'CFG Builder',
                'cyk' => 'CYK Table',
            ]
        );

        $mform->setDefault('type', 'cfg');

        // Minimal number of non terminals in the exercise.
        $mform->addElement(
            'text',
            'minnonterminal',
            get_string('minnonterminal', 'cfgrammar')
        );

        $mform->setType(
            'minnonterminal',
            PARAM_INT
        );

        $mform->setDefault(
            'minnonterminal',
            3
        );

        $mform->addRule(
            'minnonterminal',
            null,
            'required'
        );

        // Maximum number of non terminals in the exercise.
        $mform->addElement(
            'text',
            'maxnonterminal',
            get_string('maxnonterminal', 'cfgrammar')
        );

        $mform->setType(
            'maxnonterminal',
            PARAM_INT
        );

        $mform->setDefault(
            'maxnonterminal',
            4
        );

        $mform->addRule(
            'maxnonterminal',
            null,
            'required'
        );

        // The number of terminals in the exercise.
        $mform->addElement(
            'text',
            'terminalnumber',
            get_string('terminalnumber', 'cfgrammar')
        );

        $mform->setType(
            'terminalnumber',
            PARAM_INT
        );

        $mform->setDefault(
            'terminalnumber',
            2
        );

        $mform->addRule(
            'terminalnumber',
            null,
            'required'
        );

        // The length of the input string for the exercise.
        $mform->addElement(
            'text',
            'inputstringlength',
            get_string('inputstringlength', 'cfgrammar')
        );

        $mform->setType(
            'inputstringlength',
            PARAM_INT
        );

        $mform->setDefault(
            'inputstringlength',
            3
        );

        $mform->addRule(
            'inputstringlength',
            null,
            'required'
        );

        $this->standard_coursemodule_elements();

        $this->add_action_buttons();
    }

    /**
     * Validation for each exercise.
     */
    public function validation($data, $files) {

        $errors = parent::validation(
            $data,
            $files
        );

        if ($data['minnonterminal'] > $data['maxnonterminal']) {
            $errors['minnonterminal'] =
                get_string(
                    'minlessthanmax',
                    'cfgrammar'
                );
        }

        return $errors;
    }
}
