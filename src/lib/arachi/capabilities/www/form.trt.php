<?php
declare(strict_types=1);
namespace arachi\capabilities\www\form;

/**
 * WWW Form Capabilities Trait Implementations
 *
 * This trait provides concrete implementations for handling web forms within
 * the Arachi framework. It includes functionality for constructing form structures,
 * mapping form elements to data fields and query string parameters, and applying
 * callbacks for dynamic processing or validation of form elements.
 *
 * @package Arachi
 * @subpackage capabilities.www.form
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;

trait implementations {

    /**
     * Constructs a web form by processing its elements and mapping them to data sources.
     *
     * This method iterates through each element defined in the form configuration,
     * attempts to populate its value from provided field metadata or query string parameters,
     * and applies any specified callbacks. It ensures that form elements are correctly
     * initialized and processed before the form is rendered or used.
     *
     * @param array<string, mixed> $h_form The form configuration array, typically containing an 'h_elements' key.
     *                                     The structure for 'h_elements' is detailed in the docblock.
     * @param array<string, array{value: mixed}> $h_fields_meta Metadata for fields, including their default or current values.
     * @param array<string, array{value: mixed}> $h_query_strings Query string parameters to use for populating form element values.
     * @param array<int, array{
     *     alert: 'danger'|'warning'|'info'|'success',
     *     level: 'error'|'warning'|'info'|'success',
     *     message: string
     * }> $ah_validations An array of validation rules or messages for form elements.
     * @return array<string, mixed>|errors The constructed form array with populated element values, or a critical error object if mapping fails.
     */
    protected function www_construct_form(
        array $h_form,
        array $h_fields_meta = [],
        array $h_query_strings = [],
        array $ah_validations = []
    ) {
        // Iterate through each form element defined in the form configuration.
        foreach($h_form['h_elements'] as $element => $h_element) {

            $field_associated = FALSE;   
            $query_string_associated = FALSE;   

            // Determine if the element is associated with a data field.
            // An element must be associated with at least one of 'field' or 'query_string'.
            if(!empty($h_element['field'])) {
                $field_associated = $h_element['field'];   
            }

            // Determine if the element is associated with a query string parameter.
            if(!empty($h_element['query_string'])) {
                $query_string_associated = $h_element['query_string'];   
            }

            // If the element is associated with a field, set its value from the field's metadata.
            if($field_associated) {
                // Ensure the associated field exists in the provided metadata.
                if ( 
                    !array_key_exists($field_associated, $h_fields_meta) or
                    !array_key_exists('value', $h_fields_meta[$field_associated])
                ) {
                    return errors\crit::create(message: "Cannot construct form, cannot map '$element' to field, field  '$field_associated' does not exist.");
                }
                // Assign the field's value to the form element.
                $h_form['h_elements'][$element]['value'] = $h_fields_meta[$field_associated]['value'];
            } 

            // If the element is associated with a query string, set its value from the query string parameters.
            // Query string values take precedence over field values if both are present.
            if($query_string_associated) {
                // Check if the query string parameter exists and has a value.
                if (   
                    array_key_exists($query_string_associated, $h_query_strings) and
                    array_key_exists('value', $h_query_strings[$query_string_associated])
                ) {
                    // Assign the query string's value to the form element.
                    $h_form['h_elements'][$element]['value'] = $h_query_strings[$query_string_associated]['value'];
                }
            }

            // Check if processing for the current item should be stopped (e.g., due to a specific flag).
            if($this->_www_stop_processing_item(h_item: $h_form['h_elements'][$element])) {
                continue; // Skip to the next element if processing is stopped.
            }

            // Apply any defined callbacks to the form element for further processing or transformation.
            $h_form['h_elements'][$element] = $this->_www_apply_callback(
                item_key: $element,
                h_items: $h_form['h_elements']
            );
        }

        return $h_form; // Return the fully constructed and processed form array.
    }
}