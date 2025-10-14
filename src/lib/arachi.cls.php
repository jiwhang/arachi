<?php
declare(strict_types=1);

use arachi\system\errors;
use arachi\core;

/**
 * Base Abstract Class for Arachi Framework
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
/**
 * Abstract Base Class for Arachi Framework Components
 *
 * This class is the root of the Arachi framework's component hierarchy.
 * It integrates various core capabilities (reflection, helpers, properties, meta,
 * input, output, resources) through traits, providing a rich set of functionalities
 * to all classes that extend it. It also defines the basic lifecycle methods
 * and magic methods for property and method access.
 */
abstract class arachi
    implements
        // The `core\params\contracts` interface (commented out) would define the contract for parameter validation.
        //core\params\contracts,
        core\reflection\contracts,
        core\helper\contracts,
        core\properties\contracts,
        core\meta\contracts,
        core\input\contracts,
        core\output\contracts,
        core\resources\contracts {

    // The `core\params\implementations` trait (commented out) would provide the implementation for parameter validation.
    //use core\params\implementations;
    use core\reflection\implementations;
    use core\helper\implementations;
    use core\properties\implementations;
    use core\meta\implementations;
    use core\input\implementations;
    use core\output\implementations;
    use core\resources\implementations;

    /**
     * Initializes the base class with various configurations.
     *
     * This constructor sets up the core components of an Arachi framework object,
     * including properties, input data, resources, and output data. It also calls
     * the `_handlers()` method to allow for custom handler registration during construction.
     *
     * @param array<string, mixed> $h_properties An associative array of initial properties to set on the object.
     * @param array<string, mixed> $h_inputs An associative array of input data to initialize the object with.
     * @param array<string, mixed> $h_resources An associative array of resource configurations to register.
     * @param array<string, mixed> $h_outputs An associative array of output data to initialize the object with.
     * @return bool Always returns TRUE on successful initialization.
     */
    public function __construct(
        array $h_properties = [],
        //array $h_fields = [], // This commented-out parameter suggests a potential future or alternative way to initialize fields.
        array $h_inputs = [],
        array $h_resources = [],
        array $h_outputs =[],
    ) {

        // Initialize custom handlers for the object.
        $this->_handlers();

        // Inflate properties if provided in the constructor parameters.
        if(!empty($h_properties)) {
            $this->set_property(h_properties:  $h_properties);
        }

        /*
        // This commented-out block shows a potential way to inflate fields,
        // possibly for a different data mapping or ORM system.
        //Inflate fields
        if(!empty($h_fields)) {
            $this->arachi_set_field(['h_fields' => $h_fields]);
        }
        */

        // Inflate input data if provided in the constructor parameters.
        if(!empty($h_inputs)) {
            $this->set_input(h_inputs: $h_inputs);
        }

        // Inflate output data if provided in the constructor parameters.
        if(!empty($h_outputs)) {
            $this->set_output(h_output: $h_outputs);
        }

        // Inflate resources if provided in the constructor parameters.
        if(!empty($h_resources)) {
            $this->set_resource(h_resources: $h_resources);
        }

        return TRUE;
    }

    /**
     * Magic getter method for accessing object properties.
     *
     * This method is automatically called when attempting to read an inaccessible
     * or non-existent property. It delegates to the `get_property` method to
     * retrieve the property's value, ensuring consistent property access and validation.
     *
     * @param string $name The name of the property to retrieve.
     * @return mixed The property value if it exists, or a critical error object if not.
     * @see \arachi\core\properties\implementations::property_exists()
     * @see \arachi\core\properties\implementations::get_property()
     */
    public function __get(string $name): mixed {

        // Check if the property exists using the property management system.
        if($this->property_exists(property: $name)) {
            return $this->get_property(property: $name); // Return the property value.
        }

        // If the property does not exist, return a critical error.
        return errors\crit::create(message: "Property: $name doesn't exist.");
    }

    /**
     * Magic setter method for modifying object properties.
     *
     * This method is automatically called when attempting to write to an inaccessible
     * or non-existent property. It delegates to the `set_property` method to
     * update the property's value, ensuring consistent property modification and validation.
     *
     * @param string $name The name of the property to set.
     * @param mixed $value The value to assign to the property.
     * @return bool|errors TRUE on successful property update, or a critical error object on failure.
     * @see \arachi\core\properties\implementations::property_exists()
     * @see \arachi\core\properties\implementations::set_property()
     * @see \arachi\system\errors\crit For error handling.
     */
    public function __set(string $name, mixed $value) {

        // Check if the property exists before attempting to set its value.
        if($this->property_exists(property: $name)) {
            return $this->set_property(property:  $name, value:  $value); // Set the property value.
        }

        // If the property does not exist, return a critical error.
        return errors\crit::create(message: "Property: $name doesn't exist.");
    }

    /**
     * Magic method handler for calls to undefined methods.
     *
     * This method is automatically called when an inaccessible or non-existent method
     * is invoked on the object. Instead of silently failing, it triggers a PHP user error
     * with detailed information, which is crucial for debugging and maintaining code quality.
     *
     * @param string $method The name of the undefined method that was called.
     * @param mixed $m_args An array of arguments passed to the undefined method.
     * @throws E_USER_ERROR A PHP user error exception with a detailed message.
     * @see trigger_error() PHP's built-in function for triggering user-level errors.
     */
    public function __call(string $method, mixed $m_args) {

        // Trigger a user error with a descriptive message about the undefined method call.
        trigger_error('Call to undefined method ' . get_class($this) . '::' . $method . '()', E_USER_ERROR);
    }

    /**
     * Initializes custom handlers for the class.
     *
     * This protected method is called during object construction to set up any
     * custom handlers (e.g., event listeners, error handlers) specific to this
     * class or its derived classes. In the base class, this method is empty,
     * serving as a consistent extension point for subclasses to register their handlers.
     *
     * @return void No return value.
     */
    protected function _handlers(): void {

    }
}