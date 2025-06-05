<?php

namespace arachi\core\meta;

use arachi\system\errors;

/**
 * Meta data management interface for Arachi framework
 *
 * Defines the contract for meta data handling functionality in the Arachi framework.
 * Classes implementing this interface must provide methods for getting, setting,
 * and appending meta data with proper error handling.
 *
 * @package Arachi
 * @subpackage Core.Meta
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
interface contracts {

    /**
     * Get meta data
     * 
     * Retrieves meta data from the meta data storage. If no specific meta data is requested,
     * returns all meta data. If a specific meta data key is requested, returns only that meta data.
     * If multiple meta data keys are requested, returns those meta data items.
     *
     * @param string|null $meta The specific meta data key to retrieve
     * @param array<int, string> $a_meta List of meta data keys to retrieve
     * @param array<string, mixed> $h_meta Associative array of meta data keys and values (not used in this implementation)
     * @return mixed The requested meta data or an error if the meta data doesn't exist
     */
    public function get_meta(
        ?string $meta = NULL,
        array $a_meta = [],
        array $h_meta = [],
    ): mixed;

    /**
     * Set meta data
     * 
     * Sets meta data in the meta data storage. Can set a specific named meta data with a value,
     * or set multiple meta data items at once using an associative array.
     *
     * @param string|null $meta The name of the meta data to set
     * @param mixed|null $value The value to set for the meta data
     * @param array<string, mixed> $h_meta Associative array of meta data names and values to set
     * @return bool|errors TRUE on success, error object on failure
     */
    public function set_meta(
        ?string $meta = NULL,
        mixed $value = NULL,
        array $h_meta = [],
    ): bool|errors;

    /**
     * Append to meta data
     * 
     * Appends a value to the meta data array. This method is useful for
     * adding items to list-type meta data without overwriting existing values.
     * 
     * @param string|null $meta The meta data key to append to
     * @param mixed|null $value The value to append to the meta data
     * @return bool|errors TRUE on success, error object on failure
     */
    public function append_meta(
        ?string $meta = NULL,
        mixed $value = NULL,
    ): bool|errors;
}
