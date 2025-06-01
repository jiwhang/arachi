<?php
namespace arachi\helpers\translators;

/**
 * Translator class for Arachi framework
 *
 * Translator class for converting command-line arguments to parameter arrays
 * in the Arachi framework. Extends the translators class to provide
 * functionality for parsing and translating command-line input.
 *
 * @package Arachi
 * @subpackage Helpers.Translators
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\helpers\translators;
use arachi\system;
use arachi\system\errors\crit;
use arachi\system\errors\error;

class translator
    extends translators {

    /**
      *
      *
      *
      */
    protected function _translate_from_argv_to_params(
        array $h_params = [],
        array $h_args = [
            'a_args' => [
                'required' => TRUE,
            ],
        ]
    ) {


        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        array_shift($h_params['a_args']);
        $h_args = [];
        foreach($h_params['a_args'] as $arg) {
            $a_args = explode('=', preg_replace('/^--/', '', $arg));
            if(isset($a_args[1])) {
                $h_args[$a_args[0]] = $a_args[1];
            }
        }

        return $h_args;
    }

    /**
      *
      *
      *
      */
    protected function _translate_from_objects_to_multi_lines(
        array $h_params = [],
        array $h_args = [
            'ao_objs' => [
                'required' => TRUE,
            ],
            'field' => [
                'required' => TRUE, 
            ],
            'b_sort' => [
                'required' => TRUE,
                'default' => FALSE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        foreach($h_params['ao_objs'] as $o_obj) {
            $a_lines[] =  $o_obj->get_field(['field' => $h_params['field']]);
        }

        if($h_params['b_sort']) {
            natcasesort($a_lines);
        }

        $multi_lines = implode("\n", $a_lines);

        return $multi_lines;
    }

    /**
      *
      *
      *
      */
    protected function _translate_from_string_to_number_of_rows(
        array $h_params = [],
        array $h_args = [
            'string' => [
                'required' => TRUE,
            ],
            'seperator' => [
                'required' => TRUE,
            ],
            'return_as' => [
                'required' => TRUE,
                'default' => NULL,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);
        
        $n_rows = substr_count($h_params['string'], $h_params['seperator']);

        return $h_params['return_as'] ? [$h_params['return_as'] => $n_rows] : $n_rows;
    }

    /**
      *
      *
      *
      */
    protected function _translate_from_string_to_multi_lines(
        array $h_params = [],
        array $h_args = [
            'string' => [
                'required' => TRUE,
            ],
            'seperator' => [
                'required' => TRUE,
            ],
            'b_sort' => [
                'required' => TRUE,
                'default' => FALSE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $a_lines = preg_split($h_params['seperator'], $h_params['string']);
        $a_lines_cleaned = [];
        foreach($a_lines as $line) {
            $line = str_replace(["\r", "\t"], ['', '', ''], trim($line));
            if($line == '') {
                continue;
            }
            $a_lines_cleaned[] = $line;
        }
        $a_lines_cleaned = array_unique($a_lines_cleaned);
        if($h_params['b_sort']) {
            natcasesort($a_lines_cleaned);
        }

        $multi_lines = implode("\n", $a_lines_cleaned);

        return $multi_lines;
    }

    protected function _translate_from_string_to_array(
        array $h_params = [],
        array $h_args = [
            'string' => [
                'required' => TRUE,
            ],
            'seperator' => [
                'required' => TRUE,
            ],
            'b_sort' => [
                'required' => TRUE,
                'default' => FALSE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $a_lines = preg_split($h_params['seperator'], $h_params['string']);
        $a_lines_cleaned = [];
        foreach($a_lines as $line) {
            $line = str_replace(["\r", "\t"], ['', '', ''], trim($line));
            if($line == '') {
                continue;
            }
            $a_lines_cleaned[] = $line;
        }
        $a_lines_cleaned = array_unique($a_lines_cleaned);
        if($h_params['b_sort']) {
            natcasesort($a_lines_cleaned);
        }

        return $a_lines_cleaned;
    }
    /**
      *
      *
      *
      */
    protected function _translate_from_json_to_pretty_json(
        array $h_params = [],
        array $h_args = [
            'json' => [
                'required' => TRUE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        if(
            !is_array($h_field = json_decode($h_params['json'], TRUE)) or
            !(json_last_error() == JSON_ERROR_NONE)
        ) {

            return new crit(message: 'Cannot translate JSON to pretty JSON.');
        }

        return json_encode($h_field, JSON_PRETTY_PRINT);
    }

    /**
      *
      *
      *
      */
    protected function _translate_from_object_to_string(
        array $h_params = [],
        array $h_args = [
            'o_obj' => [
                'required' => TRUE,
            ],
            'field' => [
                'required' => TRUE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $string = $h_params['o_obj']->get_field(['field' => $h_params['field']]);

        return $string;
    }

    /**
      *
      *
      *
      */
    protected function _translate_from_objects_to_array(
        array $h_params = [],
        array $h_args = [
            'ao_objs' => [
                'required' => TRUE,
            ],
            'field' => [
                'required' => TRUE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);
        $a_array = [];

        //Loop through each objects
        foreach($h_params['ao_objs'] as $o_obj) {
            $a_array[] =  $o_obj->get_field(['field' => $h_params['field']]);
        }

        return $a_array;
    }

    

    /**
      *
      *
      *
      */
    protected function _translate_from_resource_to_list(
        array $h_params = [],
        array $h_args = [
            'resource' => [
                'required' => TRUE,
            ],
            'key' => [
                'required' => TRUE,
            ],
            'value' => [
                'required' => TRUE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $h_list = [];

        $o_resource = $this->get_resource_object(type: $h_params['resource']);
        if(system::is_error($ah_result = $o_resource->fetch(
            [
                'map_to' => 'others',
                'want' => 'hash',
            ]
        ))) {

            return new crit(message: 'Cannot translate resource to list.');
        }

        //Loop through each objects
        foreach($ah_result as $h_result) {
            $h_list[$h_result[$h_params['key']]] = $h_result[$h_params['value']];
        }

        return $h_list;
    }

    /**
      *
      *
      *
     */
    /*
    protected function _translate_from_multi_lines_to_objects(
        array $h_params = [],
        array $h_args = [
            'multi_lines' => [
                'required' => TRUE,
            ],
            'resource' => [
                'required' => TRUE,
            ],
            'resource_key' => [
                'required' => TRUE,
            ],
            'seperator' => [
                'required' => TRUE,
            ],
            'b_auto_create' => [
                'required' => TRUE,
                'default' => FALSE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $a_lines = preg_split($h_params['seperator'], $h_params['multi_lines']);
        $o_resource= $this->get_resource_object(['type' => $h_params['resource']]);
        
        //Fetch $ao_resources using resource_key
        if(
            \arachi\system::system_is_error($ao_resources = $o_resource->fetch(
                [
                    'h_query_params' => [
                        'a_conditions' => [ 
                            [$h_params['resource_key'] => $a_lines, 'IN'] 
                        ],    
                    ],
                    'map_to' => 'others',
                ]
            ))) {
            return new \arachi\system\errors\crit(['message' => "Cannot load object field: $ao_resources->system_error_message"]);
        }

        //Check loaded objects.
        $a_resources = [];
        foreach($ao_resources as $o_resource) {
            $a_resources[]= $o_resource->get_field(['field' => $h_params['resource_key']]);
        }

        //Couldn't load all resources.
        if(!empty($a_diff = array_diff($a_lines, $a_resources))) {
            if(!$h_params['b_auto_create']) {
                return new \arachi\system\errors\crit(['message' => "Cannot load all objects: " . implode(', ', $a_diff)]);
            }
            //Create the objects.
            foreach($a_diff as $diff) {
                $o_resource= $this->get_resource_object(['type' => $h_params['resource']]);
                $o_resource->set_field(['h_fields' => [$h_params['resource_key'] => $diff]]);
                if(\arachi\system::system_is_error($id = $o_resource->create())) {
                    return new \arachi\system\errors\crit(['message' => "Cannot create object: $id->system_error_message"]);
                }
                $ao_resources[] = $o_resource;
            }
        }

        return $ao_resources;
    }
    */
    /**
      *
      *
      *
     */
    /*
    protected function _translate_from_array_to_objects(
        array $h_params = [],
        array $h_args = [
            'resource' => [
                'required' => TRUE,
            ],
            'a_array' => [
                'required' => TRUE,
            ],
            'resource_key' => [
                'required' => TRUE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);
        //Instantiate $o_resource. 
        $o_resource= $this->get_resource_object(['type' => $h_params['resource']]);
        
        //Fetch $ao_resources using resource_key
        if(
            \arachi\system::system_is_error($ao_resources = $o_resource->fetch(
                [
                    'h_query_params' => [
                        'a_conditions' => [ 
                            [$h_params['resource_key'] => $h_params['a_array'], 'IN'] 
                        ],    
                    ],
                    'map_to' => 'others',
                ]
            ))) {
            return new \arachi\system\errors\crit(['message' => "Cannot load object field: $ao_resources->system_error_message"]);
        }

        return $ao_resources;
    }
    */

    /**
      *
      *
      *
      */
    protected function _translate_from_date_time_to_local_date_time(
        array $h_params = [],
        array $h_args = [
            'date_time' => [
                'required' => TRUE,
            ],
            'timezone' => [
                'required' => TRUE,
            ],
            'local_timezone' => [
                'required' => TRUE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);
        
        if(empty($time = strtotime($h_params['date_time']))) {
            return new crit(message: "Cannot parse string '{$h_params['date_time']}' to time.");
        }

        //Convert local date time to timestamp.
        date_default_timezone_set($h_params['local_timezone']);
        //-4 hours
        $local_date_time = date('Y-m-d H:i:s', $time);
        date_default_timezone_set($h_params['timezone']);
        
        return $local_date_time;
    }

    /**
      *
      *
      *
      */
    protected function _translate_from_local_date_time_to_date_time(
        array $h_params = [],
        array $h_args = [
            'local_date_time' => [
                'required' => TRUE,
            ],
            'timezone' => [
                'required' => TRUE,
            ],
            'local_timezone' => [
                'required' => TRUE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);
        
        //Convert local date time to timestamp.
        //+4 hours
        date_default_timezone_set($h_params['local_timezone']);
        if(empty($time = strtotime($h_params['local_date_time']))) {
            return new error(message: "Cannot parse string '{$h_params['local_date_time']}' to time.");
        }
        date_default_timezone_set($h_params['timezone']);
        $date_time = date('Y-m-d H:i:s', $time);
        
        return $date_time;
    }
    
    /**
      *
      *
      *
      */
    public function translate(
        array $h_params = [],
        array $h_args = [
            'from' => [
                'required' => TRUE,
            ],
            'to' => [
                'required' => TRUE, 
            ],
            'h_params' => [
                'default' => [],
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $callback = "_translate_from_{$h_params['from']}_to_{$h_params['to']}";
        
        return $this->$callback($h_params['h_params']);
    }
}