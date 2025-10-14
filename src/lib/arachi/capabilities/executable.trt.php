<?php
declare(strict_types=1);
namespace arachi\capabilities\executable;

use arachi\system;
use arachi\system\errors;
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

    /**
     * @var array<string, array{
     *     callback: string,
     *     status: 'enabled'|'disabled',
     *     result: mixed,
     *     h_params: array<string, mixed>,
     *     h_store: array<string, mixed>
     * }> $h_phases Phase definitions for execution
     */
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
     * Execute the object's phases
     * 
     * Main execution method that runs through all enabled phases in sequence.
     * Tracks execution time and status, and handles phase results.
     * 
     * The execution flow follows these steps:
     * 1. Start execution time tracking
     * 2. Run through all phases in sequence
     * 3. End execution time tracking
     * 4. Log execution details
     * 5. Return success or failure
     *
     * @return errors|bool TRUE on successful execution, error object on failure
     */
    public function execute(): errors|bool {

        //Start the execution clock
        $this->_start_execution_time();

        //Run
        $b_result = $this->_run();

        //Stop the execution clock.
        $this->_end_execution_time();

        $h_meta = $this->get_meta(a_meta: ['execution_started_at', 'execution_ended_at', 'execution_time']);
        summary::write(o_obj: $this, message: "Execution Started at: {$h_meta['execution_started_at']}");
        summary::write(o_obj: $this, message: "Execution Ended at: {$h_meta['execution_ended_at']}");
        summary::write(o_obj: $this, message: "Execution Duration: {$h_meta['execution_time']}");

        //Phase run failed.
        if($b_result !== TRUE) {
            $this->set_meta(meta: 'execution_status', value: 'FAILED');
            summary::write(o_obj: $this, message: 'Execution Status: FAILED');

            return errors\crit::create(message: 'Failed to execute: ' . get_class($this));
        }

        $this->set_meta(meta: 'execution_status', value: 'SUCCESS');
        summary::write(o_obj: $this, message: 'Execution Status: SUCCESS');

        return TRUE;
    }

    /**
     * Authentication phase
     * 
     * Handles the authentication phase of execution. This method verifies
     * the identity of the user or system making the request.
     * 
     * In the base implementation, this method simply returns success.
     * Derived classes should override this method to implement actual authentication logic.
     *
     * @param array<string, mixed> $h_params Parameters for the authentication phase
     * @return array{
     *     return: bool,
     *     h_params: array<string, mixed>
     * }|errors Array with 'return' status and parameters, or error object
     */
    protected function _authenticate(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    /**
     * Authorization phase
     * 
     * Handles the authorization phase of execution. This method verifies
     * that the authenticated user or system has permission to perform the requested action.
     * 
     * In the base implementation, this method simply returns success.
     * Derived classes should override this method to implement actual authorization logic.
     *
     * @param array<string, mixed> $h_params Parameters for the authorization phase
     * @return array{
     *     return: bool,
     *     h_params: array<string, mixed>
     * }|errors Array with 'return' status and parameters, or error object
     */
    protected function _authorize(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    /**
     * Build phase
     * 
     * Handles the build phase of execution. This method constructs the output
     * or response based on the results of the implementation phase.
     * 
     * In the base implementation, this method simply returns success.
     * Derived classes should override this method to implement actual build logic.
     *
     * @param array<string, mixed> $h_params Parameters for the build phase
     * @return array{
     *     return: bool,
     *     h_params: array<string, mixed>
     * }|errors Array with 'return' status and parameters, or error object
     */
    protected function _build(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];

    }

    /**
     * Cleanup phase
     * 
     * Handles the cleanup phase of execution. This method performs any necessary
     * cleanup operations after execution is complete, such as closing connections
     * or releasing resources.
     * 
     * In the base implementation, this method simply returns success.
     * Derived classes should override this method to implement actual cleanup logic.
     *
     * @param array<string, mixed> $h_params Parameters for the cleanup phase
     * @return array{
     *     return: bool,
     *     h_params: array<string, mixed>
     * }|errors Array with 'return' status and parameters, or error object
     */
    protected function _cleanup(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    /**
     * Completion phase
     * 
     * Handles the completion phase of execution. This method finalizes the execution
     * process, possibly performing final validations or transformations on the output.
     * 
     * In the base implementation, this method simply returns success.
     * Derived classes should override this method to implement actual completion logic.
     *
     * @param array<string, mixed> $h_params Parameters for the completion phase
     * @return bool|array{
     *     return: bool,
     *     h_params: array<string, mixed>
     * }|errors TRUE, array with 'return' status and parameters, or error object
     */
    protected function _complete(
        array $h_params = [],
    ): bool|array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    /**
     * End execution time tracking
     * 
     * Stops the execution time tracking and calculates the total execution time.
     * Stores the end time and duration in the meta data.
     *
     * @return bool TRUE on success
     */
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
     * Implementation phase
     * 
     * Handles the implementation phase of execution. This method performs the main
     * business logic or core functionality of the execution.
     * 
     * In the base implementation, this method simply returns success.
     * Derived classes should override this method to implement actual implementation logic.
     *
     * @param array<string, mixed> $h_params Parameters for the implementation phase
     * @return array{
     *     return: bool,
     *     h_params: array<string, mixed>
     * }|errors Array with 'return' status and parameters, or error object
     */
    protected function _implement(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    /**
     * Initialization phase
     * 
     * Handles the initialization phase of execution. This method sets up any
     * necessary resources or state before the main execution begins.
     * 
     * In the base implementation, this method simply returns success.
     * Derived classes should override this method to implement actual initialization logic.
     *
     * @param array<string, mixed> $h_params Parameters for the initialization phase
     * @return array{
     *     return: bool,
     *     h_params: array<string, mixed>
     * }|errors Array with 'return' status and parameters, or error object
     */
    protected function _initialize(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    /**
     * Check if a phase was successful
     * 
     * Determines if a specific execution phase completed successfully.
     * Checks the phase status in the output data to make this determination.
     *
     * @param string $phase The name of the phase to check
     * @return bool TRUE if the phase was successful, FALSE otherwise
     */
    protected function _is_phase_success(
        string $phase
    ): bool {
        $h_phases = $this->get_output(output: 'h_phases');

        //Phase failed.
        if(isset($h_phases[$phase]) and $h_phases[$phase] === FALSE) {
            return FALSE;
        }

        return TRUE;
    }

    /**
     * Preparation phase
     * 
     * Handles the preparation phase of execution. This method prepares any
     * necessary resources or state before the implementation phase.
     * 
     * In the base implementation, this method simply returns success.
     * Derived classes should override this method to implement actual preparation logic.
     *
     * @param array<string, mixed> $h_params Parameters for the preparation phase
     * @return array{
     *     return: bool,
     *     h_params: array<string, mixed>
     * }|errors Array with 'return' status and parameters, or error object
     */
    protected function _prepare(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    /**
     * Run execution phases
     * 
     * Core method that runs through all enabled execution phases in sequence.
     * Handles phase callbacks, phase jumping, and error conditions.
     * 
     * This method:
     * 1. Gets the defined phases from the object
     * 2. Iterates through each phase in order
     * 3. Calls the appropriate callback for each phase
     * 4. Handles the result of each phase (success, failure, or jumping to another phase)
     *
     * @param string|null $phase Optional starting phase name
     * @param array<string, mixed> $h_params Parameters to pass to phase callbacks
     * @return bool|errors TRUE on successful execution, error object on failure
     */
    protected function _run(
        ?string $phase = NULL,
        array $h_params = []
    ) {
        $hh_phases = $this->get_property(property: 'h_phases');
        //$this->get_property();
        if(empty($hh_phases)) {
            return errors\crit::create(message: 'Phases not defined.');
        }

        $b_phase_found = FALSE;
        foreach($hh_phases as $current_phase => $h_phase) {

            //If phases specified, we need to start from the specified phase.
            if(!empty($phase) and $phase == $current_phase) {
                $b_phase_found = TRUE;
            }

            //The specified phase not found yet, move on to the next phase.
            if(!empty($phase) and !$b_phase_found) {
                continue;
            }

            //If this phase not enabled, skip and go on to the next phase.
            if($h_phase['status'] !== 'enabled') {
                continue;
            }

            //if this phase is not callable, fire CRIT.
            if(!method_exists($this, $h_phase['callback']) or !is_callable([$this, $h_phase['callback']])) {
                return errors\crit::create(message: "Failed to run the phase: $current_phase. The callback: {$h_phase['callback']} is not callable.");
            }

            summary::write(o_obj: $this, message: "Phase started: '$current_phase'");

            //Call the callback for the phase.
            $m_return = $this->call_callback(callback: $h_phase['callback'], h_params: $h_params);
            //$m_return = $this->{$h_phase['callback']}();

            summary::write(o_obj: $this, message: "Phase ended: '$current_phase'");

            //This phase failed to run, return.
            if(system::is_error($m_return) or $m_return === FALSE) {
                summary::write(o_obj: $this, message: "Phase status: 'FAILED'");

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
                summary::write(o_obj: $this, message: "Phase status: JUMPING to '$m_return'");
                return $this->_run(phase: $m_return);
            }

            if(
                is_array($m_return) and
                !empty($m_return['phase']) and
                !empty($hh_phases[$m_return['phase']])
            ) {

                $h_params = $m_return['h_params'] ?? [];
                summary::write(o_obj: $this, message: "Phase status: JUMPING to '{$m_return['phase']}'");
                return $this->_run(phase: $m_return['phase'], h_params: $h_params);
            }

            /*
            if(is_string($m_return) and !empty($hh_phases[$m_return])) {
                return $this->_run(phase: $m_return);
            }
            */

            //Successfully ran the phase, move on to the next phase.
            if($m_return === TRUE) {
                summary::write(o_obj: $this, message: "Phase status: 'SUCCESS'");                continue;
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
                summary::write(o_obj: $this, message: "Phase status: 'SUCCESS'");
                continue;
            }

            //Unknow error
            //echo $phase;
            return $m_return;
        }

        return TRUE;
    }

    /**
     * Start execution time tracking
     * 
     * Begins tracking execution time by storing the current time in meta data.
     * This is called at the beginning of the execute method.
     *
     * @return bool TRUE on success
     */
    protected function _start_execution_time(): bool {

        $this->set_meta(meta: 'execution_started_at', value: microtime(TRUE));

        return TRUE;
    }

    /**
     * Translation phase
     * 
     * Handles the translation phase of execution. This method translates input
     * data into a format suitable for the implementation phase.
     * 
     * In the base implementation, this method simply returns success.
     * Derived classes should override this method to implement actual translation logic.
     *
     * @param array<string, mixed> $h_params Parameters for the translation phase
     * @return array{
     *     return: bool,
     *     h_params: array<string, mixed>
     * }|errors Array with 'return' status and parameters, or error object
     */
    protected function _translate(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    /**
     * Validation phase
     * 
     * Handles the validation phase of execution. This method validates input
     * data and parameters before proceeding with the implementation phase.
     * 
     * In the base implementation, this method simply returns success.
     * Derived classes should override this method to implement actual validation logic.
     *
     * @param array<string, mixed> $h_params Parameters for the validation phase
     * @return array{
     *     return: bool,
     *     h_params: array<string, mixed>
     * }|errors Array with 'return' status and parameters, or error object
     */
    protected function _validate(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }
}
