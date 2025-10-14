<?php
namespace arachi\core\properties;

/**
 * Property Management Interface for Arachi Framework
 *
 * This file defines the `contracts` interface for property handling functionality
 * within the Arachi framework. It specifies the methods that any class implementing
 * property management capabilities must provide, ensuring a consistent API for
 * checking, getting, setting, creating, and replacing properties with type safety
 * and validation.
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

/**
 * Property Management Contracts Interface
 *
 * This interface defines the contract for classes that manage object properties.
 * Implementations must provide methods for checking property existence, retrieving
 * property values, and setting property values with various operations (create, replace, append).
 * It supports both instance and static properties.
 */
interface contracts {

    /**
     * Checks if one or more static properties exist in the class.
     *
     * This method verifies the existence of static properties, returning TRUE if
     * all specified properties are found, or an array of non-existent properties.
     *
     * @param string|null $property A single static property name to check for existence.
     * @param array<int, string> $a_properties A list of static property names to check for existence.
     * @return array|bool TRUE if all static properties exist, or an array of non-existent properties.
     */
    public function static_property_exists(
        ?string $property = NULL,
        array   $a_properties = [],
    ): array|bool;

    /**
     * Checks if one or more properties exist in the object.
     *
     * This method verifies the existence of instance properties, returning TRUE if
     * all specified properties are found, or an array of non-existent properties.
     *
     * @param string|null $property A single property name to check for existence.
     * @param array<int, string> $a_properties A list of property names to check for existence.
     * @return bool|array TRUE if all properties exist, or an array of non-existent properties.
     */
    public function property_exists(
        ?string $property = NULL,
        array  $a_properties = [],
    ): bool|array;

    /**
     * Creates new properties in the object with the specified values.
     *
     * This method allows for the creation of new instance properties. It will fail
     * if any of the specified properties already exist, ensuring that existing data
     * is not accidentally overwritten.
     *
     * @param string|null $property The name of the property to create.
     * @param mixed|null $value The value to set for the new property.
     * @param array<string, mixed> $h_properties An associative array of property names and values to create.
     * @return bool|errors TRUE on success, or an error object if any property already exists or parameters are invalid.
     */
    public function create_property(
        ?string $property = NULL,
        mixed   $value = NULL,
        array   $h_properties = [],
    ): bool|errors;

    /**
     * Replaces the values of existing properties.
     *
     * This method directly assigns new values to properties without performing
     * any complex operations or validations. It is a straightforward replacement mechanism.
     *
     * @param string|null $property The name of the property to replace.
     * @param mixed|null $value The new value for the property.
     * @param array<string, mixed> $h_properties An associative array of property names and values to replace.
     * @return bool|errors TRUE on success, or an error object on failure if parameters are invalid.
     */
    public function replace_property(
        ?string $property = NULL,
        mixed   $value = NULL,
        array   $h_properties = [],
    ): bool|errors;

    /**
     * Retrieves static property values from the class.
     *
     * This method provides a versatile way to fetch static property values.
     * It can retrieve a single static property, a specific key within a static
     * array property, multiple keys from a static property, or multiple static properties.
     *
     * @param string|null $property The name of the static property to retrieve.
     * @param string|null $key A specific key to retrieve from the property (for array properties).
     * @param array<int, string> $a_keys A list of keys to retrieve from the property.
     * @param array<string, mixed> $h_properties An associative array mapping property names to keys or TRUE.
     * @param bool $b_static Should always be TRUE for static properties.
     * @param string|null $on_fail A value to return if the property doesn't exist.
     * @return mixed The requested static property value(s), the `$on_fail` value, or an error object on failure.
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
     * Retrieves property values from the object.
     *
     * This versatile method can retrieve a single property, a specific key within
     * a property, multiple keys from a property, or multiple properties. It supports
     * both instance and static properties and allows for a default return value
     * if a property is not found.
     *
     * @param string|null $property The name of the property to retrieve.
     * @param string|null $key A specific key to retrieve from the property (for array properties).
     * @param array<int, string> $a_keys A list of keys to retrieve from the property.
     * @param array<string, mixed> $h_properties An associative array mapping property names to keys or TRUE.
     * @param bool $b_static Whether to retrieve static properties instead of instance properties.
     * @param string|null $on_fail A value to return if the property doesn't exist.
     * @return mixed The requested property value(s), the `$on_fail` value, or an error object on failure.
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
     * Sets static property values in the class.
     *
     * This method provides a versatile way to set static property values. It can set
     * a single static property, a specific key within a static property, or multiple
     * static properties at once, supporting different operations like appending or updating.
     *
     * @param string|null $property The name of the static property to set.
     * @param string|null $key The key within the property to set (for array properties).
     * @param mixed|null $value The value to set for the property.
     * @param array<string|int, mixed> $h_values An associative array of values to set for a property.
     * @param array<int, string> $a_properties A list of property names to set with the same value.
     * @param array<string, mixed> $h_properties An associative array of property names and values to set.
     * @param bool $b_static Should always be TRUE for static properties.
     * @return bool|errors TRUE on success, or an error object on failure.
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
     * Appends values to static array properties.
     *
     * This method is a specialized version of `set_static_property` that always uses
     * the 'append' operation to add values to the end of static array properties.
     * It can append to a single static property, a specific key within a static property,
     * or multiple static properties at once.
     *
     * @param string|null $property The name of the static property to append to.
     * @param string|null $key The key within the property to append to (for nested array properties).
     * @param mixed|null $value The value to append to the property.
     * @param array<string|int, mixed> $h_values An associative array of values to append to a property.
     * @param array<int, string> $a_properties A list of property names to append the same value to.
     * @param array<string, mixed> $h_properties An associative array of property names and values to append.
     * @param bool $b_static Should always be TRUE for static properties.
     * @param string|null $operation Should always be 'append' for this method.
     * @return bool|errors TRUE on success, error object on failure.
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
     * Appends values to array properties.
     *
     * This method is a specialized version of `set_property` that always uses
     * the 'append' operation to add values to the end of array properties.
     * It can append to a single property, a specific key within a property,
     * or multiple properties at once.
     *
     * @param string|null $property The name of the property to append to.
     * @param string|null $key The key within the property to append to (for nested array properties).
     * @param mixed|null $value The value to append to the property.
     * @param array<string|int, mixed> $h_values An associative array of values to append to a property.
     * @param array<int, string> $a_properties A list of property names to append the same value to.
     * @param array<string, mixed> $h_properties An associative array of property names and values to append.
     * @param bool $b_static Whether to append to static properties instead of instance properties.
     * @param string|null $operation Should always be 'append' for this method.
     * @return bool|errors TRUE on success, error object on failure.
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
     * Sets property values in the object.
     *
     * This is a versatile method that can set a single property, a specific key
     * within a property, or multiple properties at once. It supports different
     * operations like setting, appending, and updating, and can operate on both
     * instance and static properties.
     *
     * @param bool $b_static Whether to set static properties instead of instance properties.
     * @param string|null $operation The operation to perform ('append', 'replace', 'update', or NULL for standard set).
     * @param string|null $property The name of the property to set.
     * @param mixed|null $value The value to set for the property.
     * @param string|null $key The key within the property to set (for array properties).
     * @param array<string|int, mixed> $h_values An associative array of values to set for a property.
     * @param array<int, string> $a_properties A list of property names to set with the same value.
     * @param array<string, mixed> $h_properties An associative array of property names and values to set.
     * @return bool|errors TRUE on success, error object on failure.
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