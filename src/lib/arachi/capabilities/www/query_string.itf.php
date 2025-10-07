<?php
namespace arachi\capabilities\www\query_string;

/**
 * www Query String interface for Arachi framework
 *
 * Defines the contract for handling query strings in web applications.
 * Implementing classes must provide methods for managing URL query parameters.
 *
 * @package Arachi
 * @subpackage capabilities.www.query_string
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
interface contracts {

    /**
     * Get query string
     *
     * Retrieves the current query string parameters.
     *
     * @param array<string, mixed> $h_params Additional parameters
     * @param array<string, array{
     *     required?: bool,
     *     value?: mixed,
     *     type?: string,
     *     size_min?: int,
     *     size_max?: int,
     *     on_empty?: string
     * }> $h_args Query string arguments
     * @return array<string, array{value: mixed}> Current query string parameters
     */
    public function www_get_query_string(
        array $h_params = [],
        array $h_args = []   
    );

    /**
     * Set query string
     *
     * Sets new query string parameters.
     * Requires at least one query string parameter.
     *
     * @param array<string, mixed> $h_params Additional parameters
     * @param array<string, array{
     *     required?: bool,
     *     value?: mixed,
     *     type?: string,
     *     size_min?: int,
     *     size_max?: int,
     *     on_empty?: string
     * }> $h_args Query string arguments with validation rules
     * @return bool|crit Result of setting the query string or error object
     */
    public function www_set_query_string(
        array $h_params = [],
        array $h_args = [
            'h_query_strings' => [
                'required' => TRUE,
            ]
        ]
    );

    /**
     * Merge query string
     *
     * Merges additional query string parameters with existing ones.
     * Requires at least one query string parameter.
     *
     * @param array<string, mixed> $h_params Additional parameters
     * @param array<string, array{
     *     required?: bool,
     *     value?: mixed,
     *     type?: string,
     *     size_min?: int,
     *     size_max?: int,
     *     on_empty?: string
     * }> $h_args Query string arguments with validation rules
     * @return bool|crit Result of merging the query string or error object
     */
    public  function www_merge_query_string(
        array $h_params = [],
        array $h_args = [
            'h_query_strings' => [
                'required' => TRUE,
            ]
        ]
    );

    /**
     * Validate query string
     *
     * Validates the query string parameters against the specified operation and activity.
     * Requires both operation and activity parameters.
     *
     * @param array<string, mixed> $h_params Additional parameters
     * @param array<string, array{
     *     required?: bool,
     *     value?: mixed,
     *     type?: string,
     *     size_min?: int,
     *     size_max?: int,
     *     on_empty?: string
     * }> $h_args Validation arguments with required parameters
     * @return bool|crit Validation result or error object
     */
    public function www_validate_query_string(
        array $h_params = [],
        array $h_args = [
            'op' => [
                'required' => true,
            ],
            'activity' => [
                'required' => true,
            ],
        ]
    );

    /**
     * Load query string
     *
     * Loads query string parameters based on the specified operation and activity.
     * Requires both operation and activity parameters.
     *
     * @param array<string, mixed> $h_params Additional parameters
     * @param array<string, array{
     *     required?: bool,
     *     value?: mixed,
     *     type?: string,
     *     size_min?: int,
     *     size_max?: int,
     *     on_empty?: string
     * }> $h_args Loading arguments with required parameters
     * @return array<string, array{value: mixed}>|crit Loaded query string parameters or error object
     */
    public function www_load_query_string(
        array $h_params = [],
        array $h_args = [
            'op' => [
                'required' => true,
            ],
            'activity' => [
                'required' => true,
            ],
        ]
    );
}