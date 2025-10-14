<?php
declare(strict_types=1);
namespace arachi\core\helper;

/**
 * Helper capabilities trait for Arachi framework
 *
 * Provides utility methods and helper functionality for the Arachi framework.
 * Includes methods for object creation, property inheritance, and other common operations.
 *
 * @package Arachi
 * @subpackage Core.Helper
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors\crit;

trait implementations {

    /**
     * Create and initialize an object
     * 
     * Creates a new object of the specified class and initializes it with the provided parameters.
     * If inherited properties are specified, it will copy those properties from the current object
     * to the new object using getter and setter methods.
     * 
     * This method is a core utility for object creation throughout the framework,
     * particularly for resource management and dependency injection.
     *
     * @param string $cls The fully qualified class name to instantiate
     * @param array<string, mixed> $h_params Parameters to pass to the new object's constructor
     * @param array<int, string> $a_inherited_properties List of property names to inherit from the current object
     * @return object The newly created and initialized object
     */
    public function get_object(
        string $cls,
        array $h_params = [],
        array $a_inherited_properties = [],
    ): object {

        //$this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        /*
        if(!$this->is_instantiable(['cls' => $h_params['cls']])) {
            return new \arachi\system\errors\crit(['message' => "Cannnot instantiate: {$h_params['cls']}"]);
        }
        */

        $o_obj = new $cls($h_params);

        //Inherit properties.
        foreach($a_inherited_properties as $property) {
            $set_method = "set_$property";
            $get_method = "get_$property";
            
            //Check if the target object has the setter method
            if(!method_exists($o_obj, $set_method) || !is_callable([$o_obj, $set_method])) {
                return new crit(message: get_class($o_obj) . "->$set_method() is not callable.");
            }
            
            //Check if the current object has the getter method
            if(!method_exists($this, $get_method) || !is_callable([$this, $get_method])) {
                return new crit(message: get_class($this) . "->$get_method() is not callable.");
            }
            
            //Call the setter with the value from the getter
            $o_obj->$set_method($this->$get_method());
        }

        return $o_obj;
    }

    /*
    protected function _arachi_create_wording(
        array $h_params = [],
        array $h_args = [
            'format' => [
                'required' => TRUE,
                'default' => 'plain_text',
            ],
            'name' => [
               'required' => TRUE,
            ],
            'h_variables' => [],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        return new \arachi\system\errors\crit(['message' => "Cannot create a wording for: format: {$h_params['format']}:, name{$h_params['name']}"]);
    }

    public function arachi_create_slug(
        array $h_params = [],
        array $h_args = [
            'name' => [
                'required' => TRUE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $slug = preg_replace('~[^\\pL\d]+~u', '-', $h_params['name']);
        $slug = trim($slug, '-');
        $slug = iconv('utf-8', 'us-ascii//TRANSLIT', $slug);
        $slug = strtolower($slug);
        $slug = preg_replace('~[^-\w]+~', '', $slug);

        return $slug;
    }
     */
}
