<?php

namespace arachi\core\meta;

use arachi\system\errors;

/**
 * Meta Data Management Interface for Arachi Framework
 *
 * This file defines the `contracts` interface for meta data handling functionality
 * within the Arachi framework. It specifies the methods that any class implementing
 * meta data management capabilities must provide, ensuring a consistent API for
 * getting, setting, and appending meta data with proper error handling.
 *
 * @package Arachi
 * @subpackage Core.Meta
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

/**
 * Meta Data Management Contracts Interface
 *
 * This interface defines the contract for classes that manage application meta data.
 * Implementations must provide methods for retrieving meta data, setting meta data
 * values, and appending to existing meta data, ensuring a standardized approach
 * to handling contextual information.
 */
interface contracts {

    /**
     * Retrieves meta data from the meta data storage.
     *
     * This method is responsible for providing access to the stored meta data.
     * It can retrieve all meta data, a specific named meta data item, or a list
     * of named meta data items.
     *
     * @param string|null $meta The specific meta data key to retrieve. If NULL, all meta data is returned.
     * @param array<int, string> $a_meta A list of meta data keys to retrieve. Used when fetching multiple specific items.
     * @param array<string, mixed> $h_meta An associative array of meta data keys and values (not directly used in this method's logic, but part of the signature).
     * @return mixed The requested meta data, or an error object if the meta data doesn't exist.
     */
    public function get_meta(
        ?string $meta = NULL,
        array $a_meta = [],
        array $h_meta = [],
    ): mixed;

    /**
     * Sets meta data in the meta data storage.
     *
     * This method provides flexible ways to store meta data: setting a specific named meta data
     * with a value, or setting multiple meta data items at once using an associative array.
     *
     * @param string|null $meta The name of the meta data to set. If NULL, `h_meta` must be provided.
     * @param mixed|null $value The value to set for the meta data. Used when setting a single named meta data item.
     * @param array<string, mixed> $h_meta An associative array of meta data names and values to set. Used when setting multiple meta data items.
     * @return bool|errors TRUE on success, or an error object on failure.
     */
    public function set_meta(
        ?string $meta = NULL,
        mixed $value = NULL,
        array $h_meta = [],
    ): bool|errors;

    /**
     * Appends a value to an existing meta data array.
     *
     * This method is useful for adding items to list-type meta data without
     * overwriting existing values. It ensures that meta data can be incrementally
     * built or extended.
     *
     * @param string|null $meta The meta data key to append to.
     * @param mixed|null $value The value to append to the meta data.
     * @return bool|errors TRUE on success, or an error object on failure.
     */
    public function append_meta(
        ?string $meta = NULL,
        mixed $value = NULL,
    ): bool|errors;
}