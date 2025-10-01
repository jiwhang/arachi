<?php
namespace arachi\core\properties;

/**
 * Property management interface for Arachi framework
 *
 * Defines the contract for property handling functionality in the Arachi framework.
 * Classes implementing this interface must provide methods for checking, getting,
 * setting, creating, and replacing properties with type safety and validation.
 *
 * The interface supports both instance and static properties, with operations
 * for direct setting, appending, and updating of property values. For array
 * properties, it provides methods to work with specific keys or sets of keys.
 *
 * @package Arachi
 * @subpackage Core.Properties
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;

interface contracts {

    /**
     * Check if static properties exist
     * 
     * Checks if one or more static properties exist in the class.
     * Returns TRUE if all specified properties exist, or an array of properties that don't exist.
     * 
     * @param string|null $property A single static property name to check for existence
     * @param array<int, string> $a_properties List of static property names to check for existence
     * @return array|bool TRUE if all properties exist, or array of non-existent properties
     */
    public function static_property_exists(
        ?string $property = NULL,
        array   $a_properties = [],
    ): array|bool;

    /**
     * Check if properties exist
     * 
     * Checks if one or more properties exist in the object.
     * Returns TRUE if all specified properties exist, or an array of properties that don't exist.
     * 
     * @param string $property A single property name to check for existence
     * @param array<int, string> $a_properties List of property names to check for existence
     * @return bool|array TRUE if all properties exist, or array of non-existent properties
     */
    public function property_exists(
        ?string $property = NULL,
        array  $a_properties = [],
    ): bool|array;

    /**
     * Create new properties
     * 
     * Creates new properties in the object with the specified values.
     * This method will fail if any of the properties already exist.
     * 
     * @param string|null $property The name of the property to create
     * @param mixed|null $value The value to set for the new property
     * @param array<string, mixed> $h_properties Associative array of property names and values to create
     * @return bool|errors TRUE on success, error object on failure
     */
    public function create_property(
        ?string $property = NULL,
        mixed   $value = NULL,
        array   $h_properties = [],
    ): bool|errors;

    /**
     * Replace property values
     * 
     * Replaces the values of existing properties. Unlike set_property, this method
     * directly assigns values without checking property existence or performing operations.
     * 
     * @param string|null $property The name of the property to replace
     * @param mixed|null $value The new value for the property
     * @param array<string, mixed> $h_properties Associative array of property names and values to replace
     * @return bool|errors TRUE on success, error object on failure
     */
    public function replace_property(
        ?string $property = NULL,
        mixed   $value = NULL,
        array   $h_properties = [],
    ): bool|errors;

    /**
     * Get static property values
     * 
     * Retrieves static property values from the class. This method works similarly to get_property
     * but operates on static properties instead of instance properties.
     * 
     * The method has several modes of operation depending on which parameters are provided:
     * - No parameters: Returns all static properties
     * - Property and key: Returns a specific key from a static property
     * - Property and a_keys: Returns multiple keys from a static property
     * - Property only: Returns the entire static property
     * - h_properties: Returns multiple static properties with specified keys
     *
     * @param string|null $property The name of the static property to retrieve
     * @param string|null $key A specific key to retrieve from the property (for array properties)
     * @param array<int, string> $a_keys List of keys to retrieve from the property
     * @param array<string, mixed> $h_properties Associative array mapping property names to keys or TRUE
     * @param bool $b_static Should always be TRUE for static properties
     * @param string|null $on_fail Value to return if the property doesn't exist
     * @return mixed The requested static property value(s) or error object on failure
     */
    public function get_static_property(
        ?string $property = NULL,
        ?string $key = NULL,
        array   $a_keys = [],
        array   $h_properties = [],
        bool    $b_static = TRUE,
        ?string $on_fail = NULL,
    ): mixed;

    /**
     * Get property values
     * 
     * Retrieves property values from the object. This versatile method can retrieve a single property,
     * a specific key within a property, multiple keys from a property, or multiple properties.
     * 
     * The method has several modes of operation depending on which parameters are provided:
     * - No parameters: Returns all properties
     * - Property and key: Returns a specific key from a property
     * - Property and a_keys: Returns multiple keys from a property
     * - Property only: Returns the entire property
     * - h_properties: Returns multiple properties with specified keys
     *
     * @param string|null $property The name of the property to retrieve
     * @param string|null $key A specific key to retrieve from the property (for array properties)
     * @param array<int, string> $a_keys List of keys to retrieve from the property
     * @param array<string, mixed> $h_properties Associative array mapping property names to keys or TRUE
     * @param bool $b_static Whether to get static properties instead of instance properties
     * @param string|null $on_fail Value to return if the property doesn't exist
     * @return mixed The requested property value(s) or error object on failure
     */
    public function get_property(
        ?string $property = NULL,
        ?string $key = NULL,
        array   $a_keys = [],
        array   $h_properties = [],
        bool    $b_static = FALSE,
        ?string $on_fail = NULL,
    ): mixed;

    /**
     * Set static property values
     * 
     * Sets static property values in the class. This method works similarly to set_property
     * but operates on static properties instead of instance properties.
     * 
     * Can set a single static property, set a specific key within a static property,
     * or set multiple static properties at once.
     *
     * @param string|null $property The name of the static property to set
     * @param string|null $key The key within the property to set (for array properties)
     * @param mixed|null $value The value to set for the property
     * @param array<string|int, mixed> $h_values Associative array of values to set for a property
     * @param array<int, string> $a_properties List of property names to set with the same value
     * @param array<string, mixed> $h_properties Associative array of property names and values to set
     * @param bool $b_static Should always be TRUE for static properties
     * @return bool|errors TRUE on success, error object on failure
     */
    public function set_static_property(
        ?string $property = NULL,
        ?string $key = NULL,
        mixed   $value = NULL,
        array   $h_values = [],
        array   $a_properties = [],
        array   $h_properties = [],
        bool    $b_static = TRUE,
    ): bool|errors;

    /**
     * Append to static property values
     * 
     * Appends values to static array properties. This is a specialized version of set_static_property
     * that always uses the 'append' operation to add values to the end of arrays.
     * 
     * Can append to a single static property, a specific key within a static property,
     * or multiple static properties at once.
     *
     * @param string|null $property The name of the static property to append to
     * @param string|null $key The key within the property to append to (for nested array properties)
     * @param mixed|null $value The value to append to the property
     * @param array<string|int, mixed> $h_values Associative array of values to append to a property
     * @param array<int, string> $a_properties List of property names to append the same value to
     * @param array<string, mixed> $h_properties Associative array of property names and values to append
     * @param bool $b_static Should always be TRUE for static properties
     * @param string|null $operation Should always be 'append' for this method
     * @return bool|errors TRUE on success, error object on failure
     */
    public function append_static_property(
        ?string $property = NULL,
        ?string $key = NULL,
        mixed   $value = NULL,
        array   $h_values = [],
        array   $a_properties = [],
        array   $h_properties = [],
        bool    $b_static = TRUE,
        ?string $operation = 'append',
    ): bool|errors;

    /**
     * Append to property values
     * 
     * Appends values to array properties. This is a specialized version of set_property
     * that always uses the 'append' operation to add values to the end of arrays.
     * 
     * Can append to a single property, a specific key within a property,
     * or multiple properties at once.
     *
     * @param string|null $property The name of the property to append to
     * @param string|null $key The key within the property to append to (for nested array properties)
     * @param mixed|null $value The value to append to the property
     * @param array<string|int, mixed> $h_values Associative array of values to append to a property
     * @param array<int, string> $a_properties List of property names to append the same value to
     * @param array<string, mixed> $h_properties Associative array of property names and values to append
     * @param bool $b_static Whether to append to static properties instead of instance properties
     * @param string|null $operation Should always be 'append' for this method
     * @return bool|errors TRUE on success, error object on failure
     */
    public function append_property(
        ?string $property = NULL,
        ?string $key = NULL,
        mixed   $value = NULL,
        array   $h_values = [],
        array   $a_properties = [],
        array   $h_properties = [],
        bool    $b_static = FALSE,
        ?string $operation = 'append',
    ): bool|errors;

    /**
     * Set property values
     * 
     * Sets property values in the object. This is a versatile method that can set a single property,
     * set a specific key within a property, or set multiple properties at once.
     * Supports different operations like setting, appending, and updating.
     *
     * @param bool $b_static Whether to set static properties instead of instance properties
     * @param string|null $operation The operation to perform ('append' or null for standard set)
     * @param string|null $property The name of the property to set
     * @param mixed|null $value The value to set for the property
     * @param string|null $key The key within the property to set (for array properties)
     * @param array<string|int, mixed> $h_values Associative array of values to set for a property
     * @param array<int, string> $a_properties List of property names to set with the same value
     * @param array<string, mixed> $h_properties Associative array of property names and values to set
     * @return bool|errors TRUE on success, error object on failure
     */
    public function set_property(
        bool    $b_static = TRUE,
        ?string $operation = NULL,
        ?string $property = NULL,
        mixed   $value = NULL,
        ?string $key = NULL,
        array   $h_values = [],
        array   $a_properties = [],
        array   $h_properties = [],
    ): bool|errors;
}
