<?php
namespace arachi\core\properties;

use arachi\system\errors;

interface contracts {

    /**
     * Check static property existence
     *
     * Checks if static properties exist in the class.
     * Returns an array of existing properties or FALSE if none exist.
     *
     * @param string|null $property Specific property to check
     * @param array $a_properties Array of properties to check
     * @return array|bool Array of existing properties or FALSE if none exist
     */
    public function static_property_exists(
        ?string $property = NULL,
        array   $a_properties = [],
    ): array|bool;

    /**
     * Check property existence
     *
     * Checks if properties exist in the object.
     * Returns TRUE if all properties exist, or an array of existing properties.
     *
     * @param string|null $property Specific property to check
     * @param array $a_properties Array of properties to check
     * @return bool|array TRUE if all properties exist, or array of existing properties
     */
    public function property_exists(
        string $property = NULL,
        array  $a_properties = [],
    ): bool|array;

    /**
     * Create property
     *
     * Creates new properties in the object.
     * Returns TRUE on success or an error object if creation fails.
     *
     * @param string|null $property Property name to create
     * @param mixed|null $value Value to set for the property
     * @param array $h_propertiesi Additional property parameters
     * @return bool|errors TRUE on success or error object on failure
     */
    public function create_property(
        ?string $property = NULL,
        mixed   $value = NULL,
        array   $h_propertiesi = [],
    ): bool|errors;

    /**
     * Replace property
     *
     * Replaces existing properties with new values.
     * Returns TRUE on success or an error object if replacement fails.
     *
     * @param string|null $property Property name to replace
     * @param mixed|null $value New value for the property
     * @param array $h_properties Additional property parameters
     * @return bool|errors TRUE on success or error object on failure
     */
    public function replace_property(
        ?string $property = NULL,
        mixed   $value = NULL,
        array   $h_properties = [],
    ): bool|errors;

    /**
     * @param string|null $property
     * @param string|null $key
     * @param array $a_keys
     * @param array $h_properties
     * @param bool $b_static
     * @param string|null $on_fail
     * @return mixed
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
     * @param string|null $property
     * @param string|null $key
     * @param array $a_keys
     * @param array $h_properties
     * @param bool $b_static
     * @param string|null $on_fail
     * @return mixed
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
     * @param string|null $property
     * @param string|null $key
     * @param mixed|null $value
     * @param array $h_values
     * @param array $a_properties
     * @param array $h_properties
     * @param bool $b_static
     * @return bool|errors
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
     * @param string|null $property
     * @param string|null $key
     * @param mixed|null $value
     * @param array $h_values
     * @param array $a_properties
     * @param array $h_properties
     * @param bool $b_static
     * @param string|null $operation
     * @return bool|errors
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
     * @param string|null $property
     * @param string|null $key
     * @param mixed|null $value
     * @param array $h_values
     * @param array $a_properties
     * @param array $h_properties
     * @param bool $b_static
     * @param string|null $operation
     * @return bool|errors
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
     * @param bool $b_static
     * @param string|null $operation
     * @param string|null $property
     * @param mixed|null $value
     * @param string|null $key
     * @param array $h_values
     * @param array $a_properties
     * @param array $h_properties
     * @return bool|errors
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