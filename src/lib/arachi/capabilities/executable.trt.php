<?php
declare(strict_types=1);
namespace arachi\capabilities\executable;

use system;
use system\errors;

/**
 * Executable Capabilities Trait Implementations
 *
 * This trait provides a robust and structured execution lifecycle for objects
 * within the Arachi framework. It defines a series of phases (e.g., initiation,
 * authentication, validation, implementation, completion) that an executable
 * object can go through. It includes mechanisms for managing phase execution,
 * handling results, tracking performance, and integrating with the framework's
 * error and summary systems.
 *
 * @package Arachi
 * @subpackage Capabilities.Executable
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

trait implementations {

    /**
     * Defines the execution phases and their configurations.
     *
     * Each phase is an associative array containing:
     * - 'callback': The method name to call for this phase.
     * - 'status': Whether the phase is 'enabled' or 'disabled'.
     * - 'result': Stores the result of the phase execution (initially NULL).
     * - 'h_params': Parameters specific to this phase.
     * - 'h_store': Data storage specific to this phase.
     *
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
            'callback' => '_initialize', // Method to call for initial setup.
            'status' => 'enabled',      // Phase is active.
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'authentication' => [
            'callback' => '_authenticate', // Method to call for user/request authentication.
            'status' => 'enabled',          // Phase is active.
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'validation' => [
            'callback' => '_validate', // Method to call for input and data validation.
            'status' => 'enabled',    // Phase is active.
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'translation' => [
            'callback' => '_translate', // Method to call for data transformation or translation.
            'status' => 'enabled',     // Phase is active.
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'authorization' => [
            'callback' => '_authorize', // Method to call for access control and permissions.
            'result' => NULL,
            'status' => 'enabled',       // Phase is active.
            'h_params' => [],
            'h_store' => [],
        ],
        'preparation' => [
            'callback' => '_prepare', // Method to call for preparing resources or state.
            'status' => 'enabled',   // Phase is active.
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'implementation' => [
            'callback' => '_implement', // Method to call for the core business logic execution.
            'status' => 'enabled',       // Phase is active.
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'build' => [
            'callback' => '_build', // Method to call for constructing the final output/response.
            'status' => 'enabled', // Phase is active.
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'completion' => [
            'callback' => '_complete', // Method to call for finalization and cleanup before returning.
            'status' => 'enabled',    // Phase is active.
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
        'cleanup' => [
            'callback' => '_cleanup', // Method to call for post-execution cleanup (e.g., closing connections).
            'status' => 'enabled',   // Phase is active.
            'result' => NULL,
            'h_params' => [],
            'h_store' => [],
        ],
    ];

    /**
     * Executes the object's defined phases in a structured sequence.
     *
     * This is the main entry point for running an executable object. It orchestrates
     * the execution of all enabled phases, tracks performance metrics, and handles
     * overall success or failure of the execution flow.
     *
     * @return errors|bool TRUE on successful execution of all phases, or an error object on failure of any phase.
     */
    public function execute(): errors|bool {

        // Start tracking the execution time for performance monitoring.
        $this->_start_execution_time();

        // Run through all the defined phases.
        $b_result = $this->_run();

        // Stop tracking the execution time.
        $this->_end_execution_time();

        // Retrieve execution metadata for logging and summary.
        $h_meta = $this->get_meta(a_meta: ['execution_started_at', 'execution_ended_at', 'execution_time']);
        system::write_summary(o_obj: $this, message: "Execution Started at: {$h_meta['execution_started_at']}");
        system::write_summary(o_obj: $this, message: "Execution Ended at: {$h_meta['execution_ended_at']}");
        system::write_summary(o_obj: $this, message: "Execution Duration: {$h_meta['execution_time']}");

        // If any phase returned a non-TRUE result (indicating failure), mark overall execution as FAILED.
        if($b_result !== TRUE) {
            $this->set_meta(meta: 'execution_status', value: 'FAILED');
            system::write_summary(o_obj: $this, message: 'Execution Status: FAILED');

            // Return a critical error indicating overall execution failure.
            return errors\crit::create(message: 'Failed to execute: ' . get_class($this));
        }

        // If all phases completed successfully, mark overall execution as SUCCESS.
        $this->set_meta(meta: 'execution_status', value: 'SUCCESS');
        system::write_summary(o_obj: $this, message: 'Execution Status: SUCCESS');

        return TRUE;
    }

    /**
     * Handles the authentication phase of execution.
     *
     * This method is responsible for verifying the identity of the user or system
     * making the request. In this base implementation, it acts as a placeholder
     * and simply returns success. Derived classes should override this method
     * to implement actual authentication logic (e.g., checking credentials, tokens).
     *
     * @param array<string, mixed> $h_params Parameters relevant to the authentication phase.
     * @return array{
     *     return: bool,
     *     h_params: array<string, mixed>
     * }|errors An array indicating success and potentially modified parameters, or an error object on authentication failure.
     */
    protected function _authenticate(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    /**
     * Handles the authorization phase of execution.
     *
     * This method is responsible for verifying that the authenticated user or system
     * has the necessary permissions to perform the requested action. In this base
     * implementation, it acts as a placeholder and simply returns success. Derived
     * classes should override this method to implement actual authorization logic
     * (e.g., checking roles, permissions).
     *
     * @param array<string, mixed> $h_params Parameters relevant to the authorization phase.
     * @return array{
     *     return: bool,
     *     h_params: array<string, mixed>
     * }|errors An array indicating success and potentially modified parameters, or an error object on authorization failure.
     */
    protected function _authorize(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    /**
     * Handles the build phase of execution.
     *
     * This method is responsible for constructing the final output or response
     * based on the results generated during the implementation phase. In this base
     * implementation, it acts as a placeholder and simply returns success. Derived
     * classes should override this method to implement actual response building logic
     * (e.g., rendering templates, formatting data).
     *
     * @param array<string, mixed> $h_params Parameters relevant to the build phase.
     * @return array{
     *     return: bool,
     *     h_params: array<string, mixed>
     * }|errors An array indicating success and potentially modified parameters, or an error object on build failure.
     */
    protected function _build(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];

    }

    /**
     * Handles the cleanup phase of execution.
     *
     * This method is responsible for performing any necessary cleanup operations
     * after the main execution is complete, regardless of success or failure.
     * This includes tasks like closing database connections, releasing resources,
     * or deleting temporary files. In this base implementation, it acts as a
     * placeholder and simply returns success. Derived classes should override
     * this method to implement actual cleanup logic.
     *
     * @param array<string, mixed> $h_params Parameters relevant to the cleanup phase.
     * @return array{
     *     return: bool,
     *     h_params: array<string, mixed>
     * }|errors An array indicating success and potentially modified parameters, or an error object on cleanup failure.
     */
    protected function _cleanup(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    /**
     * Handles the completion phase of execution.
     *
     * This method is responsible for finalizing the execution process, potentially
     * performing last-minute validations, transformations on the output, or logging
     * final status. In this base implementation, it acts as a placeholder and simply
     * returns success. Derived classes should override this method to implement
     * actual completion logic.
     *
     * @param array<string, mixed> $h_params Parameters relevant to the completion phase.
     * @return bool|array{
     *     return: bool,
     *     h_params: array<string, mixed>
     * }|errors TRUE, an array indicating success and potentially modified parameters, or an error object on completion failure.
     */
    protected function _complete(
        array $h_params = [],
    ): bool|array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    /**
     * Ends the tracking of execution time and calculates the total duration.
     *
     * This method is called at the end of the `execute` method to finalize
     * performance measurement. It stores the end timestamp and the calculated
     * total execution time in the object's metadata.
     *
     * @return bool TRUE on successful completion of time tracking.
     */
    protected function _end_execution_time(): bool {

        // Retrieve the start time of execution from metadata.
        $execution_started_at = $this->get_meta(meta: 'execution_started_at');
        // Get the current microtime to mark the end of execution.
        $execution_ended_at = microtime(TRUE);

        // Store the end time and calculate the total duration, then save to metadata.
        $this->set_meta(
            h_meta: [
                'execution_ended_at' => $execution_ended_at,
                'execution_time' => $execution_ended_at - $execution_started_at,
            ]
        );

        return TRUE;
    }

    /**
     * Handles the implementation phase of execution.
     *
     * This method is where the core business logic or primary functionality
     * of the executable object is performed. In this base implementation, it
     * acts as a placeholder and simply returns success. Derived classes should
     * override this method to implement actual business logic.
     *
     * @param array<string, mixed> $h_params Parameters relevant to the implementation phase.
     * @return array{
     *     return: bool,
     *     h_params: array<string, mixed>
     * }|errors An array indicating success and potentially modified parameters, or an error object on implementation failure.
     */
    protected function _implement(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    /**
     * Handles the initialization phase of execution.
     *
     * This method is responsible for setting up any necessary resources, configurations,
     * or initial state before the main execution phases begin. In this base implementation,
     * it acts as a placeholder and simply returns success. Derived classes should override
     * this method to implement actual initialization logic.
     *
     * @param array<string, mixed> $h_params Parameters relevant to the initialization phase.
     * @return array{
     *     return: bool,
     *     h_params: array<string, mixed>
     * }|errors An array indicating success and potentially modified parameters, or an error object on initialization failure.
     */
    protected function _initialize(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    /**
     * Checks if a specific execution phase completed successfully.
     *
     * This method inspects the internal output data to determine the status of a
     * previously executed phase. It's used to control conditional execution flow.
     *
     * @param string $phase The name of the phase to check (e.g., 'validation', 'authentication').
     * @return bool TRUE if the phase was successful (or not explicitly failed), FALSE otherwise.
     */
    protected function _is_phase_success(
        string $phase
    ): bool {
        // Retrieve the status of all phases from the output storage.
        $h_phases = $this->get_output(output: 'h_phases');

        // If the phase exists in the output and its status is explicitly FALSE, then it failed.
        if(isset($h_phases[$phase]) and $h_phases[$phase] === FALSE) {
            return FALSE;
        }

        return TRUE; // Otherwise, consider the phase successful or not applicable.
    }

    /**
     * Handles the preparation phase of execution.
     *
     * This method is responsible for preparing any necessary resources or state
     * that are required before the core implementation phase. In this base
     * implementation, it acts as a placeholder and simply returns success. Derived
     * classes should override this method to implement actual preparation logic.
     *
     * @param array<string, mixed> $h_params Parameters relevant to the preparation phase.
     * @return array{
     *     return: bool,
     *     h_params: array<string, mixed>
     * }|errors An array indicating success and potentially modified parameters, or an error object on preparation failure.
     */
    protected function _prepare(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    /**
     * The core method that orchestrates the execution of all enabled phases in sequence.
     *
     * This method drives the entire lifecycle of an executable object. It iterates
     * through each defined phase, calls its corresponding callback, and handles
     * the result, including error conditions and phase jumping.
     *
     * @param string|null $phase Optional starting phase name. If provided, execution begins from this phase.
     * @param array<string, mixed> $h_params Parameters to pass to phase callbacks, which can be modified and passed between phases.
     * @return bool|errors TRUE on successful execution of all relevant phases, or an error object on failure.
     */
    protected function _run(
        ?string $phase = NULL,
        array $h_params = []
    ) {
        // Retrieve the full list of defined phases for this executable object.
        $hh_phases = $this->get_property(property: 'h_phases');
        // If no phases are defined, it's a critical configuration error.
        if(empty($hh_phases)) {
            return errors\crit::create(message: 'Phases not defined.');
        }

        $b_phase_found = FALSE; // Flag to indicate if the starting phase has been found.
        // Iterate through each phase in the predefined order.
        foreach($hh_phases as $current_phase => $h_phase) {

            // If a starting phase is specified, skip phases until it is found.
            if(!empty($phase) and $phase == $current_phase) {
                $b_phase_found = TRUE;
            }

            // If a starting phase was specified and not yet found, continue to the next iteration.
            if(!empty($phase) and !$b_phase_found) {
                continue;
            }

            // If the current phase is not enabled, skip it and move to the next.
            if($h_phase['status'] !== 'enabled') {
                continue;
            }

            // If the callback method for the phase is not callable, it's a critical error.
            if(!method_exists($this, $h_phase['callback']) or !is_callable([$this, $h_phase['callback']])) {
                return errors\crit::create(message: "Failed to run the phase: $current_phase. The callback: {$h_phase['callback']} is not callable.");
            }

            // Log the start of the current phase for debugging and profiling.
            system::write_summary(o_obj: $this, message: "Phase started: '$current_phase'");

            // Call the callback method associated with the current phase.
            $m_return = $this->call_callback(callback: $h_phase['callback'], h_params: $h_params);

            // Log the end of the current phase.
            system::write_summary(o_obj: $this, message: "Phase ended: '$current_phase'");

            // If the phase callback returned an error or FALSE, the phase failed.
            if(system\errors::is_error($m_return) or $m_return === FALSE) {
                system::write_summary(o_obj: $this, message: "Phase status: 'FAILED'");
                return $m_return; // Propagate the error.
            }

            /*
            // This commented-out block illustrates how an executable object returned by a phase
            // could be immediately executed and its result returned, effectively delegating control.
            // if(is_object($m_return) and $m_retuen->can_be_executed) {
            //     $m_return->set_input(['value' => $this->get_input()]);
            //     return $m_return->_run();
            // }
            */

            // If the callback returned a string that matches an existing phase name, jump to that phase.
            if(is_string($m_return) and !empty($hh_phases[$m_return])) {
                system::write_summary(o_obj: $this, message: "Phase status: JUMPING to '$m_return'");
                return $this->_run(phase: $m_return); // Recursive call to jump to the new phase.
            }

            // If the callback returned an array indicating a phase jump with parameters.
            if(
                is_array($m_return) and
                !empty($m_return['phase']) and
                !empty($hh_phases[$m_return['phase']])
            ) {
                // Extract parameters for the new phase, if provided.
                $h_params = $m_return['h_params'] ?? [];
                system::write_summary(o_obj: $this, message: "Phase status: JUMPING to '{$m_return['phase']}'");
                return $this->_run(phase: $m_return['phase'], h_params: $h_params); // Recursive call with new parameters.
            }

            /*
            // This commented-out block is a redundant check for string-based phase jumps.
            // if(is_string($m_return) and !empty($hh_phases[$m_return])) {
            //     return $this->_run(phase: $m_return);
            // }
            */

            // If the phase callback returned TRUE, it indicates successful completion, continue to the next phase.
            if($m_return === TRUE) {
                system::write_summary(o_obj: $this, message: "Phase status: 'SUCCESS'");                continue;
            }

            // If the phase callback returned an array with 'return' => TRUE, it indicates successful completion with parameters.
            if(
                is_array($m_return) and
                isset($m_return['return']) and
                $m_return['return'] === TRUE
            ) {
                // Update parameters for subsequent phases if provided by the current phase.
                if(isset($m_return['h_params'])) {
                    $h_params = $m_return['h_params'];
                }
                system::write_summary(o_obj: $this, message: "Phase status: 'SUCCESS'");
                continue;
            }

            // If the return value is not recognized, it indicates an unknown error or unexpected return type.
            // The commented-out echo $phase; was for debugging.
            return $m_return; // Return the unrecognized value as an error.
        }

        return TRUE; // All phases completed successfully.
    }

    /**
     * Starts tracking the execution time.
     *
     * This method records the current microtime at the beginning of the execution
     * process, storing it in the object's metadata. This timestamp is later used
     * to calculate the total execution duration.
     *
     * @return bool TRUE on successful recording of the start time.
     */
    protected function _start_execution_time(): bool {

        // Record the precise start time of execution using microtime(TRUE).
        $this->set_meta(meta: 'execution_started_at', value: microtime(TRUE));

        return TRUE;
    }

    /**
     * Handles the translation phase of execution.
     *
     * This method is responsible for transforming input data or other information
     * into a format suitable for subsequent phases, particularly the implementation phase.
     * In this base implementation, it acts as a placeholder and simply returns success.
     * Derived classes should override this method to implement actual data translation logic.
     *
     * @param array<string, mixed> $h_params Parameters relevant to the translation phase.
     * @return array{
     *     return: bool,
     *     h_params: array<string, mixed>
     * }|errors An array indicating success and potentially modified parameters, or an error object on translation failure.
     */
    protected function _translate(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }

    /**
     * Handles the validation phase of execution.
     *
     * This method is responsible for validating input data, parameters, or any
     * other state required before proceeding with the core implementation logic.
     * In this base implementation, it acts as a placeholder and simply returns success.
     * Derived classes should override this method to implement actual validation rules.
     *
     * @param array<string, mixed> $h_params Parameters relevant to the validation phase.
     * @return array{
     *     return: bool,
     *     h_params: array<string, mixed>
     * }|errors An array indicating success and potentially modified parameters, or an error object on validation failure.
     */
    protected function _validate(
        array $h_params = [],
    ): array|errors {

        return ['return' => TRUE, 'h_params' => $h_params];
    }
}