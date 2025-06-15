<?php
namespace arachi\capabilities\WWW\stage;

/**
 * WWW Stage interface for Arachi framework
 *
 * Defines the contract for managing stages in web applications.
 * Implementing classes must provide methods for navigating between different stages.
 *
 * @package Arachi
 * @subpackage Capabilities.WWW.Stage
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
interface contracts {

    /**
     * Go to stage
     *
     * Navigates to a specific stage in the web application.
     * Requires messages and result parameters, with optional activity and operation.
     *
     * @param array<string, mixed> $h_params Additional parameters
     * @param array<string, array{
     *     required?: bool,
     *     default?: mixed,
     *     value?: mixed,
     *     type?: string,
     *     size_min?: int,
     *     size_max?: int,
     *     on_empty?: string
     * }> $h_args Stage navigation arguments with required parameters
     * @return string|crit Result of stage navigation or error object
     */
    public function WWW_goto_stage(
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