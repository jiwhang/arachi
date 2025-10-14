<?php
declare(strict_types=1);
namespace arachi\core\properties;

use arachi\system\errors;
use ReflectionClass;

/**
 * Properties Implementation Trait
 * 
 * Provides comprehensive property management functionality for the Arachi framework.
 * This trait implements methods for creating, reading, updating, and deleting object
 * properties, including support for both instance and static properties. It offers
 * flexible property operations such as appending, replacing, and updating values
 * with extensive validation and error handling capabilities.
 * 
 * @package arachi
 * @subpackage core\properties
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @see arachi\system\errors
 */
/**
 * Implementations Trait for Property Management
 *
 * This trait provides a comprehensive set of methods for managing both instance
 * and static properties of an object. It supports various operations like
 * appending, replacing, and updating property values, with built-in checks
 * for existence and type, and integrates with the framework's error handling system.
 */
trait implementations {

    /**
     * Appends a value to a property.
     *
     * This method is a wrapper around `set_property` with the 'append' operation.
     * It allows adding a value to an array property (either as a new element or a key-value pair)
     * or to a scalar property if the operation is defined to handle it.
     *
     * @param string|null $property The name of the property to append to.
     * @param string|null $key The key to use when appending to an associative array property.
     * @param mixed|null $value The value to append.
     * @param array<string, mixed> $h_values An associative array of property names and values to append.
     * @param array<int, string> $a_properties A list of property names to append to.
     * @param array<string, mixed> $h_properties An associative array mapping property names to values for appending.
     * @param bool $b_static Whether to append to static properties. Defaults to FALSE.
     * @param string|null $operation The operation to perform, explicitly set to 'append'.
     * @return bool|errors TRUE on success, or an error object on failure.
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
    ): bool|errors {

        // Delegate the call to the more general `set_property` method with the 'append' operation.
        return $this->set_property(
            b_static: $b_static,
            operation: $operation,
            property: $property,
            value: $value,
            key: $key,
            h_values: $h_values,
            a_properties: $a_properties,
            h_properties: $h_properties
        );
    }

    /**
     * Appends a value to a static property.
     *
     * This method is a wrapper around `set_property` specifically for static properties
     * with the 'append' operation. It allows adding a value to a static array property
     * or to a static scalar property if the operation is defined to handle it.
     *
     * @param string|null $property The name of the static property to append to.
     * @param string|null $key The key to use when appending to an associative array static property.
     * @param mixed|null $value The value to append.
     * @param array<string, mixed> $h_values An associative array of static property names and values to append.
     * @param array<int, string> $a_properties A list of static property names to append to.
     * @param array<string, mixed> $h_properties An associative array mapping static property names to values for appending.
     * @param bool $b_static Whether to append to static properties. Defaults to TRUE.
     * @param string|null $operation The operation to perform, explicitly set to 'append'.
     * @return bool|errors TRUE on success, or an error object on failure.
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
    ): bool|errors {

        // Delegate the call to the more general `set_property` method, ensuring `b_static` is TRUE.
        return $this->set_property(
            b_static: $b_static,
            operation: $operation,
            property: $property,
            value: $value,
            key: $key,
            h_values: $h_values,
            a_properties: $a_properties,
            h_properties: $h_properties
        );
    }

    /**
     * Creates new properties in the object with the specified values.
     *
     * This method allows for the creation of new instance properties. It will fail
     * if any of the specified properties already exist, ensuring that existing data
     * is not accidentally overwritten. It acts as a public interface to `_create_property`.
     *
     * @param string|null $property The name of a single property to create.
     * @param mixed|null $value The value to set for the new property.
     * @param array<string, mixed> $h_properties An associative array of property names and values to create.
     * @return bool|errors TRUE on success, or an error object if any property already exists or parameters are invalid.
     */
    public function create_property(
        ?string $property = NULL,
        mixed   $value = NULL,
        array   $h_properties = [],
    ): bool|errors {

        // If a single property name is provided, wrap it in an associative array for `_create_property`.
        if(!empty($property)) {
            return $this->_create_property(h_properties: [$property => $value]);
        }
        // If an associative array of properties is provided, pass it directly.
        if(!empty($h_properties)) {
            return $this->_create_property(h_properties: $h_properties);
        }

        // If no valid properties are provided, return a critical error.
        return errors\crit::create(message: 'Failed to parse $h_params for create_property().');
    }

    /**
     * Retrieves property values from the object.
     *
     * This is a versatile method that can retrieve a single property, a specific key
     * within an array property, multiple keys from a property, or multiple properties
     * at once. It supports both instance and static properties and allows for a default
     * return value if a property is not found.
     *
     * @param string|null $property The name of the property to retrieve. If NULL, attempts to return all properties.
     * @param string|null $key A specific key to retrieve from an array property.
     * @param array<int, string> $a_keys A list of keys to retrieve from an array property.
     * @param array<string, mixed> $h_properties An associative array mapping property names to keys or TRUE (to get the whole property).
     * @param bool $b_static Whether to retrieve static properties instead of instance properties. Defaults to FALSE.
     * @param string|null $on_fail A value to return if the requested property or key doesn't exist. If NULL, an error is thrown.
     * @return mixed The requested property value(s), the `$on_fail` value, or an error object on failure.
     */
    public function get_property(
        ?string $property = NULL,
        ?string $key = NULL,
        array   $a_keys = [],
        array   $h_properties = [],
        bool    $b_static = FALSE,
        ?string $on_fail = NULL,
    ): mixed {

        $argc = func_num_args(); // Get the number of arguments passed to determine the mode of operation.

        // Case 1: No arguments provided. Return all properties.
        if($argc == 0) {
            return $this->_get_property();
        }

        // Case 2: Retrieve a single property with a specific key.
        if(!empty($property) and !empty($key)) {
            // Delegate to `_get_property` to fetch the specific key from the property.
            $h_properties = $this->_get_property(
                h_properties: [$property => [$key]],
                b_static: empty($b_static) ? FALSE : $b_static,
                on_fail: $on_fail ?? NULL,
            );
            // Check if the property and the key were successfully retrieved.
            if(
                !empty($h_properties[$property]) and
                is_array($h_properties[$property]) and
                array_key_exists($key, $h_properties[$property])
            ) {
                return $h_properties[$property][$key];
            }

            // If the requested key has not been set, return NULL.
            return NULL;
        }

        // Case 3: Retrieve a single property with multiple specified keys.
        if(!empty($property) and !empty($a_keys)) {
            // Delegate to `_get_property` to fetch multiple keys from the property.
            $h_properties = $this->_get_property(
                h_properties: [$property => [array_fill_keys($a_keys, TRUE)]],
                b_static: empty($b_static) ? FALSE : $b_static,
                on_fail: $on_fail ?? NULL,
            );

            return $h_properties[$property];
        }

        // Case 4: Retrieve multiple properties specified by an array of property names.
        if(!empty($a_properties)) {
            // Delegate to `_get_property` to fetch multiple properties.
            return $this->_get_property(
                h_properties: array_fill_keys($a_properties, TRUE),
                b_static: empty($b_static) ? FALSE : $b_static,
                on_fail: $on_fail ?? NULL,
            );
        }

        // Case 5: Retrieve multiple properties with potentially multiple keys using an associative array.
        if(!empty($h_properties)) {
            // Delegate to `_get_property` with the full associative array of properties.
            return $this->_get_property(
                h_properties: $h_properties,
                b_static: !empty($b_static),
                on_fail: $on_fail ?? NULL,
            );
        }

        // Case 6: Retrieve a single property without specifying any keys.
        if(!empty($property)) {
            // Delegate to `_get_property` to fetch the entire property.
            $h_properties = $this->_get_property(
                h_properties: [$property => TRUE],
                b_static: empty($b_static) ? FALSE : $b_static,
                on_fail: $on_fail ?? NULL,
            );

            return $h_properties[$property];
        }

        // If none of the valid parameter combinations are met, return a critical error.
        return errors\crit::create(message: 'Failed to parse $h_params for get_property().');
    }

    /**
     * Retrieves static property values from the class.
     *
     * This method acts as a convenience wrapper around `get_property`, automatically
     * setting the `$b_static` parameter to TRUE to ensure static properties are retrieved.
     *
     * @param string|null $property The name of the static property to retrieve.
     * @param string|null $key A specific key to retrieve from the static property (for array properties).
     * @param array<int, string> $a_keys A list of keys to retrieve from the static property.
     * @param array<string, mixed> $h_properties An associative array mapping static property names to keys or TRUE.
     * @param bool $b_static Whether to get static properties. Defaults to TRUE.
     * @param string|null $on_fail A value to return if the static property doesn't exist.
     * @return mixed The requested static property value(s), the `$on_fail` value, or an error object on failure.
     */
    public function get_static_property(
        ?string $property = NULL,
        ?string $key = NULL,
        array   $a_keys = [],
        array   $h_properties = [],
        bool    $b_static = TRUE,
        ?string $on_fail = NULL,
    ): mixed {

        // Delegate the call to `get_property`, ensuring `b_static` is set to TRUE.
        return $this->get_property(
            property: $property,
            key: $key,
            a_keys: $a_keys,
            h_properties: $h_properties,
            b_static: $b_static,
            on_fail: $on_fail
        );
    }

    /**
     * Checks if one or more properties exist in the object or class.
     *
     * This method provides a flexible way to verify the existence of properties.
     * It can check for a single property or a list of properties, returning TRUE
     * if all exist, or an array of non-existent properties.
     *
     * @param string|null $property A single property name to check for existence.
     * @param array<int, string> $a_properties A list of property names to check for existence.
     * @return bool|array TRUE if all specified properties exist, or an array of non-existent properties.
     */
    public function property_exists(
        ?string $property = NULL,
        array  $a_properties = [],
    ): bool|array {

        // If a single property name is provided, wrap it in an array for `_property_exists`.
        if(!empty($property)) {
            return $this->_property_exists(a_properties: [$property]);
        }
        // If a list of properties is provided, pass it directly.
        if(!empty($a_properties)) {
            return $this->_property_exists(a_properties: $a_properties);
        }

        return FALSE; // If no properties are specified, return FALSE.
    }

    /**
     * Replaces the values of existing properties.
     *
     * This method directly assigns new values to properties without performing
     * any complex operations or validations. It acts as a public interface to `_replace_property`.
     *
     * @param string|null $property The name of a single property to replace.
     * @param mixed|null $value The new value for the property.
     * @param array<string, mixed> $h_properties An associative array of property names and values to replace.
     * @return bool|errors TRUE on success, or an error object on failure if parameters are invalid.
     */
    public function replace_property(
        ?string $property = NULL,
        mixed   $value = NULL,
        array   $h_properties = [],
    ): bool|errors {

        // If a single property name is provided, wrap it in an associative array for `_replace_property`.
        if(!empty($property)) {
            return $this->_replace_property(h_properties: [$property => $value]);
        }
        // If an associative array of properties is provided, pass it directly.
        if(!empty($h_properties)) {
            return $this->_replace_property(h_properties: $h_properties);
        }

        // If no valid properties are provided, return a critical error.
        return errors\crit::create(message: 'Failed to parse $h_params for create_property().');
    }

    /**
     * Sets values for one or more properties, supporting various operations.
     *
     * This is a highly flexible method for modifying object properties. It can append,
     * replace, or update values for both instance and static properties, handling
     * single properties, multiple properties, and specific keys within array properties.
     *
     * @param bool $b_static Whether to set static properties. Defaults to FALSE.
     * @param string|null $operation The operation to perform ('append', 'replace', 'update'). If NULL, defaults to replace.
     * @param string|null $property The name of the property to set.
     * @param mixed|null $value The value to set for the property.
     * @param string|null $key The key to use when setting a value within an array property.
     * @param array<string, mixed> $h_values An associative array of values to set for multiple properties.
     * @param array<int, string> $a_properties A list of property names to set.
     * @param array<string, mixed> $h_properties An associative array mapping property names to values.
     * @return bool|errors TRUE on success, or an error object on failure.
     */
    public function set_property(
        bool    $b_static = FALSE,
        ?string $operation = NULL,
        ?string $property = NULL,
        mixed   $value = NULL,
        ?string $key = NULL,
        array   $h_values = [],
        array   $a_properties = [],
        array   $h_properties = [],
    ): bool|errors {

        $argc = count(func_get_args()); // Get the number of arguments to determine the specific use case.

        /**
         * Case 1: Setting a single property to a new value.
         * Example: `$this->set_property(false, null, 'my_prop', 'new_value');`
         * Result:  `$this->my_prop` becomes `'new_value'`.
         */
        if($argc == 4 and !empty($property)/* and array_key_exists('value', $h_params)*/) {
            return $this->_set_property(
                h_properties: [$property => $value],
                operation: $operation,
                b_static: $b_static,
            );
        }

        /**
         * Case 2: Updating a single key within an array property.
         * Example: `$this->set_property(false, null, 'my_array', 'new_val', 'key1');`
         * Result:  `$this->my_array['key1']` becomes `'new_val'`.
         */
        if($argc == 5 and !empty($property) and !empty($key)/* and array_key_exists('value', $h_params)*/) {
            return $this->_set_property(
                h_properties: [$property => [$key => $value]],
                operation: $operation,
                b_static: $b_static,
                b_update: TRUE,
            );
        }

        /**
         * Case 3: Setting a key in an array property to a new array (or complex value).
         * Example: `$this->set_property(false, null, 'my_array', null, 'key1', ['sub_key' => 'sub_val']);`
         * Result:  `$this->my_array['key1']` becomes `['sub_key' => 'sub_val']`.
         */
        if($argc == 6 and !empty($property) and !empty($key) /* and !empty($h_values)*/) {
            return $this->_set_property(
                h_properties: [$property => [$key => $h_values]],
                operation: $operation,
                b_static: $b_static,
                b_update: TRUE,
            );
        }

        /**
         * Case 4: Updating an array property with multiple new keys and values (shallow merge).
         * Example: `$this->set_property(false, null, 'my_array', null, null, ['key1' => 'val1', 'key2' => 'val2']);`
         * Result:  `$this->my_array` is updated with the new key/value pairs. Existing keys are overwritten.
         */
        if($argc == 6 and !empty($property) and empty($key) /*and array_key_exists('h_values', $h_params)*/) {
            return $this->_set_property(
                h_properties: [$property => $h_values],
                operation: $operation,
                b_static: $b_static,
                b_update: TRUE,
            );
        }

        /**
         * Case 5: Setting multiple properties to the same single value.
         * Example: `$this->set_property(false, null, null, 'common_value', null, [], ['prop1', 'prop2']);`
         * Result:  `$this->prop1` and `$this->prop2` both become `'common_value'`.
         */
        if($argc == 7 and !empty($a_properties)/* and array_key_exists('value', $h_params)*/) {
            $h_properties = [];
            foreach($a_properties as $property) {
                $h_properties[$property] = $value;
            }

            return $this->_set_property(
                h_properties: $h_properties,
                operation: $operation,
                b_static: $b_static,
            );
        }

        /**
         * Case 6: Setting multiple properties with different values using an associative array.
         * Example: `$this->set_property(false, null, null, null, null, [], [], ['prop1' => 'val1', 'prop2' => 'val2']);`
         * Result:  `$this->prop1` becomes `'val1'` and `$this->prop2` becomes `'val2'`.
         */
        if($argc == 8 and !empty($h_properties)) {
            return $this->_set_property(
                h_properties: $h_properties,
                operation: $operation,
                b_static: $b_static,
            );
        }

        // If none of the valid parameter combinations are met, return a critical error.
        return errors\crit::create(message: 'Failed to parse \'$h_params\' for ' . get_called_class() . '::' . __METHOD__ . '()');
    }

    /**
     * Sets values for one or more static properties.
     *
     * This method acts as a convenience wrapper around `set_property`, automatically
     * setting the `$b_static` parameter to TRUE to ensure static properties are modified.
     *
     * @param string|null $property The name of the static property to set.
     * @param string|null $key The key to use when setting a value within a static array property.
     * @param mixed|null $value The value to set.
     * @param array<string, mixed> $h_values An associative array of values to set for multiple static properties.
     * @param array<int, string> $a_properties A list of static property names to set.
     * @param array<string, mixed> $h_properties An associative array mapping static property names to values.
     * @param bool $b_static Whether to set static properties. Defaults to TRUE.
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
    ): bool|errors {

        // Example of parameter validation: //$this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        // Delegate the call to `set_property`, ensuring `b_static` is set to TRUE.
        return $this->set_property(
            b_static: $b_static,
            property: $property,
            value: $value,
            key: $key,
            h_values: $h_values,
            a_properties: $a_properties,
            h_properties: $h_properties
        );
    }

    /**
     * Checks if one or more static properties exist in the class.
     *
     * This method acts as a convenience wrapper around `_property_exists`,
     * automatically setting the `$b_static` parameter to TRUE to check static properties.
     *
     * @param string|null $property A single static property name to check for existence.
     * @param array<int, string> $a_properties A list of static property names to check for existence.
     * @return array|bool TRUE if all specified static properties exist, or an array of non-existent static properties.
     */
    public function static_property_exists(
        ?string $property = NULL,
        array   $a_properties = [],
    ): array|bool {

        // If a single property name is provided, wrap it in an array for `_property_exists`.
        if(!empty($property)) {
            return $this->_property_exists(a_properties: [$property], b_static: TRUE);
        }
        // If a list of properties is provided, pass it directly.
        if(!empty($a_properties)) {
            return $this->_property_exists(a_properties: $a_properties, b_static: TRUE);
        }

        return FALSE; // If no properties are specified, return FALSE.
    }

    /**
     * Internal method to create new properties in the object.
     *
     * This protected method is called by `create_property` and handles the actual
     * creation of new instance properties. It ensures that properties are only created
     * if they do not already exist.
     *
     * @param array<string, mixed> $h_properties An associative array of property names and values to create.
     * @return bool|errors TRUE on success, or an error object if any property already exists.
     */
    protected function _create_property(
        array $h_properties = [],
    ): bool|errors {

        // Check if properties already exist before attempting to create them.
        // `property_exists` returns TRUE if all exist, or an array of non-existent ones.
        if($this->property_exists(a_properties: array_keys($h_properties))) {
            // If all properties exist, it means we cannot create them, so return an error.
            return errors\crit::create(message: 'Failed to create properties, properties already exists.');
        }

        // Create each property with its specified value.
        foreach($h_properties as $property => $value) {
            $this->$property = $value;
        }

        return TRUE;
    }

    /**
     * Retrieves properties from the parent class using reflection.
     *
     * This method allows access to properties defined in the parent class, which can be
     * useful for inheritance-based configurations or data merging. It can retrieve
     * specific parent properties or all of them.
     *
     * @param array<int, string> $a_properties A list of parent property names to retrieve. If empty, all parent properties are returned.
     * @return errors|array An associative array of parent class properties, or an error object on failure.
     */
    protected function _get_parent_property(
        array $a_properties = [],
    ): errors|array {

        // If specific properties are requested, validate their existence in the parent class.
        if(!empty($a_properties)) {
            if(!empty($a_properties_not_existing = $this->_parent_property_exists(a_properties: $a_properties))) {
                return errors\crit::create(message: "Failed to get parent property for '" . get_called_class() . ". The parent property does not exists: " . implode(', ', $a_properties_not_existing));
            }
            // Return only the requested properties from the parent class.
            return array_intersect_key(get_class_vars(get_parent_class($this)), array_flip($a_properties));
        }

        // If no specific properties are requested, return all public properties of the parent class.
        return get_class_vars(get_parent_class($this));
    }

    /**
     * Internal method to retrieve property values from the object or class.
     *
     * This protected method is the core logic for `get_property`. It handles the actual
     * retrieval of property values, supporting both instance and static properties,
     * and allowing for fetching all properties, specific properties, or specific keys
     * within array properties.
     *
     * @param array<string, mixed> $h_properties An associative array mapping property names to keys (for array properties) or TRUE (for entire properties).
     * @param bool $b_static Whether to retrieve static properties instead of instance properties. Defaults to FALSE.
     * @param string|null $on_fail A value to return if a requested property doesn't exist. If NULL, a critical error is thrown.
     * @return errors|string|array The requested property values, the `$on_fail` value, or an error object on failure.
     */
    protected function _get_property(
        array   $h_properties = [],
        bool    $b_static = FALSE,
        ?string $on_fail = NULL,
    ): errors|string|array {

        // Determine whether to get static or instance properties.
        if(!empty($b_static)) {
            // Use ReflectionClass to get static properties.
            $o_reflection = new ReflectionClass($this);
            $h_all_properties = $o_reflection->getStaticProperties();
        } else {
            // Use `get_object_vars` to get instance properties.
            $h_all_properties = get_object_vars($this);
        }

        // If no specific properties are requested, return all properties found.
        if(empty($h_properties)) {
            return $h_all_properties;
        }

        // Check if all requested properties actually exist.
        if(!empty($a_properties_not_found = array_keys(array_diff_key($h_properties, $h_all_properties)))) {
            // If some requested properties are not found and no `$on_fail` value is provided, return a critical error.
            if($on_fail === NULL) {
                return errors\crit::create(message: "Failed to get property. '" . get_called_class() . "' Property not found: " . implode(', ', $a_properties_not_found));
            }

            return $on_fail; // Return the specified `$on_fail` value.
        }

        // Retrieve the requested properties.
        $h_return_properties = [];
        foreach($h_properties as $property => $m_value) {
            // If the value is an array, it means specific keys within the property are requested.
            if(is_array($m_value)) {
                // Iterate through the requested keys.
                foreach($m_value as $key) {
                    if(is_array($key)) {
                        // Handle case where 'a_keys' was specified as an array of keys with values (e.g., from `array_fill_keys`).
                        foreach($key as $k => $v) {
                            if(array_key_exists($k, $h_all_properties[$property])) {
                                $h_return_properties[$property][$k] = $h_all_properties[$property][$k];
                            }
                        }
                    } else {
                        // Handle case where a single 'key' was specified.
                        if(array_key_exists($key, $h_all_properties[$property])) {
                            $h_return_properties[$property][$key] = $h_all_properties[$property][$key];
                        }
                    }
                }
            } else {
                // If not an array, retrieve the entire specified property.
                $h_return_properties[$property] = $h_all_properties[$property];
            }
        }

        return $h_return_properties;
    }

    /**
     * Merges properties from the parent class with properties from the current object.
     *
     * This method is used to combine inherited properties with locally defined ones,
     * with child properties taking precedence in case of conflicts. It uses a recursive
     * merge strategy to handle nested array properties.
     *
     * @param array<int, string> $a_properties A list of property names to merge.
     * @return bool|errors TRUE on success, or an error object on failure.
     */
    protected function _merge_parent_property(
        array $a_properties = [],
    ): bool|errors {

        // Retrieve properties from the parent class.
        $h_parent_properties = $this->_get_parent_property(a_properties: $a_properties);

        // Retrieve properties from the current object.
        $h_properties = $this->_get_property(h_properties: array_fill_keys($a_properties, TRUE));

        $h_merged_properties = [];
        // Merge parent properties and current object properties recursively.
        foreach($a_properties as $property) {
            $h_merged_properties[$property] = array_replace_recursive($h_parent_properties[$property], $h_properties[$property]);
        }

        // Set the merged properties back to the object.
        $this->_set_property(h_properties: $h_merged_properties);

        return TRUE;
    }

    /**
     * Checks if the specified properties exist in the parent class.
     *
     * This method uses reflection to determine the existence of properties in the
     * immediate parent class. It's useful for validating inheritance structures.
     *
     * @param array<int, string> $a_properties A list of parent property names to check.
     * @return bool|array TRUE if all specified parent properties exist, or an array of non-existent parent properties.
     */
    protected function _parent_property_exists(
        array $a_properties = [],
    ): bool|array {

        // Compare the requested properties against the properties defined in the parent class.
        if(!empty($a_diff = array_diff($a_properties, array_keys(get_class_vars(get_parent_class($this)))))) {
            return $a_diff; // Return the properties that do not exist in the parent.
        }

        return TRUE; // All specified parent properties exist.
    }

    /**
     * Internal method to check if properties exist in the object or class.
     *
     * This protected method is the core logic for `property_exists` and `static_property_exists`.
     * It uses reflection to determine the existence of properties, supporting both
     * instance and static properties.
     *
     * @param array<int, string> $a_properties A list of property names to check.
     * @param bool $b_static Whether to check static properties instead of instance properties. Defaults to FALSE.
     * @return bool|array TRUE if all specified properties exist, or an array of non-existent properties.
     */
    protected function _property_exists(
        array $a_properties = [],
        bool  $b_static = FALSE,
    ): bool|array {

        // Determine whether to check static or instance properties.
        if(!empty($b_static)) {
            // Use ReflectionClass to get static properties.
            $o_reflection = new ReflectionClass($this);
            $a_all_properties = array_keys($o_reflection->getStaticProperties());
        } else {
            // Use `get_object_vars` to get instance properties.
            $a_all_properties = array_keys(get_object_vars($this));
        }
        // Compare the requested properties against all available properties.
        if(!empty($a_diff = array_diff($a_properties, $a_all_properties))) {
            return $a_diff; // Return the properties that do not exist.
        }

        return TRUE; // All specified properties exist.
    }

    /**
     * Internal method to directly replace property values.
     *
     * This protected method is the core logic for `replace_property`. It directly
     * assigns new values to properties without any additional validation or operations.
     *
     * @param array<string, mixed> $h_properties An associative array of property names and values to replace.
     * @return bool TRUE on success.
     */
    protected function _replace_property(
        array $h_properties = [],
    ): bool {

        // Iterate through each provided property and assign its new value.
        foreach($h_properties as $property => $value) {
            $this->$property = $value;
        }

        return TRUE;
    }

    /**
     * Internal method for setting property values with various operations.
     *
     * This protected method is the core logic for `set_property`. It handles the actual
     * modification of properties, supporting operations like appending, replacing, and
     * updating, for both instance and static properties, and managing array keys.
     *
     * @param array<string, mixed> $h_properties An associative array mapping property names to values.
     * @param string|null $operation The operation to perform ('append', 'replace', 'update').
     * @param bool $b_static Whether to set static properties. Defaults to FALSE.
     * @param bool $b_update Whether to update existing properties (used for array merging). Defaults to FALSE.
     * @return bool|errors TRUE on success, or an error object on failure.
     */
    protected function _set_property(
        array   $h_properties = [],
        ?string $operation = NULL,
        bool    $b_static = FALSE,
        bool    $b_update = FALSE,
    ): bool|errors {

        // Validate that all properties to be set actually exist before proceeding.
        if(
            is_array($m_return = $this->_property_exists(
                a_properties: array_keys($h_properties),
                b_static: !empty($b_static)
            ))
            and
            !empty($m_return)
        ) {
            return errors\crit::create(message: "Failed to set a property for '" . get_called_class() . ". The propery does not exists: " . implode(', ', $m_return));
        }

        // Process each property to be set.
        foreach($h_properties as $property => $m_value) {
            // Get a reference to the property (either instance or static).
            if(!empty($b_static)) {
                // Reference a static property.
                $ref =& static::${$property};
            } else {
                // Reference an instance property.
                $ref =& $this->$property;
            }
            
            // Handle updates to array properties with specific keys.
            if(!empty($b_update) and is_array($m_value)) {
                // The property must be an array to perform key-based updates.
                if(!is_array($ref)) {
                    return errors\crit::create(message: "Cannot set array value to non-array property: $property.");
                }
                
                // Iterate through the provided key-value pairs for updating.
                foreach($m_value as $key => $value) {
                    if($operation == 'append') {
                        // For 'append' operation, add value to an array at a specific key.
                        if(!is_array($ref)) {
                            return errors\crit::create(message: "Cannot perform $operation on non-array property: $property.");
                        }
                        // Create key if it does not exist yet as an array.
                        if(!array_key_exists($key, $ref)) {
                            $ref[$key] = [];
                        }
                        if(!is_array($ref[$key])) {
                            return errors\crit::create(message: "Cannot perform $operation on non-array property: $property with key: $key.");
                        }
                        $ref[$key][] = $value;
                    } else {
                        // For other operations (e.g., replace), simply set the value at the key.
                        $ref[$key] = $value;
                    }
                }
            } elseif(empty($operation)) {
                // If no specific operation, directly override the property value.
                $ref = $m_value;
            } elseif($operation == 'append') {
                // For 'append' operation on a non-keyed array, add the value to the end.
                if(!is_array($ref)) {
                    // Property must be an array for append operations.
                    return errors\crit::create(message: "Cannot perform $operation on non-array property: $property.");
                }
                $ref[] = $m_value;
            } else {
                // If an unknown operation is specified, return a critical error.
                return errors\crit::create(message: "Unknown operation '$operation' for " . get_called_class() . '::' . __METHOD__ . '()');
            }
            unset($ref); // Unset the reference to avoid unexpected side effects.
        }

        return TRUE;
    }

    /**
     * This commented-out method (`_validate_property`) was likely intended for
     * validating properties against a set of rules or parameters. It would have
     * provided a mechanism for ensuring property values meet specific criteria
     * before being set or used.
     */
    /*
    protected function _validate_property(
        array $h_params = [],
        array $h_args = array(
            'h_properties' => [],
        )
    ) {

        if($this->arachi_is_error($m_return = $this->_validate_param(array('h_params' => &$h_params, 'h_args' => $h_args)))) {
            new \arachi\system\errors\crit(array('message' => 'Failed to validate \'$h_params\' for ' . get_called_class() . '::' .  __METHOD__ . '()'));
        }
        $argc = count($h_params);
        if($argc == 1 and !empty($h_params['h_properties'])) {
        //validate specified properties
            foreach($h_params['h_properties'] as $property as $value) {


            }
        }
        if($argc == 0) {
        //Validating a single property with a value.

        }
    }
     */
}