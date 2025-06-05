<?php
namespace arachi\core\reflection;

/**
 * Reflection interface for Arachi framework
 *
 * Defines the contract for reflection capabilities in the Arachi framework.
 * Implementing classes must provide methods for introspecting and managing class information.
 *
 * @package Arachi
 * @subpackage Core.Reflection
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
interface contracts {

    /**
     * Get the fully qualified class name
     * 
     * Returns the fully qualified class name (FQCN) of the current object,
     * including the namespace, prefixed with a backslash.
     *
     * @return string The fully qualified class name with leading backslash
     */
    public function get_cls(): string;

    /**
     * Get the short class name
     * 
     * Returns the short name of the class (without namespace).
     * This is the last part of the fully qualified class name.
     *
     * @return string The short class name
     */
    public function get_name(): string;

    /**
     * Get the filesystem path representation of the class
     * 
     * Converts the fully qualified class name to a filesystem path
     * by replacing namespace separators (\) with directory separators (/).
     * Useful for locating class files in a PSR-4 compliant directory structure.
     *
     * @return string The filesystem path representation of the class
     */
    public function get_path(): string;

    /**
     * Check if the object has a specific capability
     * 
     * Determines if this object has a specific capability by checking if it uses
     * the corresponding capability trait. This method checks both the current class
     * and all parent classes for the specified capability.
     * 
     * Capabilities in the Arachi framework are implemented as traits in the
     * arachi\capabilities namespace.
     *
     * @param string $capability The name of the capability to check for
     * @return bool TRUE if the object has the capability, FALSE otherwise
     */
    public function capable_of(
        string $capability,
    ): bool;

    /**
      *
      *
      *
      */
    /*
    public function is_instantiable(
        array $h_params = [],
        array $h_args = [
            'cls' => [
                'required' => TRUE,
            ]
        ]
    );
    */

    /**
     * Call a callback method dynamically
     * 
     * Invokes a method on this object or a specified resource object.
     * Provides flexible handling of return values and error conditions.
     * 
     * This method is a core part of the reflection system, enabling dynamic method
     * invocation with parameter passing and return value formatting.
     *
     * @param string $callback The name of the method to call
     * @param string|null $resource The resource type to get the object from, or null to use this object
     * @param array<string, mixed> $h_params Associative array of parameters to pass to the callback
     * @param string|null $return_as Format for the return value: null (as is), 'array' (wrapped in array), or custom key name
     * @param mixed $m_return Default return value if the callback doesn't exist and b_passive is true
     * @param bool $b_passive If true, return m_return instead of an error when the callback doesn't exist
     * @param bool $b_summary If true, create a summary object with information about the callback
     * @return mixed The return value from the callback, formatted according to return_as, or an error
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
