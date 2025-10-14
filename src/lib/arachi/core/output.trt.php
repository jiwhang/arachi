<?php
declare(strict_types=1);
namespace arachi\core\output;

/**
 * Output management trait for Arachi framework
 *
 * Provides output handling functionality for the Arachi framework.
 * Includes methods for getting, setting, appending, and merging outputs.
 * Supports both single and multiple output operations.
 *
 * @package Arachi
 * @subpackage Core.Output
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;
use arachi\system\errors\crit;

trait implementations {

    use \arachi\core\properties\implementations;

    /**
     * Output storage array
     * 
     * Stores all output data organized by output name.
     * Each output can be a scalar value or an array.
     *
     * @var array<string, mixed> $h_arachi_output
     */
    protected array $h_arachi_output = [];

    /**
     * Get output data
     * 
     * Retrieves output data from the output storage. If no specific output is requested,
     * returns all outputs. If a specific output is requested, returns only that output.
     * If multiple outputs are requested, returns those outputs.
     *
     * @param string|null $output The specific output name to retrieve
     * @param array<int, string> $a_outputs List of output names to retrieve
     * @return mixed The requested output data or an error if the output doesn't exist
     */
    public function get_output(
        ?string  $output = NULL,
        array $a_outputs = [],
    ): mixed {

        //Determine action based on the number of arguments
        $argc = func_num_args();

        //If no arguments, return all output data
        if($argc == 0) {
            return $this->get_property(property: 'h_arachi_output');
        }

        //If one argument, return the specified output item
        if($argc == 1 and $output) {
            return $this->get_property(property: 'h_arachi_output', key: $output);
        }

        //If two arguments (and a_outputs is not empty), return the specified set of outputs
        if($argc == 2 and $a_outputs) {
            return $this->get_property(property: 'h_arachi_output', a_keys: $a_outputs);
        }

        //Return a critical error if parameters are invalid
        return new crit(message: 'Failed to parse params for ' . get_called_class() . '::' . __METHOD__ . '()');
    }

    /**
     * Set output data
     * 
     * Sets output data in the output storage. Can set a specific named output with a value,
     * or set multiple outputs at once using an associative array.
     *
     * @param string|null $output The name of the output to set
     * @param mixed|null $value The value to set for the output
     * @param array<string, mixed> $h_output Associative array of output names and values to set
     * @return bool|errors TRUE on success, error object on failure
     */
    public function set_output(
        ?string $output = NULL,
        mixed $value = NULL,
        array $h_output = [],
    ): bool|errors {

        //Determine action based on the number of arguments
        $argc = func_num_args();

        //If output name and value are provided, set a single output item
        if($argc == 2 and $output) {
            return $this->set_property(property: 'h_arachi_output', value: $value, key: $output);
        }

        //If a hash of outputs is provided, set multiple items
        if($argc == 3 and $h_output) {
            return $this->set_property(property: 'h_arachi_output', h_values: $h_output);
        }

        //Return a critical error if parameters are invalid
        return new crit(message: 'Failed to parse params for ' . get_called_class() . '::' . __METHOD__ . '()');
    }

    /**
     * Append to output data
     * 
     * Appends a value to an existing output array. If the output is an array,
     * the value will be added to the end of the array. This is useful for
     * building lists or collections of output data.
     *
     * @param string|null $output The name of the output to append to
     * @param mixed|null $value The value to append to the output
     * @param array<string, mixed> $h_output Associative array of output names and values to append
     * @return bool|errors TRUE on success, error object on failure
     */
    public function append_output(
        ?string $output = NULL,
        mixed $value = NULL,
        array $h_output = [],
    ): bool|errors {

        //Determine action based on the number of arguments
        $argc = func_num_args();

        //If output name and value are provided, append the value
        if($argc == 2 and $output) {
            return $this->append_property(property: 'h_arachi_output', key: $output, value: $value);
        }
        /*
        if($argc == 1 and !empty($h_params['h_arachi_output'])) {
            return $this->set_property(array('property' => 'h_arachi_output', 'h_values' => $h_params['h_arachi_output']));
        }
        */

        //Return a critical error if parameters are invalid
        return new crit(message: 'Failed to parse params for ' . get_called_class() . '::' . __METHOD__ . '()');
    }

    /**
     * Merge output data
     * 
     * Merges the provided array value with an existing output array.
     * If the output doesn't exist yet, it will be created.
     * Only works with array outputs - will return an error if trying to merge with a non-array value.
     * Uses array_replace_recursive for deep merging of nested arrays.
     *
     * @param string|null $output The name of the output to merge data into
     * @param array<string|int, mixed> $value The array data to merge with the existing output
     * @return bool|errors TRUE on success, error object on failure
     */
    public function merge_output(
        ?string $output = NULL,
        mixed $value = NULL,
    ): bool|errors {

        //Ensure the value to be merged is an array
        if(!is_array($value)) {
            return new crit(message: 'Only array output values can be merged');
        }

        //Retrieve the current value of the output
        $h_output = $this->get_output(output: $output);

        //Initialize output as an empty array if it doesn't exist
        if($h_output === NULL) {
            $h_output = [];
        }
        //Ensure the existing output value is an array
        if(!is_array($h_output)) {
            return new crit(message: 'Only array output values can be merged');
        }

        //Perform a recursive merge and set the updated output value
        return $this->set_property(
            property: 'h_arachi_output',
            value: array_replace_recursive($h_output, $value),
            key: $output,
        );
    }
}
