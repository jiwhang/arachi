<?php
namespace arachi\core\input;

/**
 * Input Management Interface for Arachi Framework
 *
 * This file defines the `contracts` interface for input handling functionality
 * within the Arachi framework. It specifies the methods that any class implementing
 * input management capabilities must provide, ensuring a consistent API for
 * getting, setting, and merging input data from various providers.
 *
 * @package Arachi
 * @subpackage Core.Input
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;

/**
 * Input Management Contracts Interface
 *
 * This interface defines the contract for classes that manage application input.
 * Implementations must provide methods for retrieving input data from specified
 * providers, setting input values, and merging input arrays, ensuring a standardized
 * approach to handling incoming data.
 */
interface contracts {

    /**
     * Retrieves input data from a specified provider.
     *
     * This method is responsible for fetching input data. It can retrieve all inputs
     * from a provider, a specific named input, or a list of named inputs.
     *
     * @param string $provider The name of the input provider to get data from.
     * @param string|null $input The specific input name to retrieve. If NULL, all inputs are returned.
     * @param array<int, string> $a_inputs A list of input names to retrieve. Used when fetching multiple specific inputs.
     * @return mixed The requested input data, or an error object if the provider or input doesn't exist.
     */
    public function get_input(
        string $provider = 'input_provider',
        ?string $input = NULL,
        array $a_inputs = [],
    ): mixed;

    /**
     * Sets input data in the internal input storage.
     *
     * This method provides flexible ways to store input data: setting a single value,
     * setting a specific named input, or setting multiple inputs using an associative array.
     *
     * @param mixed|null $value The value to set for the input. If `input` is NULL and `h_inputs` is empty, this value replaces all inputs.
     * @param string|null $input The name of the input to set. If NULL, `h_inputs` must be provided.
     * @param array<string, mixed> $h_inputs An associative array of input names and values to set. Used when setting multiple inputs.
     * @return bool|errors TRUE on success, or an error object on failure.
     */
    public function set_input(
        mixed $value = NULL,
        ?string $input = NULL,
        array $h_inputs = [],
    ): bool|errors;

    /**
     * Merges the provided array value with an existing input array.
     *
     * This method allows for extending or overriding existing array-based input data.
     * If the target input does not exist, it will be initialized as an empty array.
     * This operation is only valid for array inputs; attempting to merge with a non-array
     * input will result in an error.
     *
     * @param string|null $input The name of the input to merge data into.
     * @param array<string|int, mixed> $value The array data to recursively merge with the existing input.
     * @return bool|errors TRUE on success, or an error object on failure.
     */
    public function merge_input(
        ?string $input = NULL,
        array $value = [],
    ): bool|errors;
}