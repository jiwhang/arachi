<?php
namespace arachi\core\output;

/**
 * Output Interface for Arachi Framework
 *
 * This file defines the `contracts` interface for output handling functionality
 * within the Arachi framework. It specifies the methods that any class implementing
 * output management capabilities must provide, ensuring a consistent API for
 * getting, setting, appending, and merging output data.
 *
 * @package Arachi
 * @subpackage Core.Output
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;

/**
 * Output Management Contracts Interface
 *
 * This interface defines the contract for classes that manage application output.
 * Implementations must provide methods for retrieving output data, setting output
 * values, appending to existing output, and merging output arrays, ensuring a
 * standardized approach to handling outgoing data.
 */
interface contracts {

    /**
     * Retrieves output data from the output storage.
     *
     * This method is responsible for providing access to the stored output data.
     * It can retrieve all outputs, a specific named output, or a list of named outputs.
     *
     * @param string|null $output The specific output name to retrieve. If NULL, all outputs are returned.
     * @param array<int, string> $a_outputs A list of output names to retrieve. Used when fetching multiple specific outputs.
     * @return mixed The requested output data, or an error object if the output doesn't exist.
     */
    public function get_output(
        ?string  $output = NULL,
        array $a_outputs = [],
    ): mixed;

    /**
     * Sets output data in the output storage.
     *
     * This method provides flexible ways to store output data: setting a specific named output
     * with a value, or setting multiple outputs at once using an associative array.
     *
     * @param string|null $output The name of the output to set. If NULL, `h_output` must be provided.
     * @param mixed|null $value The value to set for the output. Used when setting a single named output.
     * @param array<string, mixed> $h_output An associative array of output names and values to set. Used when setting multiple outputs.
     * @return bool|errors TRUE on success, or an error object on failure.
     */
    public function set_output(
        ?string $output = NULL,
        mixed $value = NULL,
        array $h_output = [],
    ): bool|errors;

    /**
     * Appends a value to an existing output array.
     *
     * This method is used to add a new element to an output that is an array.
     * If the output is not an array, this operation will typically result in an error.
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
    ): bool|errors;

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
     * @return bool|errors TRUE on success, or an error object on failure.
     */
    public function merge_output(
        ?string $output = NULL,
        mixed $value = NULL,
    ): bool|errors;
}