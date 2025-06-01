<?php
namespace arachi\capabilities\executable;

use arachi\system;
use arachi\system\errors;
use arachi\system\errors\crit;
use arachi\system\summaries\summary;

/**
 * Executable capabilities trait for Arachi framework
 *
 * Provides execution-related functionality including phase management,
 * authentication, authorization, validation, and implementation phases.
 * Implements a structured execution flow with error handling and summaries.
 *
 * @package Arachi
 * @subpackage Capabilities.Executable
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

trait implementations {

    protected array $h_phases = [
        'initiation' => [
            'callback' => '_initialize',
            'status' => 'enabled',
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'authentication' => [
            'callback' => '_authenticate',
            'status' => 'enabled',
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'validation' => [
            'callback' => '_validate',
            'status' => 'enabled',
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'translation' => [
            'callback' => '_translate',
            'status' => 'enabled',
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'authorization' => [
            'callback' => '_authorize',
            'result' => NULL,
            'status' => 'enabled',
            'h_params' => [],
            'h_store' => [],
        ],
        'preparation' => [
            'callback' => '_prepare',
            'status' => 'enabled',
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'implementation' => [
            'callback' => '_implement',
            'status' => 'enabled',
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'build' => [
            'callback' => '_build',
            'status' => 'enabled',
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'completion' => [
            'callback' => '_complete',
            'status' => 'enabled',
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'cleanup' => [
            'callback' => '_cleanup',
            'status' => 'enabled',
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
    ];

    /**
     * @return errors|bool
     */
    public function execute(): errors|bool {

        //Start the execution clock
        $this->_start_execution_time();

        //Run
        $b_result = $this->_run();

        //Stop the execution clock.
        $this->_end_execution_time();

        $h_meta = $this->get_meta(a_meta: ['execution_started_at', 'execution_ended_at', 'execution_time']);
        new summary(o_obj: $this, message: "Execution Started at: {$h_meta['execution_started_at']}");
        new summary(o_obj: $this, message: "Execution Ended at: {$h_meta['execution_ended_at']}");
        new summary(o_obj: $this, message: "Execution Duration: {$h_meta['execution_time']}");

        //Phase run failed.
        if($b_result !== TRUE) {
            $this->set_meta(meta: 'execution_status', value: 'FAILED');
            new summary(o_obj: $this, message: 'Execution Status: FAILED');

            return new crit(message: 'Failed to execute: ' . get_class($this));
        }

        $this->set_meta(meta: 'execution_status', value: 'SUCCESS');
        new summary(o_obj: $this, message: 'Execution Status: SUCCESS');

        return TRUE;
    }

    /**
     * @param array $h_params
     * @return array|errors
     */
    protected function _authenticate(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    /**
     * @param array $h_params
     * @return array|errors
     */
    protected function _authorize(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    /**
     * @param array $h_params
     * @return array|errors
     */
    protected function _build(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];

    }

    /**
     * @param array $h_params
     * @return array|errors
     */
    protected function _cleanup(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    /**
     * @param array $h_params
     * @return bool|array|errors
     */
    protected function _complete(
        array $h_params = [],
    ): bool|array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    protected function _end_execution_time(): bool {

        $execution_started_at = $this->get_meta(meta: 'execution_started_at');
        $execution_ended_at = microtime(TRUE);

        $this->set_meta(
            h_meta: [
                'execution_ended_at' => $execution_ended_at,
                'execution_time' => $execution_ended_at - $execution_started_at,
            ]
        );

        return TRUE;
    }

    /**
     * @param array $h_params
     * @return array|errors
     */
    protected function _implement(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    /**
     * @param array $h_params
     * @return array|errors
     */
    protected function _initialize(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    protected function _is_phase_success(
        array $h_params = [],
        array $h_args = [
            'phase' => [
                'required' => TRUE,
            ],
        ]
    ): bool {

        $this->validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $h_phases = $this->get_output(output: 'h_phases');

        //Phase failed.
        if(isset($h_phases[$h_params['phase']]) and $h_phases[$h_params['phase']] === FALSE) {
            return FALSE;
        }

        return TRUE;
    }

    /**
     * @param array $h_params
     * @return array|errors
     */
    protected function _prepare(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    protected function _run(
        array $h_params = [],
        array $h_args = [
            'phase' => [],
            'h_params' => [
                'default' => [],
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $hh_phases = $this->get_property(property: 'h_phases');
        $this->get_property();
        if(empty($hh_phases)) {
            return new crit(message: 'Phases not defined.');
        }

        $b_phase_found = FALSE;
        $h_params = $h_params['h_params'];
        foreach($hh_phases as $phase => $h_phase) {

            //If phases specified, we need to start from the specified phase.
            if(!empty($h_params['phase']) and $h_params['phase'] == $phase) {
                $b_phase_found = TRUE;
            }

            //The specified phase not found yet, move on to the next phase.
            if(!empty($h_params['phase']) and !$b_phase_found) {
                continue;
            }

            //If this phase not enabled, skip and go on to the next phase.
            if($h_phase['status'] !== 'enabled') {
                continue;
            }

            //if this phase is not callable, fire CRIT.
            if(!method_exists($this, $h_phase['callback']) or !is_callable([$this, $h_phase['callback']])) {
                return new crit(message: "Failed to run the phase: $phase. The callback: {$h_phase['callback']} is not callable.");
            }

            new summary(o_obj: $this, message: "Phase started: '$phase'");

            //Call the callback for the pahse.
            $m_return = $this->call_callback(callback: $h_phase['callback'], h_params: $h_params);
            //$m_return = $this->{$h_phase['callback']}();

            new summary(o_obj: $this, message: "Phase ended: '$phase'");

            //This phase failed to run, return.
            if(system::is_error($m_return) or $m_return === FALSE) {
                new summary(o_obj: $this, message: "Phase status: 'FAILED'");

                return $m_return;
            }

            /*
            //This phase returned an executable object, execute the object and return.
            if(is_object($m_return) and $m_retuen->can_be_executed) {
                $m_return->set_input(['value' => $this->get_input()]);
                return $m_return->_run();
            }
            */

            //The callback returned a phase, goto the phase.
            if(is_string($m_return) and !empty($hh_phases[$m_return])) {
                new summary(o_obj: $this, message: "Phase status: JUMPING to '$m_return'");

                return $this->_run(['phase' => $m_return]);
            }

            if(
                is_array($m_return) and
                !empty($m_return['phase']) and
                !empty($hh_phases[$m_return['phase']])
            ) {

                $h_params = $m_return['h_params'] ?? [];

                new summary(o_obj: $this, message: "Phase status: JUMPING to '$m_return'");

                return $this->_run(['phase' => $m_return, 'h_params' => $h_params]);
            }

            if(is_string($m_return) and !empty($hh_phases[$m_return])) {
                return $this->_run(['phase' => $m_return]);
            }

            //Successfully ran the phase, move on to the next phase.
            if($m_return === TRUE) {
                $h_params = [];
                new summary(o_obj: $this, message: "Phase status: 'SUCCESS'");
                continue;
            }

            //Successfully ran the phase with h_params, move on to the next phase.
            if(
                is_array($m_return) and
                isset($m_return['return']) and
                $m_return['return'] === TRUE
            ) {
                if(isset($m_return['h_params'])) {
                    $h_params = $m_return['h_params'];
                }
                new summary(o_obj: $this, message: "Phase status: 'SUCCESS'");
                continue;
            }

            //Unknow error
            //echo $phase;
            return $m_return;
        }

        return TRUE;
    }

    /**
     * @return bool
     */
    protected function _start_execution_time(): bool {

        $this->set_meta(meta: 'execution_started_at', value: microtime(TRUE));

        return TRUE;
    }

    /**
     * @param array $h_params
     * @return array|errors
     */
    protected function _translate(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    /**
     * @param array $h_params
     * @return array|errors
     */
    protected function _validate(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }
}