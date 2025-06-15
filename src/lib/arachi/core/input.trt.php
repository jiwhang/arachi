<?php
namespace arachi\core\input;

/**
 * Input management trait for Arachi framework
 *
 * Provides input handling functionality for the Arachi framework.
 * Includes methods for getting and merging inputs from different providers.
 * Supports both single and multiple input operations.
 *
 * @package Arachi
 * @subpackage Core.Input
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;
use arachi\system\errors\crit;
use arachi\system\processes\process;

trait implementations {

    /**
     * Input storage array
     * 
     * Stores all input data organized by input name.
     * Each input can be a scalar value or an array.
     *
     * @var array<string, mixed> $h_arachi_input
     */
    protected array $h_arachi_input = [];

    /**
     * Get input data from a provider
     * 
     * Retrieves input data from the specified provider. If no specific input is requested,
     * returns all inputs from the provider. If a specific input is requested, returns only
     * that input. If multiple inputs are requested, returns those inputs.
     *
     * @param string $provider The name of the input provider to get data from
     * @param string|null $input The specific input name to retrieve
     * @param array<int, string> $a_inputs List of input names to retrieve
     * @return mixed The requested input data or an error if the provider or input doesn't exist
     */
    public function get_input(
        string $provider = 'input_provider',
        ?string $input = NULL,
        array $a_inputs = [],
    ): mixed {

        if($provider == 'self') {
        //Set $this as the provider.
            $o_provider = $this;
        } elseif(FALSE === ($o_provider = (new process())->get_process(type: $provider))) {
        //Can we find the specfied input provider?
            return new crit(message: "Cannot find provider '$provider.");
        }
        $argc = func_num_args();

        if($argc == 1) {
            return $o_provider->get_property(property: 'h_arachi_input');
        }

        if($argc == 2 and $input) {
            return $o_provider->get_property(property: 'h_arachi_input', key: $input);
        }

        if($argc == 3 and !empty($a_inputs)) {
            return $o_provider->get_property(property: 'h_arachi_input', a_keys: $a_inputs);
        }

        return new crit(message: 'Failed to parse params.');
    }

    /**
     * Set input data
     * 
     * Sets input data in the input storage. Can set a single input value,
     * set a specific named input, or set multiple inputs at once using an associative array.
     *
     * @param mixed|null $value The value to set for the input
     * @param string|null $input The name of the input to set
     * @param array<string, mixed> $h_inputs Associative array of input names and values to set
     * @return bool|errors TRUE on success, error object on failure
     */
    public function set_input(
        mixed $value = NULL,
        ?string $input = NULL,
        array $h_inputs = [],
    ): bool|errors {

        $argc = func_num_args();

        if($argc == 1) {
            return $this->set_property(property:  'h_arachi_input', value: $value);
        }

        if($argc == 2 and $input) {
            return $this->set_property(
                property: 'h_arachi_input',
                value: $value,
                key: $input
            );
        }

        if($argc == 3 and !$h_inputs) {
            return $this->set_property(property: 'h_arachi_input', h_values: $h_inputs);
        }

        return new crit(message: 'Failed to parse params for ' . get_called_class() . '::' . __METHOD__ . '()');
    }

    /**
     * Merge input data
     * 
     * Merges the provided array value with an existing input array.
     * If the input doesn't exist yet, it will be created.
     * Only works with array inputs - will return an error if trying to merge with a non-array value.
     *
     * @param string|null $input The name of the input to merge data into
     * @param array<string|int, mixed> $value The array data to merge with the existing input
     * @return bool|errors TRUE on success, error object on failure
     */
    public function merge_input(
        ?string $input = NULL,
        array $value = [],
    ): bool|errors {

        //Get specified input
        $h_input = $this->get_input(provider: 'self', input: $input);

        //If the input is NULL, initialize it as an array.
        if($h_input === NULL) {
            $h_input = [];
        }

        //Only arrays can be merged.
        if(!is_array($h_input)) {
            return new crit(message: 'Only array input values can be merged');
        }

        //Merge the property
        $this->set_property(
            property: 'h_arachi_input',
            value: array_replace_recursive($h_input, $value),
            key: $input,
        );

        return TRUE;
    }
}
