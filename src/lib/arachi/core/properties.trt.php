<?php
namespace arachi\core\properties;

use arachi\system\errors;
use arachi\system\errors\crit;
use ReflectionClass;

trait implementations {

    /**
     * Append a value to a property
     * 
     * Appends a value to a property, either as a new element in an array property
     * or as a new key-value pair in an associative array property.
     *
     * @param string|null $property The name of the property to append to
     * @param string|null $key The key to use when appending (for associative arrays)
     * @param mixed|null $value The value to append
     * @param array<string, mixed> $h_values Values to append for multiple properties
     * @param array<int, string> $a_properties List of properties to append to
     * @param array<string, mixed> $h_properties Associative array mapping property names to values
     * @param bool $b_static Whether to append to static properties
     * @param string|null $operation The operation to perform (default: 'append')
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
    ): bool|errors {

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
     * Append a value to a static property
     * 
     * Appends a value to a static property, either as a new element in an array property
     * or as a new key-value pair in an associative array property.
     *
     * @param string|null $property The name of the static property to append to
     * @param string|null $key The key to use when appending (for associative arrays)
     * @param mixed|null $value The value to append
     * @param array<string, mixed> $h_values Values to append for multiple properties
     * @param array<int, string> $a_properties List of static properties to append to
     * @param array<string, mixed> $h_properties Associative array mapping property names to values
     * @param bool $b_static Whether to append to static properties (default: TRUE)
     * @param string|null $operation The operation to perform (default: 'append')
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
    ): bool|errors {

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
    ): bool|errors {

        if(!empty($property)) {
            return $this->_create_property(h_properties: [$property => $value]);
        }
        if(!empty($h_properties)) {
            return $this->_create_property(h_properties: $h_properties);
        }

        return new crit(message: 'Failed to parse $h_params for create_property().');
    }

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
    ): mixed {

        $argc = func_num_args();

        //Return all properties.
        if($argc == 0) {
            return $this->_get_property();
        }

        //Return a single property with a key.
        if(!empty($property) and !empty($key)) {
            $h_properties = $this->_get_property(
                h_properties: [$property => [$key]],
                b_static: empty($b_static) ? FALSE : $b_static,
                on_fail: $on_fail ?? NULL,
            );
            //if the property and the key has been set
            if(
                !empty($h_properties[$property]) and
                is_array($h_properties[$property]) and
                array_key_exists($key, $h_properties[$property])
            ) {
                return $h_properties[$property][$key];
            }

            //The requested key has been not set, return NULL.
            return NULL;
        }

        //Return a single property with multiple keys.
        if(!empty($property) and !empty($a_keys)) {
            $h_properties = $this->_get_property(
                h_properties: [$property => [array_fill_keys($a_keys, TRUE)]],
                b_static: empty($b_static) ? FALSE : $b_static,
                on_fail: $on_fail ?? NULL,
            );

            return $h_properties[$property];
        }

        //Return multiple properties
        if(!empty($a_properties)) {
            return $this->_get_property(
                h_properties: array_fill_keys($a_properties, TRUE),
                b_static: empty($b_static) ? FALSE : $b_static,
                on_fail: $on_fail ?? NULL,
            );
        }

        //Return multiple properties with multiple keys.
        if(!empty($h_properties)) {
            return $this->_get_property(
                h_properties: $h_properties,
                b_static: !empty($b_static),
                on_fail: $on_fail ?? NULL,
            );
        }

        //Return a single property
        if(!empty($property)) {
            $h_properties = $this->_get_property(
                h_properties: [$property => TRUE],
                b_static: empty($b_static) ? FALSE : $b_static,
                on_fail: $on_fail ?? NULL,
            );

            return $h_properties[$property];
        }

        return new crit(message: 'Failed to parse $h_params for get_property().');
    }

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
    ): mixed {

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
        string $property = NULL,
        array  $a_properties = [],
    ): bool|array {

        if(!empty($property)) {
            return $this->_property_exists(a_properties: [$property]);
        }
        if(!empty($a_properties)) {
            return $this->_property_exists(a_properties: $a_properties);
        }

        return FALSE;
    }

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
    ): bool|errors {

        if(!empty($property)) {
            return $this->_replace_property(h_properties: [$property => $value]);
        }
        if(!empty($h_properties)) {
            return $this->_replace_property(h_properties: $h_properties);
        }

        return new crit(message: 'Failed to parse $h_params for create_property().');
    }

    /**
     * Set property values
     * 
     * Sets values for one or more properties. This method supports various operations:
     * - append: Add a value to an array property
     * - replace: Replace an existing property value
     * - update: Update an existing property value
     * 
     * The method can handle:
     * - Single property with a value
     * - Multiple properties with values
     * - Properties with specific keys
     * - Static and instance properties
     *
     * @param bool $b_static Whether to set static properties
     * @param string|null $operation The operation to perform (append, replace, update)
     * @param string|null $property The name of the property to set
     * @param mixed|null $value The value to set
     * @param string|null $key The key to use when setting (for associative arrays)
     * @param array<string, mixed> $h_values Values to set for multiple properties
     * @param array<int, string> $a_properties List of properties to set
     * @param array<string, mixed> $h_properties Associative array mapping property names to values
     * @return bool|errors TRUE on success, error object on failure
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

        $argc = count(func_get_args());

        //Setting a single property with value.
        if($argc == 4 and !empty($property)/* and array_key_exists('value', $h_params)*/) {
            return $this->_set_property(
                h_properties: [$property => $value],
                operation: $operation,
                b_static: $b_static,
            );
        }

        //Updating a single property with a single key and value.
        if($argc == 5 and !empty($property) and !empty($key)/* and array_key_exists('value', $h_params)*/) {
            //$a_ = array($property => array($key => $value));
            return $this->_set_property(
                h_properties: [$property => [$key => $value]],
                operation: $operation,
                b_static: $b_static,
                b_update: TRUE,
            );
        }

        //Updating a single property with a single key with multiple values.
        if($argc == 6 and !empty($property) and !empty($key) /* and !empty($h_values)*/) {
            return $this->_set_property(
                h_properties: [$property => [$key => $h_values]],
                operation: $operation,
                b_static: $b_static,
                b_update: TRUE,
            );
        }

        //Updating a single property with multiple keys and values.
        if($argc == 6 and !empty($property) and empty($key) /*and array_key_exists('h_values', $h_params)*/) {
            return $this->_set_property(
                h_properties: [$property => $h_values],
                operation: $operation,
                b_static: $b_static,
                b_update: TRUE,
            );
        }

        //Overriding multiple properties with a single value.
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

        //Overriding multiple properties with multiple values.
        if($argc == 8 and !empty($h_properties)) {
            return $this->_set_property(
                h_properties: $h_properties,
                operation: $operation,
                b_static: $b_static,
            );
        }

        return new crit(message: 'Failed to parse \'$h_params\' for ' . get_called_class() . '::' . __METHOD__ . '()');
    }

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
    ): bool|errors {

        //$this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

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
     * @param string|null $property
     * @param array $a_properties
     * @return array|bool
     */
    public function static_property_exists(
        ?string $property = NULL,
        array   $a_properties = [],
    ): array|bool {

        if(!empty($property)) {
            return $this->_property_exists(a_properties: [$property], b_static: TRUE);
        }
        if(!empty($a_properties)) {
            return $this->_property_exists(a_properties: $a_properties, b_static: TRUE);
        }

        return FALSE;
    }

    /**
     * Internal method to create properties
     * 
     * Creates new properties in the object with the specified values.
     * This protected method is called by create_property and handles the actual property creation.
     * 
     * @param array<string, mixed> $h_properties Associative array of property names and values to create
     * @return bool|errors TRUE on success, error object on failure
     */
    protected function _create_property(
        array $h_properties = [],
    ): bool|errors {

        if($this->property_exists(a_properties: array_keys($h_properties))) {
            foreach($h_properties as $property => $value) {
                $this->$property = $value;
            }

            return TRUE;
        }

        return new crit(message: 'Failed to create properties, properties already exists.');
    }

    /**
     * @param array $a_properties
     * @return errors|array
     */
    protected function _get_parent_property(
        array $a_properties = [],
    ): errors|array {

        if(!empty($a_properties)) {
            if(!empty($a_properties_not_existing = $this->_parent_property_exists(a_properties: $a_properties))) {
                return new crit(message: "Failed to get parent property for '" . get_called_class() . '. The parent property does not exists: ' . implode(', ', $a_properties_not_existing));
            }

            return array_intersect_key(get_class_vars(get_parent_class($this)), array_flip($a_properties));
        }

        return get_class_vars(get_parent_class($this));
    }

    /**
     * Internal method to get property values
     * 
     * Retrieves property values from the object. This protected method is called by get_property
     * and handles the actual property retrieval logic.
     * 
     * If no properties are specified, returns all properties. Otherwise, returns only the
     * requested properties. For array properties, can return specific keys if requested.
     * 
     * @param array<string, mixed> $h_properties Associative array mapping property names to keys or TRUE
     * @param bool $b_static Whether to get static properties instead of instance properties
     * @param string|null $on_fail Value to return if the property doesn't exist
     * @return errors|string|array The requested property values or error object on failure
     */
    protected function _get_property(
        array   $h_properties = [],
        bool    $b_static = FALSE,
        ?string $on_fail = NULL,
    ): errors|string|array {

        if(!empty($b_static)) {
            $o_reflection = new ReflectionClass($this);
            $h_all_properties = $o_reflection->getStaticProperties();
        } else {
            $h_all_properties = get_object_vars($this);
        }

        //Caller wants all properties.
        if(empty($h_properties)) {
            return $h_all_properties;
        }

        //Caller wants only requested properties.
        if(!empty($a_properties_not_found = array_keys(array_diff_key($h_properties, $h_all_properties)))) {
            //Make sure all the requested properties actually exists.
            if($on_fail === NULL) {
                return new crit(message: "Failed to get property. '" . get_called_class() . "' Property not found: " . implode(', ', $a_properties_not_found));
            }

            return $on_fail;
        }

        //Get the properties.
        $h_return_properties = [];
        foreach($h_properties as $property => $m_value) {
            //For each requested property.
            if(is_array($m_value)) {
                //Get only specified keys
                foreach($m_value as $key) {
                    if(is_array($key)) {
                        //'a_keys' specified
                        foreach($key as $k => $v) {
                            if(array_key_exists($k, $h_all_properties[$property])) {
                                $h_return_properties[$property][$k] = $h_all_properties[$property][$k];
                            }
                        }
                    } else {
                        //'key' specified.
                        if(array_key_exists($key, $h_all_properties[$property])) {
                            //Make sure the key actually exiss.
                            $h_return_properties[$property][$key] = $h_all_properties[$property][$key];
                        }
                    }
                }
            } else {
                //Get specified property.
                $h_return_properties[$property] = $h_all_properties[$property];
            }
        }

        return $h_return_properties;
    }

    /**
     * @param array $a_properties
     * @return bool|errors
     */
    protected function _merge_parent_property(
        array $a_properties = [],
    ): bool|errors {

        //Get parent properties
        $h_parent_properties = $this->_get_parent_property(a_properties: $a_properties);

        //Get properties
        $h_properties = $this->_get_property(h_properties: array_fill_keys($a_properties, TRUE));

        //Merge parent properties and properties.
        $h_merged_properties = [];
        foreach($a_properties as $property) {
            $h_merged_properties[$property] = array_replace_recursive($h_parent_properties[$property], $h_properties[$property]);
        }

        //Set the merged property.
        $this->_set_property(h_properties: $h_merged_properties);

        return TRUE;
    }

    /**
     * @param array $a_properties
     * @return bool|array
     */
    protected function _parent_property_exists(
        array $a_properties = [],
    ): bool|array {

        if(!empty($a_diff = array_diff($a_properties, array_keys(get_class_vars(get_parent_class($this)))))) {
            return $a_diff;
        }

        return TRUE;
    }

    /**
     * @param array $a_properties
     * @param bool $b_static
     * @return bool|array
     */
    protected function _property_exists(
        array $a_properties = [],
        bool  $b_static = FALSE,
    ): bool|array {

        if(!empty($b_static)) {
            $o_reflection = new ReflectionClass($this);
            $a_all_properties = array_keys($o_reflection->getStaticProperties());
        } else {
            $a_all_properties = array_keys(get_object_vars($this));
        }
        if(!empty($a_diff = array_diff($a_properties, $a_all_properties))) {
            return $a_diff;
        }

        return TRUE;
    }

    /**
     * @param array $h_properties
     * @return bool
     */
    protected function _replace_property(
        array $h_properties = [],
    ): bool {

        foreach($h_properties as $property => $value) {
            $this->$property = $value;
        }

        return TRUE;
    }

    /**
     * Internal method to set property values
     * 
     * Core implementation for setting property values. This method handles the actual
     * property setting logic, including validation and error handling.
     *
     * @param array<string, mixed> $h_properties Associative array mapping property names to values
     * @param string|null $operation The operation to perform (append, replace, update)
     * @param bool $b_static Whether to set static properties
     * @param bool $b_update Whether to update existing properties
     * @return bool|errors TRUE on success, error object on failure
     */
    protected function _set_property(
        array   $h_properties = [],
        ?string $operation = NULL,
        bool    $b_static = FALSE,
        bool    $b_update = FALSE,
    ): bool|errors {

        //Makes sure the properties exist.
        if(
            is_array($m_return = $this->_property_exists(
                a_properties: array_keys($h_properties),
                b_static: !empty($b_static)
            )) and
            !empty($m_return)
        ) {
            return new crit(message: "Failed to set a property for '" . get_called_class() . '. The propery does not exists: ' . implode(', ', $m_return));
        }

        foreach($h_properties as $property => $m_value) {
            if(!empty($b_static)) {
                //Point to static property.
                $ref =& static::${$property};
            } else {
                $ref =& $this->$property;
            }
            if(!empty($b_update) and is_array($m_value)) {
                //Update the keys of the property one by one.
                if(!is_array($ref)) {
                    //Property must be an array.
                    return new crit(message: "Cannot set array value to non-array property: $property.");
                }
                foreach($m_value as $key => $value) {
                    if($operation == 'append') {
                        //Append operation
                        if(!is_array($ref)) {
                            return new crit(message: "Cannot perform $operation on non-array property: $property.");
                        }
                        //Create key if it does not exist yet.
                        if(!array_key_exists($key, $ref)) {
                            $ref[$key] = [];
                        }
                        if(!is_array($ref[$key])) {
                            return new crit(message: "Cannot perform $operation on non-array property: $property with key: $key.");
                        }
                        $ref[$key][] = $value;
                    } else {
                        //Set operation
                        $ref[$key] = $value;
                    }
                }
            } elseif(empty($operation)) {
                //Override the property by setting.
                $ref = $m_value;
            } elseif($operation == 'append') {
                //Override the property by appending.
                if(!is_array($ref)) {
                    //Property must be an array.
                    return new crit(message: "Cannot perform $operation on non-array property: $property.");
                }
                $ref[] = $m_value;
            } else {
                //Unknow operation specified.
                return new crit(message: "Unknown operation '$operation' for " . get_called_class() . '::' . __METHOD__ . '()');
            }
            unset($ref);
        }

        return TRUE;
    }

    /**
     * Validate properties.
     *
     * This method validates the specified properties against the given parameters.
     *
     * @param array $h_params
     * @param array $h_args
     * @return bool|errors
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
