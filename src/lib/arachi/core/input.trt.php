<?php
declare(strict_types=1);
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

        //Determine the provider for the input
        if($provider == 'self') {
            //Use the current object as the provider
            $o_provider = $this;
        } elseif(FALSE === ($o_provider = (new process())->get_process(type: $provider))) {
            //Attempt to get the provider from the process manager
            return errors\crit::create(message: "Cannot find provider '$provider.");
        }
        //Determine action based on the number of arguments provided
        $argc = func_num_args();

        //If only provider is specified, return all inputs
        if($argc == 1) {
            return $o_provider->get_property(property: 'h_arachi_input');
        }

        //If a single input is requested, return its value
        if($argc == 2 and $input) {
            return $o_provider->get_property(property: 'h_arachi_input', key: $input);
        }

        //If an array of inputs is requested, return their values
        if($argc == 3 and !empty($a_inputs)) {
            return $o_provider->get_property(property: 'h_arachi_input', a_keys: $a_inputs);
        }

        //Return a critical error if parameters are invalid
        return errors\crit::create(message: 'Failed to parse params.');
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

        //Determine action based on the number of arguments
        $argc = func_num_args();

        //If only a value is provided, replace all inputs with it
        if($argc == 1) {
            return $this->set_property(property:  'h_arachi_input', value: $value);
        }

        //If an input name and value are provided, set that specific input
        if($argc == 2 and $input) {
            return $this->set_property(
                property: 'h_arachi_input',
                value: $value,
                key: $input
            );
        }

        //If a hash of inputs is provided, set them
        if($argc == 3 and !$h_inputs) {
            return $this->set_property(property: 'h_arachi_input', h_values: $h_inputs);
        }

        //Return a critical error if parameters are invalid
        return errors\crit::create(message: 'Failed to parse params for ' . get_called_class() . '::' . __METHOD__ . '()');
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

        //Retrieve the specified input from the current object
        $h_input = $this->get_input(provider: 'self', input: $input);

        //Initialize input as an empty array if it doesn't exist
        if($h_input === NULL) {
            $h_input = [];
        }

        //Ensure the existing input is an array before merging
        if(!is_array($h_input)) {
            return errors\crit::create(message: 'Only array input values can be merged');
        }

        //Perform a recursive merge and set the updated input
        $this->set_property(
            property: 'h_arachi_input',
            value: array_replace_recursive($h_input, $value),
            key: $input,
        );

        return TRUE;
    }
}
