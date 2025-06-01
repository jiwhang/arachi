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
     * Get output value
     *
     * Retrieves output data from the specified output key.
     * Supports both single and multiple output retrieval.
     *
     * @param string|null $output Specific output key to retrieve
     * @param array $a_outputs Array of output keys to retrieve
     * @return mixed Retrieved output value(s)
     */
    public function get_output(
        ?string  $output = NULL,
        array $a_outputs = [],
    ): mixed;

    /**
     * @param string|null $output
     * @param mixed|null $value
     * @param array $h_output
     * @return bool|errors
     */
    public function set_output(
        ?string $output = NULL,
        mixed $value = NULL,
        array $h_output = [],
    ): bool|errors;

    /**
     * @param string|null $output
     * @param mixed|null $value
     * @param array $h_output
     * @return bool|errors
     */
    public function append_output(
        ?string $output = NULL,
        mixed $value = NULL,
        array $h_output = [],
    ): bool|errors;

    /**
     * Merge output values
     *
     * Merges additional output data into the existing output.
     * Returns TRUE on success or an error object if merging fails.
     *
     * @param string|null $output Output key to merge
     * @param mixed|null $value Value to merge
     * @return bool|errors TRUE on success or error object on failure
     */
    public function merge_output(
        ?string $output = NULL,
        mixed $value = NULL,
    ): bool|errors;
}