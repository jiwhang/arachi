<?php
declare(strict_types=1);
namespace arachi\core\input;

/**
 * Input Management Trait Implementations
 *
 * This trait provides concrete implementations for managing input data within
 * the Arachi framework. It offers methods for retrieving, setting, and merging
 * input values, supporting various input providers and ensuring flexible
 * handling of application input.
 *
 * @package Arachi
 * @subpackage Core.Input
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use system;
use system\errors;
use system\processes\process;

trait implementations {

    /**
     * @var array<string, mixed> Stores all input data, organized by input name.
     *                           Each input can be a scalar value or an array, providing flexibility
     *                           for various data structures.
     */
    protected array $h_arachi_input = [];

    /**
     * Retrieves input data from a specified provider.
     *
     * This versatile method can fetch all inputs from a provider, a specific named input,
     * or a list of named inputs. It supports retrieving inputs from the current object
     * itself or from other registered process providers.
     *
     * @param string $provider The name of the input provider to get data from. Defaults to 'input_provider'.
     * @param string|null $input The specific input name to retrieve. If NULL, all inputs are returned.
     * @param array<int, string> $a_inputs A list of input names to retrieve. Used when fetching multiple specific inputs.
     * @return mixed The requested input data, or an error object if the provider or input doesn't exist.
     */
    public function get_input(
        string $provider = 'input_provider',
        ?string $input = NULL,
        array $a_inputs = [],
    ): mixed {

        $o_provider = NULL;
        // Determine the actual provider object from which to retrieve input.
        if($provider == 'self') {
            // If 'self' is specified, the current object is the provider.
            $o_provider = $this;
        } elseif(FALSE === ($o_provider = system::get_registered(type: 'process', name: $provider))) {
            // Otherwise, attempt to get the provider from the process manager.
            return errors\crit::create(message: "Cannot find provider '$provider.");
        }
        // Determine action based on the number of arguments provided to `get_input`.
        $argc = func_num_args();

        // Case 1: If only the provider is specified, return all inputs from that provider.
        if($argc == 1) {
            return $o_provider->get_property(property: 'h_arachi_input');
        }

        // Case 2: If a provider and a single input name are specified, return that specific input.
        if($argc == 2 and $input) {
            return $o_provider->get_property(property: 'h_arachi_input', key: $input);
        }

        // Case 3: If a provider and an array of input names are specified, return their values.
        if($argc == 3 and !empty($a_inputs)) {
            return $o_provider->get_property(property: 'h_arachi_input', a_keys: $a_inputs);
        }

        // If parameters are invalid or do not match expected patterns, return a critical error.
        return errors\crit::create(message: 'Failed to parse params.');
    }

    /**
     * Sets input data in the internal input storage.
     *
     * This method provides flexible ways to store input data: setting a single value,
     * setting a specific named input, or setting multiple inputs using an associative array.
     *
     * @param mixed|null $value The value to set for the input. If `input` is NULL and `h_inputs` is empty, this value replaces all inputs.
     * @param string|null $input The name of the input to set. If NULL, `value` is used to replace all inputs.
     * @param array<string, mixed> $h_inputs An associative array of input names and values to set. Used when setting multiple inputs.
     * @return bool|errors TRUE on success, or an error object on failure due to invalid parameters.
     */
    public function set_input(
        mixed $value = NULL,
        ?string $input = NULL,
        array $h_inputs = [],
    ): bool|errors {

        // Determine action based on the number of arguments provided to `set_input`.
        $argc = func_num_args();

        // Case 1: If only a value is provided, replace all existing inputs with this new value.
        if($argc == 1) {
            return $this->set_property(property:  'h_arachi_input', value: $value);
        }

        // Case 2: If an input name and a value are provided, set that specific input.
        if($argc == 2 and $input) {
            return $this->set_property(
                property: 'h_arachi_input',
                value: $value,
                key: $input
            );
        }

        // Case 3: If an associative array of inputs is provided (as $h_inputs), set them.
        // Note: The condition `$argc == 3 and !$h_inputs` seems to be a logical error, it should likely be `$argc == 3 and !empty($h_inputs)`
        if($argc == 3 and !empty($h_inputs)) {
            return $this->set_property(property: 'h_arachi_input', h_values: $h_inputs);
        }

        // If parameters are invalid or do not match expected patterns, return a critical error.
        return errors\crit::create(message: 'Failed to parse params for ' . get_called_class() . '::' . __METHOD__ . '()');
    }

    /**
     * Merges the provided array value with an existing input array.
     *
     * This method allows for extending or overriding existing array-based input data.
     * If the target input does not exist, it will be initialized as an empty array.
     * This operation is only valid for array inputs; attempting to merge with a non-array
     * input will result in an error.
     *
     * @param string|null $input The name of the input to merge data into. If NULL, merges with the root input array.
     * @param array<string|int, mixed> $value The array data to recursively merge with the existing input.
     * @return bool|errors TRUE on success, or an error object on failure (e.g., merging with a non-array input).
     */
    public function merge_input(
        ?string $input = NULL,
        array $value = [],
    ): bool|errors {

        // Retrieve the specified input from the current object. Use 'self' as the provider.
        $h_input = $this->get_input(provider: 'self', input: $input);

        // If the input does not exist, initialize it as an empty array to allow merging.
        if($h_input === NULL) {
            $h_input = [];
        }

        // Ensure the existing input is an array before attempting a recursive merge.
        if(!is_array($h_input)) {
            return errors\crit::create(message: 'Only array input values can be merged');
        }

        // Perform a recursive merge of the new value with the existing input and set the updated input.
        $this->set_property(
            property: 'h_arachi_input',
            value: array_replace_recursive($h_input, $value),
            key: $input,
        );

        return TRUE;
    }
}