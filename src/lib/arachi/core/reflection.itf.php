<?php
namespace arachi\core\reflection;

/**
 * Reflection Interface for Arachi Framework
 *
 * This file defines the `contracts` interface for reflection capabilities within
 * the Arachi framework. It specifies the methods that any class implementing
 * reflection functionality must provide, ensuring a consistent API for introspecting
 * and managing class and object information at runtime.
 *
 * @package Arachi
 * @subpackage Core.Reflection
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

/**
 * Reflection Contracts Interface
 *
 * This interface defines the contract for classes that provide reflection-based
 * functionalities. Implementations must provide methods for retrieving class names,
 * filesystem paths, checking capabilities, and dynamically calling methods.
 */
interface contracts {

    /**
     * Retrieves the fully qualified class name (FQCN) of the current object.
     *
     * @return string The fully qualified class name with a leading backslash.
     */
    public function get_cls(): string;

    /**
     * Retrieves the short class name of the current object.
     *
     * @return string The short class name (without namespace).
     */
    public function get_name(): string;

    /**
     * Converts the fully qualified class name to a filesystem path representation.
     *
     * @return string The filesystem path representation of the class.
     */
    public function get_path(): string;

    /**
     * Checks if the object has a specific capability.
     *
     * This method determines if the current object (or any of its parent classes)
     * uses a specified capability trait. Capabilities in the Arachi framework are
     * typically implemented as traits within the `arachi\capabilities` namespace.
     *
     * @param string $capability The name of the capability to check for.
     * @return bool TRUE if the object has the capability, FALSE otherwise.
     */
    public function capable_of(
        string $capability,
    ): bool;

    /**
     * This commented-out method (`is_instantiable`) would typically define a contract
     * for checking if a given class can be instantiated. It would use PHP's Reflection API
     * to determine if the class is abstract, an interface, or has a private constructor.
     */
    /*
    public function is_instantiable(
        array $h_params = [],
        array $h_args = [
            'cls' => [
                'required' => TRUE,
            ],
        ]
    )
    */

    /**
     * Dynamically invokes a callback method on this object or a specified resource object.
     *
     * This method provides a flexible way to call methods at runtime, supporting
     * parameter passing, custom return value formatting, and error handling.
     * It's a core component for dynamic behavior and extensibility within the framework.
     *
     * @param string $callback The name of the method to call.
     * @param string|null $resource The resource type to get the object from. If NULL, the callback is called on the current object.
     * @param array<string, mixed> $h_params An associative array of parameters to pass to the callback.
     * @param string|null $return_as Specifies how the return value should be formatted: NULL (as is), 'array' (wrapped in an array), or a custom key name.
     * @param mixed $m_return The default return value if the callback doesn't exist and `$b_passive` is TRUE.
     * @param bool $b_passive If TRUE, the method will return `$m_return` instead of throwing an error if the callback does not exist.
     * @param bool $b_summary If TRUE, a summary log entry will be created with information about the callback invocation.
     * @return mixed The return value from the callback, formatted according to `$return_as`, or an error object if the callback fails or is not found (and not in passive mode).
     */
    public function call_callback(
        string $callback,
        ?string $resource = NULL,
        array $h_params = [],
        ?string $return_as = NULL,
        mixed $m_return = [],
        bool $b_passive = FALSE,
        bool $b_summary = FALSE,
    ): mixed;
}
