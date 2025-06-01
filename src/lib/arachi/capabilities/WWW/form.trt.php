<?php
namespace arachi\capabilities\WWW\form;

/**
 * WWW Form capabilities trait for Arachi framework
 *
 * Provides web form handling functionality including form construction
 * and field management.
 *
 * @package Arachi
 * @subpackage Capabilities.WWW.Form
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors\crit;

trait implementations {

    protected function WWW_construct_form(
        array $h_params = [],
        array $h_args = [
            'h_form' => [
                'required' => TRUE,
            ],
            'h_fields_meta' => [
                'required' => TRUE,
                'default' => [],
            ],
            'h_query_strings' => [
                'required' => TRUE,
                'default' => [],
            ],
            'ah_validations' => [
                'required' => TRUE,
                'default' => [],
            ]
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $h_form = $h_params['h_form'];
        foreach($h_params['h_form']['h_elements'] as $element => $h_element) {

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
                    !array_key_exists($field_associated, $h_params['h_fields_meta']) or
                    !array_key_exists('value', $h_params['h_fields_meta'][$field_associated])
                ) {
                    return new crit(message: "Cannot construct form, cannot map '$element' to field, field  '$field_associated' does not exist.");
                }
                $h_form['h_elements'][$element]['value'] = $h_params['h_fields_meta'][$field_associated]['value'];
            } 
            
            //Set the element's value to the query string's value.
            if($query_string_associated) {
                if(   
                    array_key_exists($query_string_associated, $h_params['h_query_strings']) and
                    array_key_exists('value', $h_params['h_query_strings'][$query_string_associated])
                ) {
                    $h_form['h_elements'][$element]['value'] = $h_params['h_query_strings'][$query_string_associated]['value'];
                }
            } 

            if($this->_WWW_stop_processing_item(['h_item' => $h_form['h_elements'][$element]])) {
                continue;
            }

            //Apply callbacks.
            $h_form['h_elements'][$element] = $this->_WWW_apply_callback(
                [
                    'item_key' => $element,
                    'h_items' => $h_form['h_elements'],
                ]
            );
        }

        return $h_form;
    }
}