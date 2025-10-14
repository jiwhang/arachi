<?php
declare(strict_types=1);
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
     * Translate command-line arguments to parameter array
     *
     * Converts command-line arguments in the format --key=value to an associative array.
     * Removes the first argument (typically the script name) and processes the remaining
     * arguments by extracting key-value pairs.
     *
     * @param array<int, string> $a_args Array of command-line arguments
     * @return array<string, string> Associative array of parsed command-line arguments
     */
    protected function _translate_from_argv_to_params(
        array $a_args
    ): array {
        array_shift($a_args);
        $h_args = [];
        foreach($a_args as $arg) {
            $a_args = explode('=', preg_replace('/^--/', '', $arg));
            if(isset($a_args[1])) {
                $h_args[$a_args[0]] = $a_args[1];
            }
        }

        return $h_args;
    }

    /**
     * Convert array of objects to multi-line string
     *
     * Extracts a specified field from each object in an array and combines them
     * into a multi-line string with each value on a separate line. Optionally sorts
     * the lines using natural case-insensitive sorting.
     *
     * @param array<int, object> $ao_objs Array of objects to extract fields from
     * @param bool $b_sort Whether to sort the resulting lines
     * @return string Multi-line string with each field value on a separate line
     */
    protected function _translate_from_objects_to_multi_lines(
        array $ao_objs,
        string $field,
        bool $b_sort = FALSE
    ) {
        $a_lines = [];
        foreach($ao_objs as $o_obj) {
            $a_lines[] = $o_obj->get_field(field: $field);
        }

        if($b_sort) {
            natcasesort($a_lines);
        }

        $multi_lines = implode("\n", $a_lines);

        return $multi_lines;
    }

    /**
     * Count occurrences of a separator in a string
     *
     * Counts the number of times a specified separator appears in a string,
     * which can be used to determine the number of rows or elements.
     * Optionally returns the count as a key in an associative array.
     *
     * @param string $string The input string to analyze
     * @param string $seperator The separator string to count
     * @param string|null $return_as Optional key name to use in the return array
     * @return int|array Count of separators or associative array with the count
     */
    protected function _translate_from_string_to_number_of_rows(
        string $string,
        string $seperator,
        ?string $return_as = NULL
    ) {
        $n_rows = substr_count($string, $seperator);

        return $return_as ? [$return_as => $n_rows] : $n_rows;
    }

    /**
     * Split a string into multiple lines
     *
     * Splits a string into an array of lines using the specified separator,
     * cleans and trims each line, and optionally sorts the lines.
     * Returns the lines as a multi-line string.
     *
     * @param string $string The input string to split
     * @param string $seperator The separator pattern to split on
     * @param bool $b_sort Whether to sort the resulting lines
     * @return string Multi-line string with each part on a separate line
     */
    protected function _translate_from_string_to_multi_lines(
        string $string,
        string $seperator,
        bool $b_sort = FALSE
    ) {
        $a_lines = preg_split($seperator, $string);
        $a_lines_cleaned = [];
        foreach($a_lines as $line) {
            $line = str_replace(["\r", "\t"], ['', '', ''], trim($line));
            if($line == '') {
                continue;
            }
            $a_lines_cleaned[] = $line;
        }
        $a_lines_cleaned = array_unique($a_lines_cleaned);
        if($b_sort) {
            natcasesort($a_lines_cleaned);
        }

        $multi_lines = implode("\n", $a_lines_cleaned);

        return $multi_lines;
    }

    /**
     * Split a string into an array
     *
     * Splits a string into an array of elements using the specified separator,
     * cleans and trims each element, removes empty elements, and ensures uniqueness.
     * Optionally sorts the resulting array using natural case-insensitive sorting.
     *
     * @param string $string The input string to split
     * @param string $seperator The separator pattern to split on
     * @param bool $b_sort Whether to sort the resulting array
     * @return array<int, string> Array of unique, non-empty elements from the split string
     */
    protected function _translate_from_string_to_array(
        string $string,
        string $seperator,
        bool $b_sort = FALSE
    ): array {
        $a_lines = preg_split($seperator, $string);
        $a_lines_cleaned = [];
        foreach($a_lines as $line) {
            $line = str_replace(["\r", "\t"], ['', '', ''], trim($line));
            if($line == '') {
                continue;
            }
            $a_lines_cleaned[] = $line;
        }
        $a_lines_cleaned = array_unique($a_lines_cleaned);
        if($b_sort) {
            natcasesort($a_lines_cleaned);
        }

        return $a_lines_cleaned;
    }
    /**
     * Format JSON string for readability
     *
     * Converts a compact JSON string into a formatted, human-readable JSON string
     * with proper indentation and line breaks. Validates that the input is valid JSON
     * and returns an error if the JSON is invalid or not an array/object.
     *
     * @param string $json The JSON string to format
     * @return string|crit Formatted JSON string or error if JSON is invalid
     */
    protected function _translate_from_json_to_pretty_json(
        string $json
    ) {
        if(
            !is_array($h_field = json_decode($json, TRUE)) or
            !(json_last_error() == JSON_ERROR_NONE)
        ) {
            return new crit(message: 'Cannot translate JSON to pretty JSON.');
        }

        return json_encode($h_field, JSON_PRETTY_PRINT);
    }

    /**
     * Extract a field value from an object as a string
     *
     * Retrieves a specified field value from an object using the object's
     * get_field method and returns it as a string.
     *
     * @param object $o_obj The object to extract the field from
     * @param string $field The name of the field to extract
     * @return string The field value as a string
     */
    protected function _translate_from_object_to_string(
        object $o_obj,
        string $field
    ) {
        $string = $o_obj->get_field(field: $field);

        return $string;
    }

    /**
     * Extract field values from multiple objects into an array
     *
     * Retrieves a specified field value from each object in an array of objects
     * using each object's get_field method and returns the values as an array.
     *
     * @param array<int, object> $ao_objs Array of objects to extract fields from
     * @param string $field The name of the field to extract from each object
     * @return array<int, mixed> Array of field values extracted from the objects
     */
    protected function _translate_from_objects_to_array(
        array $ao_objs,
        string $field
    ): array {
        $a_array = [];

        //Loop through each objects
        foreach($ao_objs as $o_obj) {
            $a_array[] = $o_obj->get_field(field: $field);
        }

        return $a_array;
    }



    /**
     * Convert resource data to an associative list
     *
     * Fetches data from a specified resource and converts it into an associative array
     * (key-value pairs) using specified fields as keys and values. Useful for creating
     * dropdown lists or option arrays from resource data.
     *
     * @param string $resource The resource type to fetch data from
     * @param string $key The field to use as the array keys
     * @param string $value The field to use as the array values
     * @return array<string, mixed>|crit Associative array of key-value pairs or error if fetch fails
     */
    protected function _translate_from_resource_to_list(
        string $resource,
        string $key,
        string $value
    ): array|crit {
        $h_list = [];

        $o_resource = $this->get_resource_object(type: $resource);
        if(system::is_error($ah_result = $o_resource->fetch(
            map_to: 'others',
            want: 'hash'
        ))) {
            return new crit(message: 'Cannot translate resource to list.');
        }

        //Loop through each objects
        foreach($ah_result as $h_result) {
            $h_list[$h_result[$key]] = $h_result[$value];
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
     * Convert a date/time from one timezone to another
     *
     * Converts a date/time string from a source timezone to a local timezone.
     * Handles the timezone conversion by temporarily changing the default timezone
     * settings to perform the conversion.
     *
     * @param string $date_time The date/time string to convert
     * @param string $timezone The source timezone
     * @param string $local_timezone The target local timezone
     * @return string|crit Converted date/time string in local timezone format or error if parsing fails
     */
    protected function _translate_from_date_time_to_local_date_time(
        string $date_time,
        string $timezone,
        string $local_timezone
    ) {
        if(empty($time = strtotime($date_time))) {
            return new crit(message: "Cannot parse string '{$date_time}' to time.");
        }

        //Convert local date time to timestamp.
        date_default_timezone_set($local_timezone);
        //-4 hours
        $local_date_time = date('Y-m-d H:i:s', $time);
        date_default_timezone_set($timezone);

        return $local_date_time;
    }

    /**
     * Convert a date/time from local timezone to another timezone
     *
     * Converts a date/time string from a local timezone to a specified target timezone.
     * Handles the timezone conversion by temporarily changing the default timezone
     * settings to perform the conversion.
     *
     * @param string $local_date_time The local date/time string to convert
     * @param string $timezone The target timezone
     * @param string $local_timezone The source local timezone
     * @return string|error Converted date/time string in target timezone format or error if parsing fails
     */
    protected function _translate_from_local_date_time_to_date_time(
        string $local_date_time,
        string $timezone,
        string $local_timezone
    ) {
        //Convert local date time to timestamp.
        //+4 hours
        date_default_timezone_set($local_timezone);
        if(empty($time = strtotime($local_date_time))) {
            return new error(message: "Cannot parse string '{$local_date_time}' to time.");
        }
        date_default_timezone_set($timezone);
        $date_time = date('Y-m-d H:i:s', $time);

        return $date_time;
    }

    /**
     * Main translation method that routes to specific translators
     *
     * Public interface method that dynamically calls the appropriate translation method
     * based on the 'from' and 'to' parameters. Constructs a method name in the format
     * _translate_from_{from}_to_{to} and calls that method with the provided parameters.
     *
     * @param string $from Source format/type for translation
     * @param string $to Target format/type for translation
     * @param array<string, mixed> $h_params Parameters to pass to the specific translator method
     * @return mixed Result of the specific translator method that was called
     */
    public function translate(
        string $from,
        string $to,
        array $h_params = []
    ) {
        $callback = "_translate_from_{$from}_to_{$to}";

        return $this->$callback(...$h_params);
    }
}
