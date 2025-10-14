<?php
declare(strict_types=1);
namespace arachi\capabilities\www\form;

/**
 * www Form capabilities trait for Arachi framework
 *
 * Provides web form handling functionality including form construction
 * and field management.
 *
 * @package Arachi
 * @subpackage capabilities.www.form
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;

trait implementations {

    /**
     * Construct a web form with elements
     *
     * Builds a form structure by mapping form elements to fields and query strings.
     * Applies callbacks to elements and handles validation.
     *
     * @param array<string, mixed> $h_form Form configuration array with shape:
     *                                     ['h_elements' => array<string, array{
     *                                         field?: string,
     *                                         query_string?: string,
     *                                         value?: mixed,
     *                                         on_empty?: string,
     *                                         a_callbacks?: array<int, array{
     *                                             callback: string,
     *                                             resource?: string,
     *                                             return_as?: string,
     *                                             on_empty?: string,
     *                                             h_params?: array<string, mixed>
     *                                         }>
     *                                     }>]
     * @param array<string, array{value: mixed}> $h_fields_meta Metadata for fields including default values
     * @param array<string, array{value: mixed}> $h_query_strings Query string parameters to use for form values
     * @param array<int, array{
     *     alert: 'danger'|'warning'|'info'|'success',
     *     level: 'error'|'warning'|'info'|'success',
     *     message: string
     * }> $ah_validations Validation rules for form elements
     * @return array<string, mixed>|crit Constructed form array or critical error
     */
    protected function www_construct_form(
        array $h_form,
        array $h_fields_meta = [],
        array $h_query_strings = [],
        array $ah_validations = []
    ) {
        foreach($h_form['h_elements'] as $element => $h_element) {

            $field_associated = FALSE;   
            $query_string_associated = FALSE;   

            //The element has to be associated with at least one: 'field' or 'query_string'.
            if(!empty($h_element['field'])) {
                $field_associated = $h_element['field'];   
            }

            if(!empty($h_element['query_string'])) {
                $query_string_associated = $h_element['query_string'];   
            }

            //Set the element's value to the field's value.
            if($field_associated) {
                if( 
                    !array_key_exists($field_associated, $h_fields_meta) or
                    !array_key_exists('value', $h_fields_meta[$field_associated])
                ) {
                    return errors\crit::create(message: "Cannot construct form, cannot map '$element' to field, field  '$field_associated' does not exist.");
                }
                $h_form['h_elements'][$element]['value'] = $h_fields_meta[$field_associated]['value'];
            } 

            //Set the element's value to the query string's value.
            if($query_string_associated) {
                if(   
                    array_key_exists($query_string_associated, $h_query_strings) and
                    array_key_exists('value', $h_query_strings[$query_string_associated])
                ) {
                    $h_form['h_elements'][$element]['value'] = $h_query_strings[$query_string_associated]['value'];
                }
            }

            if($this->_www_stop_processing_item(h_item: $h_form['h_elements'][$element])) {
                continue;
            }

            //Apply callbacks.
            $h_form['h_elements'][$element] = $this->_www_apply_callback(
                item_key: $element,
                h_items: $h_form['h_elements']
            );
        }

        return $h_form;
    }
}
