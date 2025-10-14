<?php
declare(strict_types=1);

namespace arachi\core\meta;

use arachi\system\errors;
use arachi\system\errors\crit;

/**
 * Meta data management trait for Arachi framework
 *
 * Provides meta data management functionality for the Arachi framework.
 * Includes methods for appending, getting, and setting meta data.
 * Supports both single and multiple meta data operations.
 *
 * @package Arachi
 * @subpackage Core.Meta
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
trait implementations {

    /**
     * Meta data storage array
     * 
     * Stores all meta data organized by meta data key.
     * Each meta data item can be a scalar value or an array.
     *
     * @var array<string, mixed> $h_arachi_meta
     */
    protected array $h_arachi_meta = [];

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
    ): bool|errors {

        //Use the append_property method to add the value to the meta data array
        return $this->append_property(property: 'h_arachi_meta', key: 'meta', value: $value);
    }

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
    ): mixed {

        //Determine action based on the number of arguments
        $argc = func_num_args();

        //If no arguments, return all meta data
        if($argc == 0) {
          return $this->get_property(property: 'h_arachi_meta');
        }

        //If one argument, return the specified meta data item
        if($argc == 1 and $meta) {
            return $this->get_property(property:  'h_arachi_meta', key: $meta);
        }

        //If two arguments (and a_meta is not empty), return the specified set of meta data
        if($argc == 2 and !empty($a_meta)) {
            return $this->get_property(property: 'h_arachi_meta', a_keys:  $a_meta);
        }

        //Return a critical error if parameters are invalid
        return new crit(message: 'Failed to parse $h_params.');
    }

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
    ): bool|errors {

        //Determine action based on the number of arguments
        $argc = func_num_args();
        //If meta name and value are provided, set a single meta data item
        if($argc == 2 and $meta) {
            return $this->set_property(property: 'h_arachi_meta', value: $value, key: $meta);
        }

        //If a hash of meta data is provided, set multiple items
        if($argc == 3 and $h_meta) {
            return $this->set_property(property: 'h_arachi_meta', h_values: $h_meta);
        }

        //Return a critical error if parameters are invalid
        return new crit(message: 'Failed to parse params for ' . get_called_class() . '::' . __METHOD__ . '()');
    }
}
