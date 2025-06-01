<?php
namespace arachi\capabilities\WWW\query_string;

/**
 * WWW Query String interface for Arachi framework
 *
 * Defines the contract for handling query strings in web applications.
 * Implementing classes must provide methods for managing URL query parameters.
 *
 * @package Arachi
 * @subpackage Capabilities.WWW.QueryString
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
interface contracts {

    /**
     * Get query string
     *
     * Retrieves the current query string parameters.
     *
     * @param array $h_params Additional parameters
     * @param array $h_args Query string arguments
     * @return mixed Current query string parameters
     */
    public function WWW_get_query_string(
        array $h_params = [],
        array $h_args = []   
    );

    /**
     * Set query string
     *
     * Sets new query string parameters.
     * Requires at least one query string parameter.
     *
     * @param array $h_params Additional parameters
     * @param array $h_args Query string arguments with validation rules
     * @return mixed Result of setting the query string
     */
    public function WWW_set_query_string(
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
     * @param array $h_params Additional parameters
     * @param array $h_args Query string arguments with validation rules
     * @return mixed Result of merging the query string
     */
    public  function WWW_merge_query_string(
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
     * @param array $h_params Additional parameters
     * @param array $h_args Validation arguments with required parameters
     * @return mixed Validation result
     */
    public function WWW_validate_query_string(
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
     * @param array $h_params Additional parameters
     * @param array $h_args Loading arguments with required parameters
     * @return mixed Loaded query string parameters
     */
    public function WWW_load_query_string(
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