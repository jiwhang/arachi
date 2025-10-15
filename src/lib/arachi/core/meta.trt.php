<?php
declare(strict_types=1);

namespace arachi\core\meta;

use arachi\system\errors;
use arachi\system\errors\crit;

/**
 * Meta Data Management Trait Implementations
 *
 * This trait provides concrete implementations for managing meta data within
 * the Arachi framework. It offers methods for appending, retrieving, and setting
 * meta data, supporting various operations and ensuring flexible handling of
 * application-specific configurations and contextual information.
 *
 * @package Arachi
 * @subpackage Core.Meta
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
trait implementations {

    /**
     * @var array<string, mixed> Stores all meta data, organized by meta data key.
     *                           Each meta data item can be a scalar value or an array, providing flexibility
     *                           for various data structures in the application's configuration.
     */
    protected array $h_arachi_meta = [];

    /**
     * Appends a value to the meta data array.
     *
     * This method is a wrapper around `append_property` and is useful for
     * adding items to list-type meta data without overwriting existing values.
     * It ensures that meta data can be incrementally built or extended.
     *
     * @param string|null $meta The meta data key to append to.
     * @param mixed|null $value The value to append to the meta data.
     * @return bool|errors TRUE on success, or an error object on failure.
     */
    public function append_meta(
        ?string $meta = NULL,
        mixed $value = NULL,
    ): bool|errors {

        // Delegate the call to the underlying `append_property` method to add the value to the meta data array.
        return $this->append_property(property: 'h_arachi_meta', key: 'meta', value: $value);
    }

    /**
     * Retrieves meta data from the internal meta data storage.
     *
     * This versatile method can fetch all meta data, a specific named meta data item,
     * or a list of named meta data items. It leverages the underlying property management
     * system to access the stored meta data.
     *
     * @param string|null $meta The specific meta data key to retrieve. If NULL, all meta data is returned.
     * @param array<int, string> $a_meta A list of meta data keys to retrieve. Used when fetching multiple specific items.
     * @param array<string, mixed> $h_meta An associative array of meta data keys and values (not directly used in this method's logic, but part of the signature).
     * @return mixed The requested meta data, or an error object if the meta data doesn't exist or parameters are invalid.
     */
    public function get_meta(
        ?string $meta = NULL,
        array $a_meta = [],
        array $h_meta = [],
    ): mixed {

        // Determine action based on the number of arguments provided to `get_meta`.
        $argc = func_num_args();

        // Case 1: If no arguments are provided, return all meta data.
        if($argc == 0) {
          return $this->get_property(property: 'h_arachi_meta');
        }

        // Case 2: If one argument (a meta key) is provided, return the specified meta data item.
        if($argc == 1 and $meta) {
            return $this->get_property(property:  'h_arachi_meta', key: $meta);
        }

        // Case 3: If two arguments (a meta key and an array of meta keys) are provided,
        // return the specified set of meta data. (Note: The `$meta` parameter is effectively ignored here if `$a_meta` is used).
        if($argc == 2 and !empty($a_meta)) {
            return $this->get_property(property: 'h_arachi_meta', a_keys:  $a_meta);
        }

        // If parameters are invalid or do not match expected patterns, return a critical error.
        return crit::create(message: 'Failed to parse $h_params.');
    }

    /**
     * Sets meta data in the internal meta data storage.
     *
     * This method provides flexible ways to store meta data: setting a specific named meta data
     * with a value, or setting multiple meta data items at once using an associative array.
     *
     * @param string|null $meta The name of the meta data to set. If NULL, `h_meta` must be provided.
     * @param mixed|null $value The value to set for the meta data. Used when setting a single named meta data item.
     * @param array<string, mixed> $h_meta An associative array of meta data names and values to set. Used when setting multiple meta data items.
     * @return bool|errors TRUE on success, or an error object on failure due to invalid parameters.
     */
    public function set_meta(
        ?string $meta = NULL,
        mixed $value = NULL,
        array $h_meta = [],
    ): bool|errors {

        // Determine action based on the number of arguments provided to `set_meta`.
        $argc = func_num_args();
        // Case 1: If a meta name and a value are provided, set that specific meta data item.
        if($argc == 2 and $meta) {
            return $this->set_property(property: 'h_arachi_meta', value: $value, key: $meta);
        }

        // Case 2: If an associative array of meta data is provided (as $h_meta), set multiple items.
        // Note: The condition `$argc == 3 and $h_meta` implies that $h_meta is the third argument.
        if($argc == 3 and $h_meta) {
            return $this->set_property(property: 'h_arachi_meta', h_values: $h_meta);
        }

        // If parameters are invalid or do not match expected patterns, return a critical error.
        return crit::create(message: 'Failed to parse params for ' . get_called_class() . '::' . __METHOD__ . '()');
    }
}