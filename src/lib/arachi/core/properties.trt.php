<?php
namespace arachi\core\properties;

/*
 *
 */
trait implementations {

    function __get($name) {

        if($this->property_exists(['property' => $name])) {
            return $this->get_property(['property' => $name]);
        }
    }

    function __set($name, $value) {

        if($this->property_exists(['property' => $name])) {
            return $this->set_property(['property' => $name, 'value' => $value]);
        }
    }

    /**
      *
      *
      *
      */
    protected function _parent_property_exists(
        array $h_params = [],
        array $h_args = [
            'a_properties' => [
                'required' => TRUE,
            ],
            //'b_static' => [],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        if(!empty($a_diff = array_diff($h_params['a_properties'], array_keys(get_class_vars(get_parent_class($this)))))) {
            return $a_diff;
        }

        return TRUE;
    }

    /**
      *
      *
      *
      */
    protected function _property_exists(
        array $h_params = [],
        array $h_args = [
            'a_properties' => [
                'required' => TRUE,
            ],
            'b_static' => [],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        if(!empty($h_params['b_static'])) {
            $o_reflection = new \ReflectionClass($this);
            $a_all_properties = array_keys($o_reflection->getStaticProperties());
        } else {
            $a_all_properties = array_keys(get_object_vars($this));
        }
        if(!empty($a_diff = array_diff($h_params['a_properties'], $a_all_properties))) {
            return $a_diff;
        }

        return TRUE;
    }

    /**
      *
      *
      *
      */
    public function static_property_exists(
        array $h_params = [],
        array $h_args = [
            'property' => [],
            'a_properties' => [],
        ]
    ) : bool {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        if(!empty($h_params['property'])) {
            return $this->_property_exists(['a_properties' => [$h_params['property']], 'b_static' => TRUE]);
        }
        if(!empty($h_params['a_properties'])) {
            return $this->_property_exists(['a_properties' => $h_params['a_properties'], 'b_static' => TRUE]);
        }

        return FALSE;
    }

    /**
      *
      *
      *
      */
    public function property_exists(
        array $h_params = [],
        array $h_args = [
            'property' => [],
            'a_properties' => [],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        if(!empty($h_params['property'])) {
            return $this->_property_exists(['a_properties' => [$h_params['property']]]);
        }
        if(!empty($h_params['a_properties'])) {
            return $this->_property_exists(['a_properties' => $h_params['a_properties']]);
        }

        return FALSE;
    }

    /**
      *
      *
      *
      */
    public function create_property(
        array $h_params = [],
        array $h_args = [
            'property' => [],
            'value' => [],
            'h_properties' => [],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $argc = count($h_params);
        if($argc == 2 and !empty($h_params['property']) and array_key_exists('value', $h_params)) {
            return $this->_create_property(['h_properties' => [$h_params['property'] => $h_params['value']]]);
        }
        if($argc == 1 and !empty($h_params['h_properties'])) {
            return $this->_create_property(['h_properties' => $h_params['h_properties']]);
        }

        return new \arachi\system\errors\crit(['message' => 'Failed to parse $h_params for create_property().']);
    }

    /**
      *
      *
      *
      */
    protected function _create_property(
        array $h_params = [],
        array $h_args = [
            'h_properties' => [
                'required' => TRUE,
            ]
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        if(array_keys($h_params['h_properties']) === ($a_non_existing_properties = $this->property_exists(['a_properties' => array_keys($h_params['h_properties'])]))) {
            foreach($h_params['h_properties'] as $property => $value) {
                $this->$property = $value;
            }
            return TRUE;
        }

        return new \arachi\system\errors\crit(['message' => 'Failed to create properties, properties already exists.']);
    }

    /**
      *
      *
      *
      */
    public function replace_property(
        array $h_params = [],
        array $h_args = [
            'property' => [],
            'value' => [],
            'h_properties' => [],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $argc = count($h_params);
        if($argc == 2 and !empty($h_params['property']) and array_key_exists('value', $h_params)) {
            return $this->_replace_property(['h_properties' => [$h_params['property'] => $h_params['value']]]);
        }
        if($argc == 1 and !empty($h_params['h_properties'])) {
            return $this->_replace_property(['h_properties' => $h_params['h_properties']]);
        }

        return new \arachi\system\errors\crit(['message' => 'Failed to parse $h_params for create_property().']);
    }

    /**
      *
      *
      *
      */
    protected function _replace_property(
        array $h_params = [],
        array $h_args = [
            'h_properties' => [
                'required' => TRUE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        foreach($h_params['h_properties'] as $property => $value) {
            $this->$property = $value;
        }

        return TRUE;
    }

    /**
      *
      *
      *
      */
    protected function _get_parent_property(
        array $h_params = [],
        array $h_args = [
            'a_properties' => [
               // 'required' => TRUE,
            ],
            /*
            'b_static' => [],
            'on_fail' => [],
            */
        ]

   ) {

       $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        if(!empty($h_params['a_properties'])) {
            if(!$this->_parent_property_exists(['a_properties' => $h_params['a_properties']])) {
                return new \arachi\system\errors\crit(['message' => "Failed to get parent property for '" . get_called_class() . '. The parent property does not exists: ' . implode(', ', $m_return)]);
            }

            return array_intersect_key(get_class_vars(get_parent_class($this)), array_flip($h_params['a_properties']));
        }

        return get_class_vars(get_parent_class($this));
    }

    /**
      *
      *
      *
      */
    protected function _get_property(
        array $h_params = [],
        array $h_args = [
            'h_properties' => [],
            'b_static' => [],
            'on_fail' => [],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        //Get all properties for this object.
        $h_all_properties = [];
        if(!empty($h_params['b_static'])) {
            $o_reflection = new \ReflectionClass($this);
            $h_all_properties = $o_reflection->getStaticProperties();
        } else {
            $h_all_properties = get_object_vars($this);
        }

        //Caller wants all properties.
        if(empty($h_params['h_properties'])) {
            return $h_all_properties;
        }

        //Caller wants only requested properties.
        if(!empty($a_properties_not_found = array_keys(array_diff_key($h_params['h_properties'], $h_all_properties)))) {
        //Make sure all the requested properties actually exists.
            if($h_params['on_fail'] === NULL) {
                return new \arachi\system\errors\crit(['message' => "Failed to get property. '" . get_called_class() . "' Property not found: " . implode(', ', $a_properties_not_found)]);
            }
            return $h_params['on_fail'];
        }

        //Get the properties.
        $h_properties = [];
        foreach($h_params['h_properties'] as $property => $m_value) {
        //For each requested property.
            if(is_array($m_value)) {
            //Get only specified keys
                foreach($m_value as $key) {
                    if(is_array($key)) {
                    //'a_keys' specified
                        foreach($key as $k => $v) {
                            if(array_key_exists($k, $h_all_properties[$property])) {
                                $h_properties[$property][$k] = $h_all_properties[$property][$k];
                            }
                        }
                    } else {
                    //'key' specified.
                        if(array_key_exists($key, $h_all_properties[$property])) {
                        //Make sure the key actually exiss.
                            $h_properties[$property][$key] = $h_all_properties[$property][$key];
                        }
                    }
                }
            } else {
            //Get specified property.
                $h_properties[$property] = $h_all_properties[$property];
            }
        }

        return $h_properties;
    }

    /**
      *
      *
      *
      */
    public function get_static_property(
        array $h_params = [],
        array $h_args = [
            'property' => [],
            'key' => [],
            'a_keys' => [],
            'a_properties' => [],
            'h_properties' => [],
            'b_static' => [
                'required' => TRUE,
                'default' => TRUE,
            ]
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        return $this->get_property($h_params);
    }

    /**
      *
      *
      *
      */
    public function get_property(
        array $h_params = [],
        array $h_args = [
            'property' => [],
            'key' => [],
            'a_keys' => [],
            'a_properties' => [],
            'h_properties' => [],
            'b_static' => [
                'required' => TRUE,
                'default' => FALSE,
            ],
            'on_fail' => [],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $argc = count($h_params) - 1;

        //Return all properties.
        if($argc == 0) {
            return $this->_get_property($h_params);
        }

        //Return a single property
        if($argc == 1 and !empty($h_params['property'])) {
            $h_properties = $this->_get_property(
                [
                    'h_properties' => [$h_params['property'] => TRUE],
                    'b_static' => empty($h_params['b_static']) ? FALSE : $h_params['b_static'],
                    'on_fail' => array_key_exists('on_fail', $h_params) ? $h_params['on_fail'] : NULL,
                ]
            );
            return $h_properties[$h_params['property']];
        }

        //Return a single property with multiple keys.
        if($argc == 2 and !empty($h_params['property']) and !empty($h_params['a_keys'])) {
            $h_properties = $this->_get_property(
                [
                    'h_properties' => [$h_params['property'] => [array_fill_keys($h_params['a_keys'], TRUE)]],
                    'b_static' => empty($h_params['b_static']) ? FALSE : $h_params['b_static'],
                    'on_fail' => array_key_exists('on_fail', $h_params) ? $h_params['on_fail'] : NULL,
                ]
            );
            return $h_properties[$h_params['property']];
        }

        //Return a single property with a key.
        if($argc == 2 and !empty($h_params['property']) and !empty($h_params['key'])) {
            $h_properties = $this->_get_property(
                [
                    'h_properties' => [$h_params['property'] => [$h_params['key']]],
                    'b_static' => empty($h_params['b_static']) ? FALSE : $h_params['b_static'],
                    'on_fail' => array_key_exists('on_fail', $h_params) ? $h_params['on_fail'] : NULL,
                ]
            );
            //if the property and the key has been set
            if(
                !empty($h_properties[$h_params['property']]) and
                is_array($h_properties[$h_params['property']]) and
                array_key_exists($h_params['key'], $h_properties[$h_params['property']])
            ) {
                return $h_properties[$h_params['property']][$h_params['key']];
            }
            //The requested key has been not set, return NULL.
            return NULL;
        }

        //Return multiple properties
        if($argc == 1 and !empty($h_params['a_properties'])) {
            return $this->_get_property(
                [
                    'h_properties' => array_fill_keys($h_params['a_properties'], TRUE),
                    'b_static' => empty($h_params['b_static']) ? FALSE : $h_params['b_static'],
                    'on_fail' => array_key_exists('on_fail', $h_params) ? $h_params['on_fail'] : NULL,
                ]
            );
        }

        //Return multiple properties with multiple keys.
        if($argc == 1 and !empty($h_params['h_properties'])) {
            return $this->_get_property(
                [
                    'h_properties' => $h_params['h_properties'],
                    'b_static' => empty($h_params['b_static']) ? FALSE : $h_params['b_static'],
                    'on_fail' => array_key_exists('on_fail', $h_params) ? $h_params['on_fail'] : NULL,
                ]
            );
        }

        return new \arachi\system\errors\crit(['message' => 'Failed to parse $h_params for get_property().']);
    }

    /**
      *
      *
      *
      */
    protected function _set_property(
        array $h_params = [],
        array $h_args = [
            'h_properties' => [
                'required' => TRUE,
            ],
            'operation' => [],
            'b_static' => [],
            'b_update' => [],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        //Makes sure the properties exist.
        if(!$this->_property_exists(['a_properties' => array_keys($h_params['h_properties']), 'b_static' => empty($h_params['b_static']) ? FALSE : TRUE])) {
            return new \arachi\system\errors\crit(['message' => "Failed to set a property for '" . get_called_class() . '. The propery does not exists: ' . implode(', ', $m_return)]);
        }

        foreach($h_params['h_properties'] as $property => $m_value) {
            if(!empty($h_params['b_static'])) {
            //Point to static property.
                $ref =& static::${$property};
            } else {
                $ref =& $this->$property;
            }
            if(!empty($h_params['b_update']) and is_array($m_value)) {
            //Update the keys of the property one by one.
                if(!is_array($ref)) {
                //Property must be an array.
                    return new \arachi\system\errors\crit(['message' => "Cannot set array value to non-array property: $property."]);
                }
                foreach($m_value as $key => $value) {
                    if($h_params['operation'] == 'append') {
                    //Append operation
                        if(!is_array($ref)) {
                            return new \arachi\system\errors\crit(['message' => "Cannot perform {$h_params['operation']} on non-array property: $property."]);
                        }
                        //Create key if it does not exist yet.
                        if(!array_key_exists($key, $ref)) {
                            $ref[$key] = [];
                        }
                        if(!is_array($ref[$key])) {
                            return new \arachi\system\errors\crit(['message' => "Cannot perform {$h_params['operation']} on non-array property: $property with key: $key."]);
                        }
                        $ref[$key][] = $value;
                    } else {
                    //Set operation
                        $ref[$key] = $value;
                    }
                }
            } elseif(empty($h_params['operation'])) {
            //Override the property by setting.
                $ref = $m_value;
            } elseif($h_params['operation'] == 'append') {
            //Override the property by appending.
                if(!is_array($ref)) {
                //Property must be an array.
                    return new \arachi\system\errors\crit(['message' => "Cannot perform {$h_params['operation']} on non-array property: $property with key: $key."]);
                }
                $ref[] = $m_value;
            } else {
            //Unknow operation specified.
                return new \arachi\system\errors\crit(['message' => "Unknown operation '{$h_params['operation']}' for " . get_called_class() . '::' . __METHOD__ . '()']);
            }
            unset($ref);
        }

        return TRUE;
    }

    /**
      *
      *
      *
      */
    public function set_static_property(
        array $h_params = [],
        array $h_args = [
            'property' => [],
            'key' => [],
            'value' => [],
            'h_values' => [],
            'a_properties' => [],
            'h_properties' => [],
            'b_static' => [
                'required' => TRUE,
                'default' => TRUE,
            ]
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        return $this->set_property($h_params);
    }

    /**
      *
      *
      *
      */
    public function append_static_property(
        array $h_params = [],
        array $h_args = [
            'property' => [],
            'key' => [],
            'value' => [],
            'h_values' => [],
            'a_properties' => [],
            'h_properties' => [],
            'b_static' => [
                'required' => TRUE,
                'default' => TRUE,
            ],
            'operation' => [
                'required' => TRUE,
                'default' => 'append',
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        return $this->set_property($h_params);
    }

    /**
      *
      *
      *
      */
    public function append_property(
        array $h_params = [],
        array $h_args = [
            'property' => [],
            'key' => [],
            'value' => [],
            'h_values' => [],
            'a_properties' => [],
            'h_properties' => [],
            'operation' => [
                'required' => TRUE,
                'default' => 'append',
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        return $this->set_property($h_params);
    }

    /**
      *
      *
      *
      */
    public function set_property(
        array $h_params = [],
        array $h_args = [
            'property' => [],
            'key' => [],
            'value' => [],
            'h_values' => [],
            'a_properties' => [],
            'h_properties' => [],
            'b_static' => [
                'required' => TRUE,
                'default' => FALSE,
            ],
            'operation' => [
                'required' => TRUE,
                'default' => NULL, //[append | prepend] update / set is decided by value types types.
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $argc = count($h_params) - 2;

        //Setting a single property with value.
        if($argc == 2 and !empty($h_params['property']) and array_key_exists('value', $h_params)) {
            return $this->_set_property(
                [
                    'h_properties' => [$h_params['property'] => $h_params['value']],
                    'operation' => $h_params['operation'],
                    'b_static' => $h_params['b_static'],
                ]
            );
        }

        //Updating a single property with a single key and value.
        if($argc == 3 and !empty($h_params['property']) and !empty($h_params['key']) and array_key_exists('value', $h_params)) {
            //$a_ = array($h_params['property'] => array($h_params['key'] => $h_params['value']));
            return $this->_set_property(
                [
                    'h_properties' => [$h_params['property'] => [$h_params['key'] => $h_params['value']]],
                    'operation' => $h_params['operation'],
                    'b_static' => $h_params['b_static'],
                    'b_update' => TRUE,
                ]
            );
        }

        //Updating a single property with a single key with multiple values.
        if($argc == 3 and !empty($h_params['property']) and !empty($h_params['key']) and array_key_exists('h_values', $h_params)) {
            return $this->_set_property(
                [
                    'h_properties' => [$h_params['property'] => [$h_params['key'] => $h_params['h_values']]],
                    'operation' => $h_params['operation'],
                    'b_static' => $h_params['b_static'],
                    'b_update' => TRUE,
                ]
            );
        }

        //Updating a single property with multiple keys and values.
        if($argc == 2 and !empty($h_params['property']) and array_key_exists('h_values', $h_params)) {
            return $this->_set_property(
                [
                    'h_properties' => [$h_params['property'] => $h_params['h_values']],
                    'operation' => $h_params['operation'],
                    'b_static' => $h_params['b_static'],
                    'b_update' => TRUE,
                ]
            );
        }

        //Overriding multiple properties with a single value.
        if($argc == 2 and !empty($h_params['a_properties']) and array_key_exists('value', $h_params)) {
            $h_properties = [];
            foreach($h_params['a_properties'] as $property) {
                $h_properties[$property] = $h_params['value'];
            }
            return $this->_set_property(
                [
                    'h_properties' => $h_properties,
                    'operation' => $h_params['operation'],
                    'b_static' => $h_params['b_static'],
                ]
            );
        }

        //Overriding multiple properties with multiple values.
        if($argc == 1 and !empty($h_params['h_properties'])) {
            return $this->_set_property(
                [
                    'h_properties' => $h_params['h_properties'],
                    'operation' => $h_params['operation'],
                    'b_static' => $h_params['b_static'],
                ]
            );
        }

        return new \arachi\system\errors\crit(['message' => 'Failed to parse \'$h_params\' for ' . get_called_class() . '::' . __METHOD__ . '()']);
    }

    /**
      *
      *
      *
      */
    protected function _merge_parent_property(
        array $h_params = [],
        array $h_args = [
            'a_properties' => [
                'required' => TRUE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        //Get parent properties
        $h_parent_properties = $this->_get_parent_property(['a_properties' => $h_params['a_properties']]);

        //Get properties
        $h_properties = $this->_get_property(['h_properties' => array_fill_keys($h_params['a_properties'], TRUE)]);

        //Merge parent properties and properties.
        $h_merged_properties = [];
        foreach($h_params['a_properties'] as $property) {
            $h_merged_properties[$property] = array_replace_recursive($h_parent_properties[$property], $h_properties[$property]);
        }

        //Set the merged property.
        $this->_set_property(['h_properties' => $h_merged_properties]);

        return TRUE;
    }
    


    /**
      *
      *
      *
      */
    /*
    protected function _validate_property(
        array $h_params = [],
        array $h_args = array(
            'h_properties' => [],
        )
    ) {

        if($this->arachi_is_error($m_return = $this->_validate_param(array('h_params' => &$h_params, 'h_args' => $h_args))) {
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
