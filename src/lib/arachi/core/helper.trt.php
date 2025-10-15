<?php
declare(strict_types=1);
namespace arachi\core\helper;

/**
 * Helper Capabilities Trait Implementations
 *
 * This trait provides concrete implementations for various helper functionalities
 * within the Arachi framework. It includes methods for dynamic object creation
 * and initialization, with support for property inheritance, making it a core
 * utility for managing framework components and resources.
 *
 * @package Arachi
 * @subpackage Core.Helper
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors\crit;

trait implementations {

    /**
     * Creates and initializes a new object of the specified class.
     *
     * This method is a core utility for object creation throughout the framework.
     * It can pass parameters to the new object's constructor and optionally
     * inherit properties from the current object using getter and setter methods.
     *
     * @param string $cls The fully qualified class name of the object to instantiate.
     * @param array<string, mixed> $h_params Parameters to pass to the new object's constructor.
     * @param array<int, string> $a_inherited_properties A list of property names to inherit from the current object.
     * @return object The newly created and initialized object.
     */
    public function get_object(
        string $cls,
        array $h_params = [],
        array $a_inherited_properties = [],
    ): object {

        // The commented-out line below shows how parameter validation could be integrated.
        //$this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        /*
        // This commented-out block shows how to check if a class is instantiable before creating an object.
        if(!$this->is_instantiable(['cls' => $h_params['cls']])) {
            return new \arachi\system\errors\crit(['message' => "Cannnot instantiate: {$h_params['cls']}"]);
        }
        */

        // Instantiate the new object with the provided parameters.
        $o_obj = new $cls($h_params);

        // Inherit specified properties from the current object to the newly created object.
        foreach($a_inherited_properties as $property) {
            $set_method = "set_$property"; // Construct the setter method name.
            $get_method = "get_$property"; // Construct the getter method name.
            
            // Check if the target object has the required setter method.
            if(!method_exists($o_obj, $set_method) || !is_callable([$o_obj, $set_method])) {
                return crit::create(message: get_class($o_obj) . "->$set_method() is not callable.");
            }
            
            // Check if the current object has the required getter method.
            if(!method_exists($this, $get_method) || !is_callable([$this, $get_method])) {
                return crit::create(message: get_class($this) . "->$get_method() is not callable.");
            }
            
            // Call the setter method on the new object with the value retrieved from the getter method of the current object.
            $o_obj->$set_method($this->$get_method());
        }

        return $o_obj; // Return the newly created and initialized object.
    }

    /*
    // The `_arachi_create_wording` method (commented out) would typically be used to generate
    // formatted text (wordings) based on a given format, name, and variables. This could be
    // useful for internationalization or dynamic message generation.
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

    // The `arachi_create_slug` method (commented out) would typically generate a URL-friendly
    // slug from a given string (e.g., a title). It involves cleaning the string,
    // transliterating characters, and converting to lowercase.
    public function arachi_create_slug(
        array $h_params = [],
        array $h_args = [
            'name' => [
                'required' => TRUE,
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $slug = preg_replace('~[^\\pL\\d]+~u', '-', $h_params['name']); // Replace non-alphanumeric characters with hyphens.
        $slug = trim($slug, '-'); // Trim hyphens from the beginning and end.
        $slug = iconv('utf-8', 'us-ascii//TRANSLIT', $slug); // Transliterate characters.
        $slug = strtolower($slug); // Convert to lowercase.
        $slug = preg_replace('~[^-\w]+~', '', $slug); // Remove any remaining unwanted characters.

        return $slug;
    }
     */
}
