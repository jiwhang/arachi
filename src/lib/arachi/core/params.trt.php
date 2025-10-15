<?php
declare(strict_types=1);
namespace arachi\core\params;

/**
 * Parameter Validation Trait Implementations
 *
 * This trait provides concrete implementations for robust parameter validation
 * within the Arachi framework. It includes methods for validating parameters
 * against predefined rules, ensuring type safety, checking for required values,
 * and applying complex validation logic based on various criteria. This is crucial
 * for maintaining data integrity and preventing unexpected application behavior.
 *
 * @package Arachi
 * @subpackage Core.Params
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors\crit;

trait implementations {

    /**
     * Validates parameters against a set of defined rules.
     *
     * This method acts as a wrapper, delegating the actual validation logic to the
     * static `_validate_params` method. It is typically used for validating method
     * parameters against predefined argument definitions.
     *
     * @param array{
     *   h_params: array<string, mixed>,
     *   h_args: array<string, mixed>,
     *   h_rules?: array<string, mixed>
     * } $h_params An associative array containing the actual parameters (`h_params`) and their definitions (`h_args`).
     * @param array<string, array{
     *   required?: bool,
     *   default?: mixed,
     *   no_empty?: bool,
     *   a_values?: array<mixed>,
     *   type?: string,
     *   cls?: string
     * }> $h_args Argument definitions with validation rules.
     * @return bool|crit TRUE if validation passes, or a critical error object if validation fails.
     */
    protected function _validate_param(
        array $h_params = [],
        array $h_args = []
    ) {

        // Delegate the validation to the static `_validate_params` method.
        return self::_validate_params($h_params, $h_args);
    }

    /**
     * Core method for static parameter validation against rules.
     *
     * This method performs comprehensive validation of parameters. It checks for the
     * existence and type of required parameter definitions, verifies that all passed
     * parameters are expected, validates individual parameter definitions, and applies
     * additional complex rules if provided.
     *
     * @param array{
     *   h_params: array<string, mixed>,
     *   h_args: array<string, mixed>,
     *   h_rules?: array<string, mixed>
     * } $h_params An associative array containing the actual parameters (`h_params`) and their definitions (`h_args`).
     * @param array<string, array{
     *   required?: bool,
     *   default?: mixed,
     *   no_empty?: bool,
     *   a_values?: array<mixed>,
     *   type?: string,
     *   cls?: string
     * }> $h_args Default argument definitions with validation rules.
     * @return bool|crit TRUE if validation passes, or a critical error object if validation fails.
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

        // Validate that the 'h_args' key exists and is an array within the `$h_params` array.
        if(!array_key_exists('h_args', $h_params) or !is_array($h_params['h_args'])) {
            return crit::create(message: "Required param: 'h_args' is either missing or not an array.");
        }

        // Validate that the 'h_params' key exists and is an array within the `$h_params` array.
        if(!array_key_exists('h_params', $h_params) or !is_array($h_params['h_params'])) {
            return crit::create(message: "Required param 'h_params' is either missing or not an array.");
        }

        // Validate that the optional 'h_rules' key, if present, is an array.
        if(array_key_exists('h_rules', $h_params) and !is_array($h_params['h_rules'])) {
            return crit::create(message: "Param 'h_rules' must be an array.");
        }

        // Check if all parameters passed in `h_params` are defined in `h_args`.
        if(!empty($h_invalid_params = array_diff_key($h_params['h_params'], $h_params['h_args']))) {
            return crit::create(message: 'Invalid param(s): ' . implode(', ', array_keys($h_invalid_params)));
        }

        // Validate each parameter against its definition (required, default, type, etc.).
        self::_validate_param_definition($h_params['h_params'], $h_params['h_args']);

        // If complex rules are provided, validate parameters against those rules.
        if(!empty($h_params['h_rules'])) {
            self::_validate_param_rule($h_params['h_params'], $h_params['h_rules']);
        }

        return TRUE; // All validations passed.
    }

    /**
     * Validates parameters against complex, high-level rules.
     *
     * This method applies rules such as `only_one`, `at_least_one`, and `all`
     * to a set of parameters, ensuring that specific combinations or quantities
     * of parameters are present or absent.
     *
     * @param array<string, mixed> $h_params The actual parameters to validate.
     * @param array{
     *   only_one?: array<int, string>,
     *   at_least_one?: array<int, string>,
     *   all?: array<int, string>
     * } $h_rules The complex validation rules to apply.
     * @return bool|crit TRUE if validation passes, or a critical error object if validation fails.
     */
    static protected function _validate_param_rule(
        array $h_params,
        array $h_rules
    ) {

        // Rule: Exactly one parameter from the 'only_one' pool must be provided.
        if(!empty($h_rules['only_one']) and is_array($h_rules['only_one'])) {
            // Check if the count of intersecting parameters is exactly one.
            if(count($a_params = array_intersect($h_rules['only_one'], array_keys($h_params))) != 1) {
                return crit::create(message: "The param rule 'only one' has not been satisfied. param pool: " . implode(', ', $h_rules['only_one']) . ' Specified params: ' . implode(', ', $a_params));
            }
        }

        // Rule: At least one parameter from the 'at_least_one' pool must be provided.
        if(!empty($h_rules['at_least_one']) and is_array($h_rules['at_least_one'])) {
            // Check if the count of intersecting parameters is one or more.
            if(count($a_params = array_intersect($h_rules['at_least_one'], array_keys($h_params))) >= 1) {
                return crit::create(message: "The param rule 'at least one' has not been satisfied. param pool: " . implode(', ', $h_rules['at_least_one']) . ' Specified params: ' . implode(', ', $a_params));
            }
        }

        // Rule: All parameters from the 'all' pool must be provided.
        if(!empty($h_rules['all']) and is_array($h_rules['all'])) {
            // Check if the count of intersecting parameters matches the count of required parameters.
            if(count($a_params = array_intersect($h_rules['all'], array_keys($h_params))) != count($h_rules['all'])) {
                return crit::create(message: "The param rule 'all' has not been satisfied. param pool: " . implode(', ', $h_rules['all']) . ' Specified params: ' . implode(', ', $a_params));
            }
        }

        return TRUE; // All rules passed validation.
    }

    /**
     * Validates parameters against their individual definitions.
     *
     * This method iterates through each parameter definition and applies checks for:
     * - Default values: Sets a default if the parameter is missing or empty and a default is defined.
     * - Required status: Ensures all required parameters are present.
     * - Allowed values: Checks if the parameter's value is within a predefined list.
     * - Type validation: Verifies the parameter's data type based on explicit types or naming conventions.
     *
     * @param array<string, mixed> &$h_params The parameters to validate, passed by reference to allow modification (e.g., setting defaults).
     * @param array<string, array{
     *   required?: bool,
     *   default?: mixed,
     *   no_empty?: bool,
     *   a_values?: array<mixed>,
     *   type?: string,
     *   cls?: string
     * }> $h_args Argument definitions with validation rules for each parameter.
     * @return bool|crit TRUE if validation passes, or a critical error object if validation fails.
     */
    static protected function _validate_param_definition(
        array &$h_params,
        array $h_args
    ) {

        // Iterate through each argument definition.
        foreach($h_args as $arg => $h_arg) {
            // If a default value is defined for an argument not present in `$h_params`,
            // or if `no_empty` is true and the parameter is empty, set the default value.
            if(array_key_exists('default', $h_arg)) {
                if(
                    !array_key_exists($arg, $h_params) or
                    (!empty($h_arg['no_empty']) and empty($h_params[$arg]))
                ) {
                    $h_params[$arg] = $h_arg['default'];
                }
            }

            // Check if the parameter is required but missing from `$h_params`.
            if(!empty($h_arg['required']) and !array_key_exists($arg, $h_params)) {
                return crit::create(message: "Required param: '$arg' is missing.");
                // The commented-out line below shows an alternative way to return a critical error.
                //return return new \arachi\system\errors\crit(array('message' => "Required param: '$arg' is missing."));
            }

            // If the argument is optional and not passed in, skip further validation for this argument.
            if(!array_key_exists($arg, $h_params)) {
                continue;
            }

            // Check if the parameter's value satisfies the 'a_values' (allowed values) requirement.
            if(!empty($h_arg['a_values']) and is_array($h_arg['a_values']) and array_key_exists($arg, $h_params) and !is_null($h_params[$arg]) and !in_array($h_params[$arg], $h_arg['a_values'])) {
                return crit::create(message: "Values of param: '$arg' need to be one of " . implode(', ', $h_arg['a_values']));
            }

            // Validate the parameter's type based on explicit type constraints or naming conventions.
            self::_validate_param_type($h_params[$arg], $arg, $h_arg);
        }

        return TRUE; // All parameter definitions passed validation.
    }


    /**
     * Validates a parameter's type based on explicit constraints or naming conventions.
     *
     * This method provides a flexible way to enforce type safety for parameters.
     * It first checks for an explicit 'type' definition in `$h_arg`. If not found,
     * it infers the type from naming conventions (e.g., `o_` for objects, `a_` for arrays).
     *
     * @param mixed $m_param The parameter value to validate.
     * @param string $arg The parameter name (used for prefix-based type checking).
     * @param array<string, mixed> $h_arg The argument definition with validation rules.
     * @return bool|crit TRUE if validation passes, or a critical error object if validation fails.
     */
    static protected function _validate_param_type(
        $m_param,
        string $arg,
        array $h_arg
    ) {

        // First, determine parameter type using an explicit 'type' constraint in `$h_arg`.
        if(!empty($h_arg['type'])) {
            if($h_arg['type'] == 'number') {
                // If type is 'number', check if the parameter is numeric or NULL.
                if(!is_numeric($m_param) and !is_null($m_param)) {
                    return crit::create(message: "Param: '$arg' must be a 'number'.");
                }
                return TRUE;
            }
            // If an unknown explicit type is specified, return a critical error.
            return crit::create(message: "Param: '$arg' has unknown type constraint '{$h_arg['type']}'.");
        }

        // If no explicit type, determine parameter type using naming conventions (prefixes).
        if(preg_match('/^o_/', $arg)) {
            // Prefix 'o_' indicates an object type.
            if(!is_object($m_param) and $m_param !== NULL) {
                // The parameter must be an object or NULL.
                return crit::create(message: "Param: type of '$arg' needs to be an object.");
            }
            // If a specific class (`cls`) is required, check if the object is an instance of that class.
            if(!empty($h_arg['cls']) and !($m_param instanceof $h_arg['cls'])) {
                return crit::create(message: "Param: '$arg' needs to be an object of class: {$h_arg['cls']}, instead '" . get_class($m_param) . "' was passed in.");
            }
        } elseif(preg_match('/^(a|h)_/', $arg)) {
            // Prefixes 'a_' or 'h_' indicate an array type.
            if(!is_array($m_param)) {
                // The parameter must be an array.
                return crit::create(message: "Param: '$arg' needs to be an array.");
            }
            // If 'no_empty' is specified, the array cannot be empty.
            if(!empty($h_arg['no_empty']) and empty($m_param)) {
                return crit::create(message: "Param: '$arg' cannot be empty.");
            }
        } elseif(
            preg_match('/^(ah|ha|aa|hh)_/', $arg) and
            (!is_array($m_param) or (!empty($m_param) and !is_array(current($m_param))))
            /*
            // The commented-out block below shows alternative or more verbose checks for array of arrays.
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
            // Prefixes like 'ah_', 'ha_', 'aa_', 'hh_' indicate an array of arrays.
            // This check ensures the parameter is an array and, if not empty, its first element is also an array.
            return crit::create(message: "Param: '$arg' needs to be an array of arrays.");
        } elseif(
            preg_match('/^(ao|ho)_/', $arg) and
            (
                !is_array($m_param) or
                (!empty($m_param) and !is_object(current($m_param)))
            )
            /*
            // The commented-out block below shows alternative or more verbose checks for array of objects.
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
            // Prefixes like 'ao_', 'ho_' indicate an array of objects.
            // This check ensures the parameter is an array and, if not empty, its first element is an object.
            return crit::create(message: "Param: '$arg' needs to be an array of objects.");
        }
        /*
        // This commented-out block shows how boolean type validation could be implemented
        // based on a 'b_' prefix, ensuring the parameter is a boolean or NULL.
        elseif(preg_match('/^b_/', $arg) and !is_bool($m_param) and $m_param !== NULL) {
        //Type must be a boolean.
            return new \arachi\system\errors\crit(['message' => "Param: '$arg' must be a boolean."]);
        }
         */

        return TRUE; // Type validation passed.
    }
}