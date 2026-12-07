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
     * Get the number of exercises for an existing activity.
     *
     * @return int
     */
    protected function get_exercise_count(): int {
        global $DB;

        if (empty($this->current->instance)) {
            return 1;
        }

        $count = $DB->count_records(
            'cfgrammar_exercises',
            ['cfgrammarid' => $this->current->instance]
        );

        return max(1, $count);
    }

    /**
     * Add a single exercise definition to the repeat array.
     *
     * @param array $repeatarray
     */
    protected function add_exercise_elements(array &$repeatarray): void {

        $repeatarray[] = $this->_form->createElement(
            'header',
            'exerciseheader',
            get_string('exercise', 'cfgrammar')
        );

        $repeatarray[] = $this->_form->createElement(
            'select',
            'cfgtype',
            get_string('cfgtype', 'cfgrammar'),
            [
                'cfg' => 'CFG Builder',
                'cyk' => 'CYK Table',
            ]
        );

        $repeatarray[] = $this->_form->createElement(
            'text',
            'minnonterminal',
            get_string('minnonterminal', 'cfgrammar')
        );

        $repeatarray[] = $this->_form->createElement(
            'text',
            'maxnonterminal',
            get_string('maxnonterminal', 'cfgrammar')
        );

        $repeatarray[] = $this->_form->createElement(
            'text',
            'terminalnumber',
            get_string('terminalnumber', 'cfgrammar')
        );

        $repeatarray[] = $this->_form->createElement(
            'text',
            'inputstringlength',
            get_string('inputstringlength', 'cfgrammar')
        );
    }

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

        $mform->setType(
            'name',
            PARAM_TEXT
        );

        $mform->addRule(
            'name',
            null,
            'required'
        );

        // Maximum number of attempts at form submission.
        $mform->addElement(
            'text',
            'maxattempts',
            get_string('maxattempts', 'cfgrammar')
        );

        $mform->setType(
            'maxattempts',
            PARAM_INT
        );

        $mform->setDefault(
            'maxattempts',
            0
        );

        $mform->addRule(
            'maxattempts',
            null,
            'required'
        );

        // Standard moodle introduction elements for the activity instance.
        $this->standard_intro_elements();

        // Exercise section.
        $repeatarray = [];

        $this->add_exercise_elements($repeatarray);

        $repeateloptions = [];

        $repeateloptions['cfgtype']['default'] = 'cfg';

        $repeateloptions['minnonterminal']['type'] = PARAM_INT;
        $repeateloptions['minnonterminal']['default'] = 3;

        $repeateloptions['maxnonterminal']['type'] = PARAM_INT;
        $repeateloptions['maxnonterminal']['default'] = 4;

        $repeateloptions['terminalnumber']['type'] = PARAM_INT;
        $repeateloptions['terminalnumber']['default'] = 2;

        $repeateloptions['inputstringlength']['type'] = PARAM_INT;
        $repeateloptions['inputstringlength']['default'] = 3;

        $repeatcount = $this->get_exercise_count();

        $this->repeat_elements(
            $repeatarray,
            $repeatcount,
            $repeateloptions,
            'numexercises',
            'addexercise',
            1,
            get_string('addexercise', 'cfgrammar'),
            true
        );

        // Standard course module settings.
        $this->standard_coursemodule_elements();

        // Save / cancel buttons.
        $this->add_action_buttons();
    }

    /**
     * Validation.
     *
     * @param array $data
     * @param array $files
     * @return array
     */
    public function validation($data, $files) {

        $errors = parent::validation(
            $data,
            $files
        );

        if (!empty($data['minnonterminal'])) {
            foreach ($data['minnonterminal'] as $index => $min) {
                $max = $data['maxnonterminal'][$index] ?? null;

                if ($max === null) {
                    continue;
                }

                if ((int)$min > (int)$max) {
                    $errors["minnonterminal[$index]"] =
                        get_string(
                            'minlessthanmax',
                            'cfgrammar'
                        );
                }

                if ((int)$min < 1) {
                    $errors["minnonterminal[$index]"] =
                        get_string(
                            'required'
                        );
                }

                if ((int)$max < 1) {
                    $errors["maxnonterminal[$index]"] =
                        get_string(
                            'required'
                        );
                }

                if ((int)$data['terminalnumber'][$index] < 1) {
                    $errors["terminalnumber[$index]"] =
                        get_string(
                            'required'
                        );
                }

                if ((int)$data['inputstringlength'][$index] < 1) {
                    $errors["inputstringlength[$index]"] =
                        get_string(
                            'required'
                        );
                }
            }
        }

        return $errors;
    }
}
