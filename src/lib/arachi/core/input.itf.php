<?php
namespace arachi\core\input;

/**
 * Input management interface for Arachi framework
 *
 * Defines the contract for input handling functionality in the Arachi framework.
 * Classes implementing this interface must provide methods for getting, setting,
 * and merging input data from various providers.
 *
 * @package Arachi
 * @subpackage Core.Input
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;

interface contracts {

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
    ): mixed;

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
    ): bool|errors;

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
    ): bool|errors;
}
