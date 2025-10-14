<?php
declare(strict_types=1);
namespace arachi\core\params;

/**
 * Parameter validation trait for Arachi framework
 *
 * Provides parameter validation functionality for the Arachi framework.
 * Includes methods for validating parameters, rules, and definitions.
 * Ensures type safety and required parameter enforcement.
 *
 * @package Arachi
 * @subpackage Core.Params
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors\crit;

trait implementations {

    /**
     * Validate parameters against rules
     * 
     * Wrapper method that calls the static _validate_params method.
     * Used for validating method parameters against defined rules.
     *
     * @param array{
     *   h_params: array<string, mixed>,
     *   h_args: array<string, mixed>,
     *   h_rules?: array<string, mixed>
     * } $h_params Parameters to validate, typically containing 'h_params' and 'h_args' keys
     * @param array<string, array{
     *   required?: bool,
     *   default?: mixed,
     *   no_empty?: bool,
     *   a_values?: array<mixed>,
     *   type?: string,
     *   cls?: string
     * }> $h_args Argument definitions with validation rules
     * @return bool|crit TRUE if validation passes, error object if validation fails
     */
    protected function _validate_param(
        array $h_params = [],
        array $h_args = []
    ) {

        return self::_validate_params($h_params, $h_args);
    }

    /**
     * Validate parameters against rules (static version)
     * 
     * Core method for parameter validation. Checks if required parameters exist,
     * validates parameter types, and applies validation rules.
     * 
     * This method performs several validation steps:
     * 1. Checks if h_args and h_params exist and are arrays
     * 2. Verifies that all parameters in h_params are defined in h_args
     * 3. Validates parameter definitions using _validate_param_definition
     * 4. Applies additional rules if h_rules is provided
     *
     * @param array{
     *   h_params: array<string, mixed>,
     *   h_args: array<string, mixed>,
     *   h_rules?: array<string, mixed>
     * } $h_params Parameters to validate, must contain 'h_params' and 'h_args' keys
     * @param array<string, array{
     *   required?: bool,
     *   default?: mixed,
     *   no_empty?: bool,
     *   a_values?: array<mixed>,
     *   type?: string,
     *   cls?: string
     * }> $h_args Default argument definitions with validation rules
     * @return bool|crit TRUE if validation passes, error object if validation fails
     */
    static protected function _validate_params(
        array $h_params = [],
        array $h_args = [
            'h_params' => [
                'required' => TRUE,
            ],
            'h_args' => [
                'required' => TRUE,
            ],
            'h_rules' => [],
            'b_create_not_defined' => [],
        ]
    ) {

        //$h_args defines parameters
        if(!array_key_exists('h_args', $h_params) or !is_array($h_params['h_args'])) {
            return new crit(message: "Required param: 'h_args' is either missing or not an array.");
        }

        //$h_params are the actual parameters being passed in.
        if(!array_key_exists('h_params', $h_params) or !is_array($h_params['h_params'])) {
            return new crit(message: "Required param 'h_params' is either missing or not an array.");
        }

        if(array_key_exists('h_rules', $h_params) and !is_array($h_params['h_rules'])) {
            return new crit(message: "Param 'h_rules' must be an array.");
        }

        //Check if all elements in h_params exist in h_args.
        if(!empty($h_invalid_params = array_diff_key($h_params['h_params'], $h_params['h_args']))) {
            return new crit(message: 'Invalid param(s): ' . implode(', ', array_keys($h_invalid_params)));
        }

        //Check args' defintions
        self::_validate_param_definition($h_params['h_params'], $h_params['h_args']);

        //Check rules.
        if(!empty($h_params['h_rules'])) {
            self::_validate_param_rule($h_params['h_params'], $h_params['h_rules']);
        }

        return TRUE;
    }

    /**
     * Validate parameters against complex rules
     * 
     * Applies complex validation rules to parameters, such as:
     * - only_one: Exactly one parameter from a specified set must be provided
     * - at_least_one: At least one parameter from a specified set must be provided
     * - all: All parameters from a specified set must be provided
     *
     * @param array<string, mixed> $h_params Parameters to validate
     * @param array{
     *   only_one?: array<int, string>,
     *   at_least_one?: array<int, string>,
     *   all?: array<int, string>
     * } $h_rules Rules to apply to the parameters
     * @return bool|crit TRUE if validation passes, error object if validation fails
     */
    static protected function _validate_param_rule(
        array $h_params,
        array $h_rules
    ) {

        //Exactly one param from the pool of 'only one' params is required.
        if(!empty($h_rules['only_one']) and is_array($h_rules['only_one'])) {
            if(count($a_params = array_intersect($h_rules['only_one'], array_keys($h_params))) != 1) {
                return new crit(message: "The param rule 'only one' has not been satisfied. param pool: " . implode(', ', $h_rules['only_one']) . ' Specified params: ' . implode(', ', $a_params));
            }
        }

        //At least one param from the pool of 'only one' params is required.
        if(!empty($h_rules['at_least_one']) and is_array($h_rules['at_least_one'])) {
            if(count($a_params = array_intersect($h_rules['at_least_one'], array_keys($h_params))) >= 1) {
                return new crit(message: "The param rule 'at least one' has not been satisfied. param pool: " . implode(', ', $h_rules['at_least_one']) . ' Specified params: ' . implode(', ', $a_params));
            }
        }

        //all params from the pool of 'all' params are required.
        if(!empty($h_rules['all']) and is_array($h_rules['all'])) {
            if(count($a_params = array_intersect($h_rules['all'], array_keys($h_params))) != count($h_rules['all'])) {
                return new crit(message: "The param rule 'all' has not been satisfied. param pool: " . implode(', ', $h_rules['all']) . ' Specified params: ' . implode(', ', $a_params));
            }
        }

        return TRUE;
    }

    /**
     * Validate parameters against their definitions
     * 
     * Checks parameters against their definitions in h_args. For each parameter:
     * - If a default value is defined and the parameter is missing or empty, sets it to the default
     * - Checks if required parameters are present
     * - Validates parameter values against allowed values list if specified
     * - Validates parameter types based on naming conventions or explicit type constraints
     *
     * @param array<string, mixed> &$h_params Parameters to validate, passed by reference to allow modification
     * @param array<string, array{
     *   required?: bool,
     *   default?: mixed,
     *   no_empty?: bool,
     *   a_values?: array<mixed>,
     *   type?: string,
     *   cls?: string
     * }> $h_args Argument definitions with validation rules
     * @return bool|crit TRUE if validation passes, error object if validation fails
     */
    static protected function _validate_param_definition(
        array &$h_params,
        array $h_args
    ) {

        foreach($h_args as $arg => $h_arg) {
            //In h_args but not in h_params. If default value is defined, create the param in h_params and then set it to default value.
            if(array_key_exists('default', $h_arg)) {
                if(
                    !array_key_exists($arg, $h_params) or
                    (!empty($h_arg['no_empty']) and empty($h_params[$arg]))
                ) {
                    $h_params[$arg] = $h_arg['default'];
                }
            }

            //Is this param required and existing?
            if(!empty($h_arg['required']) and !array_key_exists($arg, $h_params)) {
                return new crit(message: "Required param: '$arg' is missing.");
                //return return new \arachi\system\errors\crit(array('message' => "Required param: '$arg' is missing."));
            }

            //Optional arg and the arg wasn't passed in, just continue on to the next arg.
            if(!array_key_exists($arg, $h_params)) {
                continue;
            }

            //Is the value satisfies the requirement?
            if(!empty($h_arg['a_values']) and is_array($h_arg['a_values']) and array_key_exists($arg, $h_params) and !is_null($h_params[$arg]) and !in_array($h_params[$arg], $h_arg['a_values'])) {
                return new crit(message: "Values of param: '$arg' need to be one of " . implode(', ', $h_arg['a_values']));
            }

            //Make sure the prefix of a param and the type of param matchs
            self::_validate_param_type($h_params[$arg], $arg, $h_arg);
        }

        return TRUE;
    }


    /**
     * Validate parameter type
     * 
     * Checks if a parameter's type matches its expected type based on:
     * 1. Explicit type constraint in the 'type' field of h_arg
     * 2. Naming convention prefix (e.g., o_ for objects, a_ for arrays, etc.)
     * 
     * Supported prefixes and their corresponding types:
     * - o_: Object (can also validate against specific class if 'cls' is specified)
     * - a_/h_: Array (can also check if array is not empty if 'no_empty' is specified)
     * - ah_/ha_/aa_/hh_: Array of arrays
     * - ao_/ho_: Array of objects
     *
     * @param mixed $m_param The parameter value to validate
     * @param string $arg The parameter name (used for prefix-based type checking)
     * @param array<string, mixed> $h_arg Argument definition with validation rules
     * @return bool|crit TRUE if validation passes, error object if validation fails
     */
    static protected function _validate_param_type(
        $m_param,
        string $arg,
        array $h_arg
    ) {

        //Determine param type with 'type' arg
        if(!empty($h_arg['type'])) {
            if($h_arg['type'] == 'number') {
                if(!is_numeric($m_param) and !is_null($m_param)) {
                    return new crit(message: "Param: '$arg' must be a 'number'.");
                }
                return TRUE;
            }
            return new crit(message: "Param: '$arg' has unknown type constraint '{$h_arg['type']}'.");
        }

        //Determine param type with a prefix
        if(preg_match('/^o_/', $arg)) {
        //Prefix 'o_'
            if(!is_object($m_param) and $m_param !== NULL) {
            //Type must be an object or NULL.
                return new crit(message: "Param: type of '$arg' needs to be an object.");
            }
            if(!empty($h_arg['cls']) and !($m_param instanceof $h_arg['cls'])) {
            //Class must match, if 'cls' is specified.
                return new crit(message: "Param: '$arg' needs to be an object of class: {$h_arg['cls']}, instead '" . arachi_get_class($m_param) . "' was passed in.");
            }
        } elseif(preg_match('/^(a|h)_/', $arg)) {
        //prefix 'a_' or 'h_'
            if(!is_array($m_param)) {// and $m_param !== NULL) {
            //Type must be an array or NULL.
                return new crit(message: "Param: '$arg' needs to be an array.");
            }
            if(!empty($h_arg['no_empty']) and empty($m_param)) {
            //If 'no_empty' is specified, $arg cannot be an empty array.
                return new crit(message: "Param: '$arg' cannot be empty.");
            }
        } elseif(
            preg_match('/^(ah|ha|aa|hh)_/', $arg) and
            (!is_array($m_param) or (!empty($m_param) and !is_array(current($m_param))))
            /*
            (
                (
                    !is_array($m_param) and
                    $m_param !== NULL
                ) or
                (
                    !empty($m_param) and
                    !is_array(current($m_param))
                )
            )
             */
        ) {
        //Type must be an array of arrays. -- not sure we need this check...
            return new crit(message: "Param: '$arg' needs to be an array of arrays.");
        } elseif(
            preg_match('/^(ao|ho)_/', $arg) and
            (
                !is_array($m_param) or
                (!empty($m_param) and !is_object(current($m_param)))
            )
            /*
            (
                (
                    !is_array($m_param) or
                    $m_param !== NULL
                ) or
                (
                    !empty($m_param) and
                    !is_object(current($m_param))
                )
            )
             */
        ) {
        //Type must be an array of objects.
            return new crit(message: "Param: '$arg' needs to be an array of objects.");
        }
        /*
        elseif(preg_match('/^b_/', $arg) and !is_bool($m_param) and $m_param !== NULL) {
        //Type must be a boolean.
            return new \arachi\system\errors\crit(['message' => "Param: '$arg' must be a boolean."]);
        }
         */

        return TRUE;
    }
}
