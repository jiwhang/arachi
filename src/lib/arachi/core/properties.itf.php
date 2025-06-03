<?php
namespace arachi\core\properties;

use arachi\system\errors;

interface contracts {

    /**
     * @param string|null $property
     * @param array $a_properties
     * @return array|bool
     */
    public function static_property_exists(
        ?string $property = NULL,
        array   $a_properties = [],
    ): array|bool;

    /**
     * @param string|null $property
     * @param array $a_properties
     * @return bool|array
     */
    public function property_exists(
        string $property = NULL,
        array  $a_properties = [],
    ): bool|array;

    /**
     * @param string|null $property
     * @param mixed|null $value
     * @param array $h_propertiesi
     * @return bool|errors
     */
    public function create_property(
        ?string $property = NULL,
        mixed   $value = NULL,
        array   $h_propertiesi = [],
    ): bool|errors;

    /**
     * @param string|null $property
     * @param mixed|null $value
     * @param array $h_properties
     * @return bool|errors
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