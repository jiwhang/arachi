<?php
declare(strict_types=1);
namespace arachi\capabilities\www\query_string;

/**
 * WWW Query String Capabilities Trait Implementations
 *
 * This trait provides concrete implementations for managing URL query parameters
 * within web applications. It offers functionalities for getting, setting, merging,
 * validating, and translating query string parameters, ensuring robust handling
 * of incoming request data.
 *
 * @package Arachi
 * @subpackage capabilities.www.query_string
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;

trait implementations {

    /**
     * Retrieves the query string parameters specific to the WWW capability.
     *
     * This method acts as a getter for the internally stored WWW query string parameters.
     * These parameters are typically processed and validated versions of the raw HTTP query strings.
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
     * }> An associative array of WWW query string parameters.
     */
    public function www_get_query_string() {

        // Retrieve the 'h_www_query_strings' from the internal output storage.
        return $this->get_output(output: 'h_www_query_strings');
    }

    /**
     * Sets the query string parameters for the WWW capability.
     *
     * This method allows explicit setting of the WWW query string parameters,
     * overriding any previously stored values. It's used to store the processed
     * and validated query string data internally.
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
     * }> $h_query_strings An associative array of query string parameters to set.
     * @return bool TRUE on success.
     */
    public function www_set_query_string(
        array $h_query_strings
    ) {
        // Store the provided query strings in the internal output storage.
        $this->set_output(
            output: 'h_www_query_strings',
            value: $h_query_strings
        );

        return TRUE;
    }

    /**
     * Merges additional query string parameters into the current WWW query strings.
     *
     * This method allows for dynamic addition or overriding of WWW query string
     * parameters after initial loading, maintaining a flexible approach to request data.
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
     * }> $h_query_strings An associative array of query string parameters to merge.
     * @return bool TRUE on success.
     */
    public function www_merge_query_string(
        array $h_query_strings
    ) {
        // Merge the provided query strings with the existing ones in the output storage.
        $this->merge_output(
            output: 'h_www_query_strings',
            value: $h_query_strings
        );

        return TRUE;
    }

    /**
     * Validates WWW query string parameters for a specific operation and activity.
     *
     * This method iterates through predefined query string validation rules for a given
     * operation and activity. It leverages the HTTP capability's validation methods
     * to check for required parameters, data types, and size constraints.
     *
     * @param string $op The operation name for which to validate query strings.
     * @param string $activity The activity name for which to validate query strings.
     * @return bool|array<int, array{
     *     alert: 'danger'|'warning'|'info'|'success',
     *     level: 'error'|'warning'|'info'|'success',
     *     message: string
     * }> TRUE if all query string validations pass, or an array of error messages if any validation fails.
     */
    public function www_validate_query_string(
        string $op,
        string $activity
    ) {
        $h_meta = $this->get_meta();

        // If no query strings are defined for the given operation/activity, validation passes by default.
        if(empty($h_meta['h_operations'][$op]['h_activities'][$activity]['h_query_strings'])) {
            return TRUE;
        }

        // Iterate through each HTTP method (GET/POST) and its associated query strings for validation.
        foreach($h_meta['h_operations'][$op]['h_activities'][$activity]['h_query_strings'] as $method => $h_query_strings) {
            // For each query string, apply the HTTP capability's validation rules.
            foreach($h_query_strings as $query_string => $h_query_string) {
                // Call the lower-level HTTP query string validation method.
                if(TRUE !== ($m_return = $this->_HTTP_validate_query_string(
                    method: $method,
                    query_string: $query_string,
                    required: $h_query_string['required'] ?? FALSE,
                    type: $h_query_string['type'] ?? NULL,
                    size_min: $h_query_string['size_min'] ?? NULL,
                    size_max: $h_query_string['size_max'] ?? NULL
                ))) {
                    return $m_return; // If validation fails, return the error messages immediately.
                }
            }
        }

        return TRUE; // All query strings passed validation.
    }

    /**
     * Loads WWW query string parameters from the HTTP request for a specific operation and activity.
     *
     * This method populates the internal WWW query string storage with values extracted
     * from the raw HTTP request, based on the configuration for the current operation and activity.
     *
     * @param string $op The operation name for which to load query strings.
     * @param string $activity The activity name for which to load query strings.
     * @return bool TRUE on success.
     */
    public function www_load_query_string(
        string $op,
        string $activity
    ) {
        $h_meta = $this->get_meta();

        // If no query strings are defined for this operation and activity, there's nothing to load.
        if(empty($h_meta['h_operations'][$op]['h_activities'][$activity]['h_query_strings'])) {
            //$this->www_set_query_string(h_query_strings: []); // Optionally, clear previous query strings.
            return TRUE;
        }

        // Retrieve the raw HTTP query strings (GET/POST) from the HTTP capability.
        $h_HTTP_query_strings = $this->HTTP_get_query_string();
        $h_www_query_strings = [];

        // The comment below refers to handling query strings from previous operations (e.g., form submission to view).
        // What about query string from the previous op? submit -> view 

        // Iterate through configured query strings for the current operation/activity.
        foreach($h_meta['h_operations'][$op]['h_activities'][$activity]['h_query_strings'] as $method => $h_query_strings) {
            foreach($h_query_strings as $query_string => $h_query_string) {
                $h_www_query_strings[$query_string] = $h_query_string;
                // If the query string does not have a value in the HTTP request, skip.
                if(!isset($h_HTTP_query_strings[$method][$query_string])) {
                    continue;
                }
                // Assign the value from the HTTP request to the WWW query string.
                $h_www_query_strings[$query_string]['value'] = $h_HTTP_query_strings[$method][$query_string];
            }
        }
        // Merge the loaded WWW query strings into the application's state.
        $this->www_merge_query_string(h_query_strings: $h_www_query_strings);

        return TRUE;
    }

    /**
     * Determines if a query string parameter should be ignored.
     *
     * This method checks the 'on_empty' configuration of a query string. If 'on_empty'
     * is set to 'continue' and the query string's value is empty, it indicates that
     * the parameter should be ignored during further processing.
     *
     * @param array{
     *     value?: mixed,
     *     on_empty?: 'continue'|'stop'
     * } $h_query_string The query string configuration array.
     * @return bool TRUE if the query string should be ignored, FALSE otherwise.
     */
    protected function _www_query_string_should_be_ignored(
        array $h_query_string
    ) {
        // Ignore if 'on_empty' is 'continue' and the value is empty.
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
     * Translates and processes query string parameters by applying callbacks and resolving references.
     *
     * This method takes raw query string configurations, applies any associated callbacks,
     * and resolves internal references to produce a set of processed query string objects.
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
     * }> $h_query_strings An associative array of query string parameters to process.
     * @return array<string, array{
     *     value?: mixed,
     *     field?: string,
     *     query_string?: string,
     *     required?: bool,
     *     type?: string,
     *     size_min?: int,
     *     size_max?: int,
     *     on_empty?: 'continue'|'stop'
     * }> An associative array of processed query string objects.
     */
    protected function _www_translate_query_strings(
        array $h_query_strings
    ) {
        $h_processed_query_strings = [];
        // Iterate through each query string to apply processing.
        foreach($h_query_strings as $query_string => $h_query_string) {

            // If a query string points to an underlying query string, resolve its value.
            if(!empty($h_query_string['query_string']) and !empty($h_query_strings[$h_query_string['query_string']])) {
                $h_query_string['value'] = $h_query_strings[$h_query_string['query_string']]['value'];
                $h_query_strings[$query_string] = $h_query_string;
            }

            // Check if processing for the current query string should be stopped or ignored.
            if($this->_www_stop_processing_item(h_item: $h_query_string)) {
                continue; // Skip to the next query string if processing is stopped.
            }

            // Apply any defined callbacks to the query string for further processing or transformation.
            $h_query_string = $this->_www_apply_callback(
                item_key: $query_string,
                h_items: $h_query_strings
            );

            // Store the processed query string.
            $h_processed_query_strings[$query_string] = $h_query_string;
        }

        return $h_processed_query_strings;
    }

    /**
     * Constructs a fields array from processed query string parameters.
     *
     * This method maps query string parameters to their corresponding business fields,
     * applying transformations and handling default values. It bridges the gap between
     * raw request data and structured application data.
     *
     * @param array<string, array{
     *     value?: mixed,
     *     default?: mixed
     * }> $h_fields_meta Metadata for fields, including their default values.
     * @param array<string, array{
     *     value?: mixed,
     *     field?: string,
     *     query_string?: string,
     *     required?: bool,
     *     type?: string,
     *     size_min?: int,
     *     size_max?: int,
     *     on_empty?: 'continue'|'stop'
     * }> $h_query_strings An associative array of processed query string parameters.
     * @return array<string, mixed>|errors An associative array of field values, or a critical error object if a referenced field does not exist.
     */
    protected function _www_construct_fields_from_query_strings(
        array $h_fields_meta,
        array $h_query_strings
    ) {
        $h_fields = [];

        // Iterate through each query string to construct the corresponding field.
        foreach($h_query_strings as $query_string => $h_query_string) {
            // If a query string is not associated with an underlying field, skip it.
            if(empty($h_query_string['field'])) {
                continue;
            }

            // Get the name of the underlying field the query string is pointing to.
            $field = $h_query_string['field'];

            // Ensure the underlying field exists in the provided field metadata.
            if(empty($h_fields_meta[$field])) {
                return errors\crit::create(message: "Cannot get field from query string, field '$field' does not exist.");
            }

            // If a query string points to an underlying query string, resolve its value.
            if(!empty($h_query_string['query_string']) and !empty($h_query_strings[$h_query_string['query_string']])) {
                $h_query_string['value'] = $h_query_strings[$h_query_string['query_string']]['value'];
                $h_query_strings[$query_string] = $h_query_string;
            }

            // Check if processing for the current query string should be stopped or ignored.
            if($this->_www_stop_processing_item(h_item: $h_query_string)) {
                continue; // Skip to the next query string if processing is stopped.
            }

            // Apply any defined callbacks to the query string for further processing or transformation.
            $h_query_string = $this->_www_apply_callback(
                item_key: $query_string,
                h_items: $h_query_strings
            );

            // Set the field's value. If the query string is empty and the field has a default value, use the default.
            if(
                $this->_www_empty(h_item: $h_query_string) and
                array_key_exists('value', $h_fields_meta[$field])
            ) {
                // Set to the field's default value if the query string is empty.
                $h_fields[$field] = $h_fields_meta[$field]['value'];
            } else {
                // Otherwise, use the processed value from the query string.
                $h_fields[$field] = $h_query_string['value'];
            }
        }

        return $h_fields; // Return the constructed array of field values.
    }
}