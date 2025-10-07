<?php

use arachi\system\errors;
use arachi\core\helper;
use arachi\core\input;
use arachi\core\meta;
use arachi\core\output;
//use arachi\core\params;
use arachi\core\properties;
use arachi\core\reflection;
use arachi\core\resources;
use arachi\system\errors\crit;

/**
 * Base abstract class for Arachi framework
 *
 * This class serves as the foundation for all Arachi framework components,
 * providing a comprehensive set of core capabilities through a modular trait-based architecture.
 * It implements a contract-based design pattern where interfaces define capabilities and
 * traits provide implementations.
 *
 * Core capabilities include:
 *
 * - Property Management: Dynamic property handling with type safety and validation
 * - Reflection: Runtime class inspection, capability checking, and dynamic method invocation
 * - Input/Output: Structured data handling for request input and response output
 * - Resource Management: Hierarchical resource organization with provider support
 * - Parameter Validation: Type checking and validation based on naming conventions
 * - Meta Data: Extensible metadata storage and retrieval
 * - Helper Functionality: Utility methods for object creation and string processing
 *
 * The framework uses a capability-based architecture where components can be composed
 * by implementing specific interfaces and using their corresponding trait implementations.
 * This design enables high modularity and extensibility while maintaining type safety.
 *
 * Common capabilities that extend this base class include:
 * - http: Web request/response handling with header and content management
 * - www: Web application functionality with operation and activity management
 * - Executable: Phased execution model with structured processing flow
 *
 * @package Arachi
 * @subpackage Core
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 * @see \arachi\capabilities\http\contracts For http request/response handling
 * @see \arachi\capabilities\www\contracts For web application functionality
 * @see \arachi\capabilities\executable\contracts For phased execution model
 */
abstract class arachi
    implements
        //params\contracts,
        reflection\contracts,
        helper\contracts,
        properties\contracts,
        meta\contracts,
        input\contracts,
        output\contracts,
        resources\contracts {

    //use params\implementations;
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
     * This constructor initializes the core components of the Arachi framework
     * by setting up the property system, input/output handlers, and resource management.
     * It also calls the _handlers() method to initialize any custom handlers.
     *
     * The initialization process follows this sequence:
     * 1. Initialize handlers via _handlers()
     * 2. Set properties if provided
     * 3. Set input data if provided
     * 4. Set output data if provided
     * 5. Set resources if provided
     *
     * @param array<string, mixed> $h_properties Associative array of initial properties to set
     *        Each key is a property name and value is the property value to set
     * @param array<string, mixed> $h_inputs Associative array of input data to initialize
     *        Each key is an input name and value is the input data to set
     * @param array<string, mixed> $h_resources Associative array of resources to register
     *        Each key is a resource name and value is the resource configuration
     * @param array<string, mixed> $h_outputs Associative array of output data to initialize
     *        Each key is an output name and value is the output data to set
     * @return bool Always returns TRUE on successful initialization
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
     * Magic getter for accessing properties
     *
     * Provides property access through the magic __get method. This method
     * checks if the requested property exists using property_exists() and
     * returns its value if found. If the property doesn't exist, it returns
     * a critical error object.
     *
     * This method is part of the property management system and works with
     * the properties trait implementation.
     *
     * @param string $name The name of the property to retrieve
     * @return mixed The property value if it exists, or a crit error object if not
     * @see \arachi\core\properties\implementations::property_exists()
     * @see \arachi\core\properties\implementations::get_property()
     */
    public function __get(string $name): mixed {

        if($this->property_exists(property: $name)) {
            return $this->get_property(property: $name);
        }

        return new crit(message: "Property: $name doesn't exist.");
    }

    /**
     * Magic setter for modifying properties
     *
     * Sets the value of a property if it exists in the property system.
     * This method verifies property existence before attempting to set its value,
     * providing type safety and validation through the properties trait.
     *
     * If the property doesn't exist, a critical error is returned instead of
     * silently failing or creating a new property.
     *
     * @param string $name Property name to set
     * @param mixed $value Value to assign to the property
     * @return bool|errors TRUE on successful property update, or a crit error object on failure
     * @see \arachi\core\properties\implementations::property_exists()
     * @see \arachi\core\properties\implementations::set_property()
     * @see \arachi\system\errors\crit For error handling
     */
    public function __set(string $name, mixed $value) {

        if($this->property_exists(property: $name)) {
            return $this->set_property(property:  $name, value:  $value);
        }

        return new crit(message: "Property: $name doesn't exist.");
    }

    /**
     * Magic method handler for undefined method calls
     *
     * Provides error handling for calls to undefined methods. Instead of silently
     * failing, this method triggers a user error with detailed information about
     * the attempted method call, including the class name and method name.
     *
     * This is particularly useful for debugging and maintaining code quality by
     * immediately identifying incorrect method calls rather than allowing them
     * to fail silently.
     *
     * @param string $method Name of the undefined method that was called
     * @param mixed $m_args Arguments passed to the undefined method
     * @throws E_USER_ERROR PHP user error exception with detailed message
     * @see trigger_error() PHP's error triggering function
     */
    public function __call(string $method, mixed $m_args) {

        trigger_error('Call to undefined method ' . get_class($this) . '::' . $method . '()', E_USER_ERROR);
    }

    /**
     * Initialize custom handlers
     *
     * This protected method is called during object construction to set up
     * any custom handlers needed by the class. It's designed to be overridden
     * by child classes to register event handlers, signal handlers, or other
     * callback mechanisms specific to the implementation.
     *
     * In the base class, this method is empty but provides a consistent
     * initialization point for all derived classes.
     *
     * @return void No return value
     */
    protected function _handlers(): void {

    }
}
