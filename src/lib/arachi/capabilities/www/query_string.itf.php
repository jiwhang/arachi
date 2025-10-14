<?php
namespace arachi\capabilities\www\query_string;

/**
 * WWW Query String Interface for Arachi Framework
 *
 * This file defines the `contracts` interface for handling query strings
 * in web applications within the Arachi framework. It specifies the methods
 * that any class implementing query string capabilities must provide, ensuring
 * a consistent API for managing URL query parameters.
 *
 * @package Arachi
 * @subpackage capabilities.www.query_string
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

/**
 * WWW Query String Contracts Interface
 *
 * This interface defines the contract for classes that manage web application
 * query string parameters. Implementations must provide methods for getting,
 * setting, merging, validating, and loading query string data, ensuring a
 * standardized approach to handling URL parameters.
 */
interface contracts {

    /**
     * Retrieves the current query string parameters.
     *
     * This method is responsible for providing access to the processed and
     * structured query string parameters relevant to the web application.
     *
     * @param array<string, mixed> $h_params Additional parameters that might influence the retrieval.
     * @param array<string, array{
     *     required?: bool,
     *     value?: mixed,
     *     type?: string,
     *     size_min?: int,
     *     size_max?: int,
     *     on_empty?: string
     * }> $h_args Query string arguments with potential validation rules.
     * @return array<string, array{value: mixed}> An associative array of current query string parameters.
     */
    public function www_get_query_string(
        array $h_params = [],
        array $h_args = []   
    );

    /**
     * Sets new query string parameters.
     *
     * This method is responsible for updating the internal storage of query string
     * parameters. It requires at least one query string parameter to be provided.
     *
     * @param array<string, mixed> $h_params Additional parameters that might influence the setting.
     * @param array<string, array{
     *     required?: bool,
     *     value?: mixed,
     *     type?: string,
     *     size_min?: int,
     *     size_max?: int,
     *     on_empty?: string
     * }> $h_args Query string arguments with potential validation rules.
     * @return bool|errors\crit TRUE on successful setting, or a critical error object if validation fails.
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
     * Merges additional query string parameters with existing ones.
     *
     * This method allows for extending or overriding existing query string parameters
     * with new values. It requires at least one query string parameter to be provided.
     *
     * @param array<string, mixed> $h_params Additional parameters that might influence the merging.
     * @param array<string, array{
     *     required?: bool,
     *     value?: mixed,
     *     type?: string,
     *     size_min?: int,
     *     size_max?: int,
     *     on_empty?: string
     * }> $h_args Query string arguments with potential validation rules.
     * @return bool|errors\crit TRUE on successful merging, or a critical error object if validation fails.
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
     * Validates the query string parameters against specified operation and activity rules.
     *
     * This method ensures that the incoming query string parameters meet the requirements
     * defined for a particular application operation and activity. It checks for required
     * parameters and applies type and size constraints.
     *
     * @param array<string, mixed> $h_params Additional parameters that might influence the validation.
     * @param array<string, array{
     *     required?: bool,
     *     value?: mixed,
     *     type?: string,
     *     size_min?: int,
     *     size_max?: int,
     *     on_empty?: string
     * }> $h_args Validation arguments with required parameters (e.g., 'op', 'activity').
     * @return bool|errors\crit TRUE if validation passes, or a critical error object if validation fails.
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
     * Loads query string parameters based on the specified operation and activity.
     *
     * This method populates the internal query string storage with values relevant
     * to the current application operation and activity, typically by extracting
     * them from the HTTP request.
     *
     * @param array<string, mixed> $h_params Additional parameters that might influence the loading.
     * @param array<string, array{
     *     required?: bool,
     *     value?: mixed,
     *     type?: string,
     *     size_min?: int,
     *     size_max?: int,
     *     on_empty?: string
     * }> $h_args Loading arguments with required parameters (e.g., 'op', 'activity').
     * @return array<string, array{value: mixed}>|errors\crit An associative array of loaded query string parameters, or a critical error object on failure.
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
