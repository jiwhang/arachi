<?php
declare(strict_types=1);
namespace arachi\capabilities\www\query_string;

/**
 * www Query String capabilities trait for Arachi framework
 *
 * Provides functionality for managing URL query parameters in web applications.
 * Includes methods for getting, setting, merging, and validating query strings.
 *
 * @package Arachi
 * @subpackage capabilities.www.query_string
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;

trait implementations {

    /**
     * Get www query string parameters
     *
     * Retrieves the query string parameters specific to the www capability.
     * Returns an array of query string parameters.
     *
     * @return array<string, array{
     *     value?: mixed,
     *     field?: string,
     *     query_string?: string,
     *     required?: bool,
     *     type?: string,
     *     size_min?: int,
     *     size_max?: int,
     *     on_empty?: 'continue'|'stop'
     * }> Query string parameters
     */
    public function www_get_query_string() {

        return $this->get_output(output: 'h_www_query_strings');
    }

    /**
     * Set www query string parameters
     *
     * Sets the query string parameters for the www capability.
     * Returns TRUE on success.
     *
     * @param array<string, array{
     *     value?: mixed,
     *     field?: string,
     *     query_string?: string,
     *     required?: bool,
     *     type?: string,
     *     size_min?: int,
     *     size_max?: int,
     *     on_empty?: 'continue'|'stop'
     * }> $h_query_strings Query string parameters to set
     * @return bool TRUE on success
     */
    public function www_set_query_string(
        array $h_query_strings
    ) {
        $this->set_output(
            output: 'h_www_query_strings',
            value: $h_query_strings
        );

        return TRUE;
    }

    /**
     * Merge www query string parameters
     *
     * Merges additional query string parameters into the current www query strings.
     * Returns TRUE on success.
     *
     * @param array<string, array{
     *     value?: mixed,
     *     field?: string,
     *     query_string?: string,
     *     required?: bool,
     *     type?: string,
     *     size_min?: int,
     *     size_max?: int,
     *     on_empty?: 'continue'|'stop'
     * }> $h_query_strings Query string parameters to merge
     * @return bool TRUE on success
     */
    public function www_merge_query_string(
        array $h_query_strings
    ) {
        $this->merge_output(
            output: 'h_www_query_strings',
            value: $h_query_strings
        );

        return TRUE;
    }

    /**
     * Validate www query string parameters
     *
     * Validates query string parameters for a specific operation and activity.
     * Checks if required parameters exist and meet type and size constraints.
     * Returns TRUE if validation passes, or an error message array if validation fails.
     *
     * @param string $op Operation name to validate query strings for
     * @param string $activity Activity name to validate query strings for
     * @return bool|array<int, array{
     *     alert: 'danger'|'warning'|'info'|'success',
     *     level: 'error'|'warning'|'info'|'success',
     *     message: string
     * }> TRUE if validation passes, or array of error messages
     */
    public function www_validate_query_string(
        string $op,
        string $activity
    ) {
        $h_meta = $this->get_meta();

        //No query strings defined.
        if(empty($h_meta['h_operations'][$op]['h_activities'][$activity]['h_query_strings'])) {
            return TRUE;
        }

        //Validate query strings for op/activity pair.
        foreach($h_meta['h_operations'][$op]['h_activities'][$activity]['h_query_strings'] as $method => $h_query_strings) {
            foreach($h_query_strings as $query_string => $h_query_string) {
                if(TRUE !== ($m_return = $this->_HTTP_validate_query_string(
                    method: $method,
                    query_string: $query_string,
                    required: $h_query_string['required'] ?? FALSE,
                    type: $h_query_string['type'] ?? NULL,
                    size_min: $h_query_string['size_min'] ?? NULL,
                    size_max: $h_query_string['size_max'] ?? NULL
                ))) {
                    return $m_return;
                }
            }
        }

        return TRUE;
    }

    /**
     * Load www query string parameters
     *
     * Loads query string parameters from HTTP request for a specific operation and activity.
     * Populates the www query strings with values from the HTTP query strings.
     * Returns TRUE on success.
     *
     * @param string $op Operation name to load query strings for
     * @param string $activity Activity name to load query strings for
     * @return bool TRUE on success
     */
    public function www_load_query_string(
        string $op,
        string $activity
    ) {
        $h_meta = $this->get_meta();

        //No query strings for this op and activity.
        if(empty($h_meta['h_operations'][$op]['h_activities'][$activity]['h_query_strings'])) {
            //$this->www_set_query_string(h_query_strings: []);
            return TRUE;
        }

        $h_HTTP_query_strings = $this->HTTP_get_query_string();
        $h_www_query_strings = [];

        //What about query string from the previous op? submit -> view 
        foreach($h_meta['h_operations'][$op]['h_activities'][$activity]['h_query_strings'] as $method => $h_query_strings) {
            foreach($h_query_strings as $query_string => $h_query_string) {
                $h_www_query_strings[$query_string] = $h_query_string;
                //the query string does not have value.
                if(!isset($h_HTTP_query_strings[$method][$query_string])) {
                    continue;
                }
                $h_www_query_strings[$query_string]['value'] = $h_HTTP_query_strings[$method][$query_string];
            }
        }
        $this->www_merge_query_string(h_query_strings: $h_www_query_strings);

        return TRUE;
    }

    /**
     * Check if a query string should be ignored
     *
     * Determines if a query string should be ignored based on its configuration.
     * If the query string is configured to continue when empty and it is empty,
     * it should be ignored.
     *
     * @param array{
     *     value?: mixed,
     *     on_empty?: 'continue'|'stop'
     * } $h_query_string Query string configuration array
     * @return bool TRUE if the query string should be ignored, FALSE otherwise
     */
    protected function _www_query_string_should_be_ignored(
        array $h_query_string
    ) {
        if(
            !empty($h_query_string['on_empty']) and
            $h_query_string['on_empty'] == 'continue' and
            empty($h_query_string['value'])
        ) {
            return TRUE;
        }

        return FALSE;
    }

    /**
     * Translate query strings to processed objects
     *
     * Processes query string parameters by applying callbacks and resolving references.
     * Returns an array of processed query string objects.
     *
     * @param array<string, array{
     *     value?: mixed,
     *     field?: string,
     *     query_string?: string,
     *     required?: bool,
     *     type?: string,
     *     size_min?: int,
     *     size_max?: int,
     *     on_empty?: 'continue'|'stop'
     * }> $h_query_strings Query string parameters to process
     * @return array<string, array{
     *     value?: mixed,
     *     field?: string,
     *     query_string?: string,
     *     required?: bool,
     *     type?: string,
     *     size_min?: int,
     *     size_max?: int,
     *     on_empty?: 'continue'|'stop'
     * }> Processed query string objects
     */
    protected function _www_translate_query_strings(
        array $h_query_strings
    ) {
        $h_processed_query_strings = [];
        foreach($h_query_strings as $query_string => $h_query_string) {

            //Pointing to underlying query string?
            if(!empty($h_query_string['query_string']) and !empty($h_query_strings[$h_query_string['query_string']])) {
                $h_query_string['value'] = $h_query_strings[$h_query_string['query_string']]['value'];
                $h_query_strings[$query_string] = $h_query_string;
            }

            if($this->_www_stop_processing_item(h_item: $h_query_string)) {
                continue;
            }

            //Apply callbacks.
            $h_query_string = $this->_www_apply_callback(
                item_key: $query_string,
                h_items: $h_query_strings
            );

            $h_processed_query_strings[$query_string] = $h_query_string;
        }

        return $h_processed_query_strings;
    }

    /**
     * Construct fields from query strings
     *
     * Builds a fields array from query string parameters by mapping query strings
     * to their corresponding fields and applying any necessary transformations.
     * Returns an array of field values.
     *
     * @param array<string, array{
     *     value?: mixed,
     *     default?: mixed
     * }> $h_fields_meta Metadata for fields including default values
     * @param array<string, array{
     *     value?: mixed,
     *     field?: string,
     *     query_string?: string,
     *     required?: bool,
     *     type?: string,
     *     size_min?: int,
     *     size_max?: int,
     *     on_empty?: 'continue'|'stop'
     * }> $h_query_strings Query string parameters to process
     * @return array<string, mixed>|crit Array of field values or critical error
     */
    protected function _www_construct_fields_from_query_strings(
        array $h_fields_meta,
        array $h_query_strings
    ) {
        $h_fields = [];

        //For every query string
        foreach($h_query_strings as $query_string => $h_query_string) {
            //Not associated with an underlying field.
            if(empty($h_query_string['field'])) {
                continue;
            }

            //Underlying field the query string is pointing to. 
            $field = $h_query_string['field'];

            //The underlying field exists?
            if(empty($h_fields_meta[$field])) {
                return errors\crit::create(message: "Cannot get field from query string, field '$field' does not exist.");
            }

            //Pointing to underlying query string?
            if(!empty($h_query_string['query_string']) and !empty($h_query_strings[$h_query_string['query_string']])) {
                $h_query_string['value'] = $h_query_strings[$h_query_string['query_string']]['value'];
                $h_query_strings[$query_string] = $h_query_string;
            }

            if($this->_www_stop_processing_item(h_item: $h_query_string)) {
                continue;
            }

            //Apply callbacks.
            $h_query_string = $this->_www_apply_callback(
                item_key: $query_string,
                h_items: $h_query_strings
            );

            //Set field.
            if(
                $this->_www_empty(h_item: $h_query_string) and
                array_key_exists('value', $h_fields_meta[$field])
            ) {
                //Set to the field's default value.
                $h_fields[$field] = $h_fields_meta[$field]['value'];
            } else {
                $h_fields[$field] = $h_query_string['value'];
            }
        }

        return $h_fields;
    }
}
