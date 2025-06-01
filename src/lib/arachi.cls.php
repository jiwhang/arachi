<?php

use arachi\system\errors;
use arachi\core\helper;
use arachi\core\input;
use arachi\core\meta;
use arachi\core\output;
use arachi\core\params;
use arachi\core\properties;
use arachi\core\reflection;
use arachi\core\resources;
use arachi\system\errors\crit;

/**
 * Base abstract class for Arachi framework
 *
 * This class serves as the foundation for all Arachi framework components,
 * providing essential functionality including:
 * - Property management
 * - Reflection capabilities
 * - Input/output handling
 * - Resource management
 * - Parameter validation
 * - Helper functionality
 * - Meta data management
 *
 * @package Arachi
 * @subpackage Core
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
abstract class arachi
    implements
        params\contracts,
        reflection\contracts,
        helper\contracts,
        properties\contracts,
        meta\contracts,
        input\contracts,
        output\contracts,
        resources\contracts {

    use params\implementations;
    use reflection\implementations;
    use helper\implementations;
    use properties\implementations;
    use meta\implementations;
    use input\implementations;
    use output\implementations;
    use resources\implementations;

    /**
     * Initialize the base class
     *
     * Sets up the base class with properties, inputs, resources, and outputs.
     *
     * @param array $h_properties Initial properties to set
     * @param array $h_inputs Input data
     * @param array $h_resources Resource data
     * @param array $h_outputs Output data
     */
    public function __construct(
        array $h_properties = [],
        //array $h_fields = [],
        array $h_inputs = [],
        array $h_resources = [],
        array $h_outputs =[],
    ) {

        //Set handlers.
        $this->_handlers();

        //Inflate properties
        if(!empty($h_properties)) {
            $this->set_property(h_properties:  $h_properties);
        }

        /*
        //Inflate fields
        if(!empty($h_fields)) {
            $this->arachi_set_field(['h_fields' => $h_fields]);
        }
        */

        //Inflate input
        if(!empty($h_inputs)) {
            $this->set_input(h_inputs: $h_inputs);
        }

        //Inflate output
        if(!empty($h_outputs)) {
            $this->set_output(h_output: $h_outputs);
        }

        //Inflate resources
        if(!empty($h_resources)) {
            $this->set_resource(h_resources: $h_resources);
        }

        return TRUE;
    }

    /**
     * @param string $name
     * @return mixed
     */
    public function __get(string $name): mixed {

        if($this->property_exists(property: $name)) {
            return $this->get_property(property: $name);
        }

        return new crit(message: "Property: $name doesn't exist.");
    }

    /**
     * Set property value
     *
     * Sets the value of a property if it exists.
     * Returns an error if the property doesn't exist.
     *
     * @param string $name Property name to set
     * @param mixed $value Value to set
     * @return bool|errors TRUE on success, error object on failure
     */
    public function __set(string $name, mixed $value) {

        if($this->property_exists(property: $name)) {
            return $this->set_property(property:  $name, value:  $value);
        }

        return new crit(message: "Property: $name doesn't exist.");
    }

    /**
     * Handle undefined method calls
     *
     * Throws a critical error when an undefined method is called.
     *
     * @param string $method Name of the undefined method
     * @param mixed $m_args Arguments passed to the undefined method
     * @throws crit When an undefined method is called
     */
    public function __call(string $method, mixed $m_args) {

        trigger_error('Call to undefined method ' . get_class($this) . '::' . $method . '()', E_USER_ERROR);
    }

    protected function _handlers(): void {

    }
}