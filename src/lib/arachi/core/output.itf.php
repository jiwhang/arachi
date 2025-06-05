<?php
namespace arachi\core\output;

/**
 * Output interface for Arachi framework
 *
 * Defines the contract for output handling in the Arachi framework.
 * Implementing classes must provide methods for managing output data.
 *
 * @package Arachi
 * @subpackage Core.Output
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
use arachi\system\errors;

interface contracts {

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
    ): mixed;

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
    ): bool|errors;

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
    ): bool|errors;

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
    ): bool|errors;
}
