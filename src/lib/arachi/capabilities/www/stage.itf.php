<?php
namespace arachi\capabilities\www\stage;

/**
 * WWW Stage Interface for Arachi Framework
 *
 * This file defines the `contracts` interface for managing stages in web applications
 * within the Arachi framework. It specifies the methods that any class implementing
 * stage management capabilities must provide, ensuring a consistent API for
 * navigating between different application states or steps in a workflow.
 *
 * @package Arachi
 * @subpackage capabilities.www.stage
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

/**
 * WWW Stage Contracts Interface
 *
 * This interface defines the contract for classes that manage application stages.
 * Implementations must provide a method for transitioning between stages,
 * handling associated parameters, messages, and results.
 */
interface contracts {

    /**
     * Navigates to a specific stage in the web application.
     *
     * This method is responsible for controlling the flow of the application by
     * transitioning to a new stage. It takes parameters for the target operation,
     * activity, any associated messages, and a result code to determine the next state.
     *
     * @param array<string, mixed> $h_params Additional parameters that might influence the stage navigation.
     * @param array<string, array{
     *     required?: bool,
     *     default?: mixed,
     *     value?: mixed,
     *     type?: string,
     *     size_min?: int,
     *     size_max?: int,
     *     on_empty?: string
     * }> $h_args Stage navigation arguments with required parameters (e.g., 'activity', 'op', 'ah_messages', 'result').
     * @return string|errors\crit The name of the phase to execute next, or a critical error object if stage navigation fails.
     */
    public function www_goto_stage(
        array $h_params = [],
        array $h_args = [
            'activity' => [],
            'op' => [],
            'ah_messages' => [
                'required' => TRUE,
                'default' => [],
            ],
            'result' => [
                'required' => TRUE,
            ]
        ]
    );
}
