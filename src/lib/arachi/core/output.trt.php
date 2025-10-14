<?php
declare(strict_types=1);
namespace arachi\core\output;

/**
 * Output Management Trait Implementations
 *
 * This trait provides concrete implementations for managing output data within
 * the Arachi framework. It offers methods for retrieving, setting, appending,
 * and merging output values, supporting various output operations and ensuring
 * flexible handling of application responses.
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
     * @var array<string, mixed> Stores all output data, organized by output name.
     *                           Each output can be a scalar value or an array, providing flexibility
     *                           for various data structures in the application's response.
     */
    protected array $h_arachi_output = [];

    /**
     * Retrieves output data from the internal output storage.
     *
     * This versatile method can fetch all outputs, a specific named output, or a list
     * of named outputs. It leverages the underlying property management system to access
     * the stored output data.
     *
     * @param string|null $output The specific output name to retrieve. If NULL, all outputs are returned.
     * @param array<int, string> $a_outputs A list of output names to retrieve. Used when fetching multiple specific outputs.
     * @return mixed The requested output data, or an error object if the output doesn't exist or parameters are invalid.
     */
    public function get_output(
        ?string  $output = NULL,
        array $a_outputs = [],
    ): mixed {

        // Determine action based on the number of arguments provided to `get_output`.
        $argc = func_num_args();

        // Case 1: If no arguments are provided, return all output data.
        if($argc == 0) {
            return $this->get_property(property: 'h_arachi_output');
        }

        // Case 2: If one argument (an output name) is provided, return the specified output item.
        if($argc == 1 and $output) {
            return $this->get_property(property: 'h_arachi_output', key: $output);
        }

        // Case 3: If two arguments (an output name and an array of output names) are provided,
        // return the specified set of outputs. (Note: The `$output` parameter is effectively ignored here if `$a_outputs` is used).
        if($argc == 2 and $a_outputs) {
            return $this->get_property(property: 'h_arachi_output', a_keys: $a_outputs);
        }

        // If parameters are invalid or do not match expected patterns, return a critical error.
        return new crit(message: 'Failed to parse params for ' . get_called_class() . '::' . __METHOD__ . '()');
    }

    /**
     * Sets output data in the internal output storage.
     *
     * This method provides flexible ways to store output data: setting a specific named output
     * with a value, or setting multiple outputs at once using an associative array.
     *
     * @param string|null $output The name of the output to set. If NULL, `h_output` must be provided.
     * @param mixed|null $value The value to set for the output. Used when setting a single named output.
     * @param array<string, mixed> $h_output An associative array of output names and values to set. Used when setting multiple outputs.
     * @return bool|errors TRUE on success, or an error object on failure due to invalid parameters.
     */
    public function set_output(
        ?string $output = NULL,
        mixed $value = NULL,
        array $h_output = [],
    ): bool|errors {

        // Determine action based on the number of arguments provided to `set_output`.
        $argc = func_num_args();

        // Case 1: If an output name and a value are provided, set that specific output item.
        if($argc == 2 and $output) {
            return $this->set_property(property: 'h_arachi_output', value: $value, key: $output);
        }

        // Case 2: If an associative array of outputs is provided (as $h_output), set multiple items.
        // Note: The condition `$argc == 3 and $h_output` implies that $h_output is the third argument.
        if($argc == 3 and $h_output) {
            return $this->set_property(property: 'h_arachi_output', h_values: $h_output);
        }

        // If parameters are invalid or do not match expected patterns, return a critical error.
        return new crit(message: 'Failed to parse params for ' . get_called_class() . '::' . __METHOD__ . '()');
    }

    /**
     * Appends a value to an existing output array.
     *
     * This method is used to add a new element to an output that is an array.
     * If the output is not an array, this operation will typically result in an error
     * from the underlying `append_property` method.
     *
     * @param string|null $output The name of the output to append to.
     * @param mixed|null $value The value to append to the output array.
     * @param array<string, mixed> $h_output An associative array of output names and values to append (unused in this specific call).
     * @return bool|errors TRUE on success, or an error object on failure.
     */
    public function append_output(
        ?string $output = NULL,
        mixed $value = NULL,
        array $h_output = [],
    ): bool|errors {

        // Determine action based on the number of arguments provided.
        $argc = func_num_args();

        // If an output name and a value are provided, append the value to the specified output.
        if($argc == 2 and $output) {
            return $this->append_property(property: 'h_arachi_output', key: $output, value: $value);
        }
        /*
        // This commented-out block shows an alternative way to handle multiple appends
        // if an associative array of outputs was provided, but it's currently unused.
        if($argc == 1 and !empty($h_params['h_arachi_output'])) {
            return $this->set_property(array('property' => 'h_arachi_output', 'h_values' => $h_params['h_arachi_output']));
        }
        */

        // If parameters are invalid or do not match expected patterns, return a critical error.
        return new crit(message: 'Failed to parse params for ' . get_called_class() . '::' . __METHOD__ . '()');
    }

    /**
     * Merges the provided array value with an existing output array.
     *
     * This method performs a recursive merge, allowing for deep merging of nested arrays.
     * If the target output does not exist, it will be initialized as an empty array.
     * This operation is only valid for array outputs; attempting to merge with a non-array
     * output will result in an error.
     *
     * @param string|null $output The name of the output to merge data into.
     * @param mixed $value The array data to recursively merge with the existing output.
     * @return bool|errors TRUE on success, or an error object on failure (e.g., merging with a non-array output).
     */
    public function merge_output(
        ?string $output = NULL,
        mixed $value = NULL,
    ): bool|errors {

        // Ensure the value to be merged is an array, as recursive merging only applies to arrays.
        if(!is_array($value)) {
            return new crit(message: 'Only array output values can be merged');
        }

        // Retrieve the current value of the specified output.
        $h_output = $this->get_output(output: $output);

        // If the output does not exist, initialize it as an empty array to prepare for merging.
        if($h_output === NULL) {
            $h_output = [];
        }
        // Ensure the existing output value is an array before attempting a recursive merge.
        if(!is_array($h_output)) {
            return new crit(message: 'Only array output values can be merged');
        }

        // Perform a recursive merge of the new value with the existing output and set the updated output value.
        return $this->set_property(
            property: 'h_arachi_output',
            value: array_replace_recursive($h_output, $value),
            key: $output,
        );
    }
}