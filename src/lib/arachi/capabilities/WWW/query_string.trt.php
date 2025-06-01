<?php
namespace arachi\capabilities\WWW\query_string;

/**
 * WWW Query String capabilities trait for Arachi framework
 *
 * Provides functionality for managing URL query parameters in web applications.
 * Includes methods for getting, setting, merging, and validating query strings.
 *
 * @package Arachi
 * @subpackage Capabilities.WWW.QueryString
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors\crit;

trait implementations {

    public function WWW_get_query_string(
        array $h_params = [],
        array $h_args = []   
    ) {

        return $this->get_output(['output' => 'h_WWW_query_strings']);
    }

    public function WWW_set_query_string(
        array $h_params = [],
        array $h_args = [
            'h_query_strings' => [
                'required' => TRUE,
            ]
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $this->set_output(
            [
                'output' => 'h_WWW_query_strings',
                'value' => $h_params['h_query_strings'],
            ]
        );
    
        return TRUE;
    }

    public  function WWW_merge_query_string(
        array $h_params = [],
        array $h_args = [
            'h_query_strings' => [
                'required' => TRUE,
            ]
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $this->merge_output(
            [
                'output' => 'h_WWW_query_strings',
                'value' => $h_params['h_query_strings'],
            ]
        );
    
        return TRUE;
    }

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
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $h_meta = $this->get_meta();

        //No query strings defined.
        if(empty($h_meta['h_operations'][$h_params['op']]['h_activities'][$h_params['activity']]['h_query_strings'])) {
            return TRUE;
        }

        //Validate query strings for op/activity pair.
        foreach($h_meta['h_operations'][$h_params['op']]['h_activities'][$h_params['activity']]['h_query_strings'] as $method => $h_query_strings) {
            foreach($h_query_strings as $query_string => $h_query_string) {
                if(TRUE !== ($m_return = $this->_HTTP_validate_query_string(
                    [
                        'method' => $method,
                        'query_string' => $query_string,
                        'required' => $h_query_string['required'] ?? FALSE,
                        'type' => $h_query_string['type'] ?? NULL,
                        'size_min' => $h_query_string['size_min'] ?? NULL,
                        'size_max' => $h_query_string['size_max'] ?? NULL,     
                    ]
                ))) {
                    return $m_return;
                }
            }
        }

        return TRUE;
    }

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
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $h_meta = $this->get_meta();

        //No query strings for this op and activity.
        if(empty($h_meta['h_operations'][$h_params['op']]['h_activities'][$h_params['activity']]['h_query_strings'])) {
            //$this->WWW_set_query_string(['h_query_strings' => []]);
            return TRUE;
        }

        $h_HTTP_query_strings = $this->HTTP_get_query_string();
        $h_WWW_query_strings = [];

        //What about query string from the previous op? submit -> view 
        foreach($h_meta['h_operations'][$h_params['op']]['h_activities'][$h_params['activity']]['h_query_strings'] as $method => $h_query_strings) {
            foreach($h_query_strings as $query_string => $h_query_string) {
                $h_WWW_query_strings[$query_string] = $h_query_string;
                //the query string does not have value.
                if(!isset($h_HTTP_query_strings[$method][$query_string])) {
                    continue;
                }
                $h_WWW_query_strings[$query_string]['value'] = $h_HTTP_query_strings[$method][$query_string];
            }
        }
        $this->WWW_merge_query_string(['h_query_strings' => $h_WWW_query_strings]);

        return TRUE;
    }

    protected function _WWW_query_string_should_be_ignored(
        array $h_params = [],
        array $h_args = [
            'h_query_string' => [
                'required' => TRUE,    
            ]
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        if(
            !empty($h_params['h_query_string']['on_empty']) and
            $h_params['h_query_string']['on_empty'] == 'continue' and
            empty($h_params['h_query_string']['value'])
        ) {
            return TRUE;
        }

        return FALSE;
    }

    /*
     * Constructs object from query strings. 
     *
     **/
    protected function _WWW_translate_query_strings(
        array $h_params = [],
        array $h_args = [
            'h_query_strings' => [
                'required' => TRUE,    
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $h_query_strings = [];
        foreach($h_params['h_query_strings'] as $query_string => $h_query_string) {

            //Pointing to undelying query string?
            if(!empty($h_query_string['query_string']) and !empty($h_params['h_query_strings'][$h_query_string['query_string']])) {
                $h_query_string['value'] = $h_params['h_query_strings'][$h_query_string['query_string']]['value'];
                $h_params['h_query_strings'][$query_string] = $h_query_string;
            }

            if($this->_WWW_stop_processing_item(['h_item' => $h_query_string])) {
                continue;
            }

            //Apply callbacks.
            $h_query_string = $this->_WWW_apply_callback(
                [
                    'item_key' => $query_string,
                    'h_items' => $h_params['h_query_strings']
                ]
            );

            $h_query_strings[$query_string] = $h_query_string;
        }

        return $h_query_strings;
    }

    /*
     * Constructs object from query strings. 
     *
     **/
    protected function _WWW_construct_fields_from_query_strings(
        array $h_params = [],
        array $h_args = [
            'h_fields_meta' => [
                'required' => TRUE,
            ],
            'h_query_strings' => [
                'required' => TRUE,    
            ],
        ]
    ) {
        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);
        
        $h_fields = [];
        
        //For every query string
        foreach($h_params['h_query_strings'] as $query_string => $h_query_string) {
            //Not associated with an underlying field.
            if(empty($h_query_string['field'])) {
                continue;
            }

            //Underlying field the query string is pointing to. 
            $field = $h_query_string['field'];

            //The underlyin field exists?
            if(empty($h_params['h_fields_meta'][$field])) {
                return new crit(message: "Cannot get field from query string, field '$field' does not exist.");
            }

            //Pointing to undelying query string?
            if(!empty($h_query_string['query_string']) and !empty($h_params['h_query_strings'][$h_query_string['query_string']])) {
                $h_query_string['value'] = $h_params['h_query_strings'][$h_query_string['query_string']]['value'];
                $h_params['h_query_strings'][$query_string] = $h_query_string;
            }

            if($this->_WWW_stop_processing_item(['h_item' => $h_query_string])) {
                continue;
            }

            //Apply callbacks.
            $h_query_string = $this->_WWW_apply_callback(
                [
                    'item_key' => $query_string,
                    'h_items' => $h_params['h_query_strings']
                ]
            );

            //Set field.
            if(
                $this->_www_empty(['h_item' => $h_query_string]) and
                array_key_exists('value', $h_params['h_fields_meta'][$field])
            ) {
                //Set to the field's default value.
                $h_fields[$field] = $h_params['h_fields_meta'][$field]['value'];
            } else {
                $h_fields[$field] = $h_query_string['value'];
            }
        }

        return $h_fields;
    }
}