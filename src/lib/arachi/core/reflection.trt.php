<?php
declare(strict_types=1);
namespace arachi\core\reflection;

/**
 * Reflection Capabilities Trait Implementations
 *
 * This trait provides concrete implementations for various reflection-based
 * functionalities within the Arachi framework. It enables dynamic inspection
 * of classes and objects, method invocation, and capability checking, which
 * are crucial for a flexible and extensible framework architecture.
 *
 * @package Arachi
 * @subpackage Core.Reflection
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use system;
use system\errors;
use system\summaries\summary;
use ReflectionClass;

trait implementations {

    /**
     * Retrieves the fully qualified class name (FQCN) of the current object.
     *
     * This method returns the complete class name, including its namespace,
     * prefixed with a backslash, which is standard for FQCNs in PHP.
     *
     * @return string The fully qualified class name with a leading backslash.
     */
    public function get_cls(): string {

        // Return the fully qualified class name of the current object.
        return '\\' . get_called_class();
    }

    /**
     * Retrieves the short class name of the current object.
     *
     * This method extracts the class name without its namespace, providing
     * a concise identifier for the class.
     *
     * @return string The short class name (e.g., 'MyClass' from 'Namespace\MyClass').
     */
    public function get_name(): string {

        // Split the FQCN by the namespace separator.
        $a_names = explode('\\', get_called_class());

        // Return the last element of the array, which is the short class name.
        return array_pop($a_names);
    }

    /**
     * Determines if the current object's class belongs to a local (non-framework) namespace.
     *
     * This method checks the top-level namespace of the current object's class.
     * If it's not 'arachi', it's considered a local class, and its top-level namespace is returned.
     *
     * @return bool|string The top-level namespace if the class is local, otherwise FALSE.
     */
    protected function _is_local(): bool|string {

        // Get the class name parts by splitting the FQCN.
       $a_path = explode('\\', get_class($this));
        // Check if the top-level namespace is not 'arachi'.
       if($a_path[0] != 'arachi') {
            // If not 'arachi', it's a local class; return its top-level namespace.
           return $a_path[0];
       }

        // If it's an 'arachi' class, it is not considered local in this context.
       return FALSE;
    }

    /*
    // The `arachi_get_domain` method (commented out) would typically extract the domain
    // or sub-namespace of a class based on predefined types (apps, capabilities, etc.).
    // It could return either a string representation of the domain or an array of domain parts.
    public function arachi_get_domain(
        array $h_params = [],
        array $h_args = [
            'want' => [
                'required' => TRUE,
                'default' => 'string',
                'a_values' => ['array', 'string']
            ]
        ]
    ) {

        $a_available_types = ['apps', 'capabilities', 'helpers', 'services', 'tasks'];

        $a_frags = explode('\\', get_called_class());

        $a_domains = [];
        $domain = NULL;
        foreach($a_frags as $frag) {
            if(!in_array($frag, $a_available_types)) {
                $a_domains[] = "$domain\\$frag";
            } else {
                break;
            }
        }

        if($h_params['want'] == 'array') {
            return $a_domains;
        }

        return empty($a_domains) ? NULL : end($a_domains);
    }

    // The `arachi_get_domain_path` method (commented out) would convert the domain
    // or sub-namespace of a class into a filesystem path, replacing namespace
    // separators with directory separators. This is useful for locating files
    // based on their logical structure.
    public function arachi_get_domain_path(
        array $h_params = [],
        array $h_args = [
            'want' => [
                'required' => TRUE,
                'default' => 'string',
                'a_values' => ['array', 'string']
            ]
        ]
    ) {

        $a_domains = $this->arachi_get_domain(['want' => 'array']);

        if($h_params['want'] == 'array') {
            $a_domain_paths = [];
            foreach($a_domains as $domain) {
                $a_domain_paths[] = str_replace('\\', '/', ltrim($domain, '\\'));
            }
            return $a_domain_paths;
        }

        return empty($a_domains) ? NULL : str_replace('\\', '/', ltrim(end($a_domains), '\\'));
    }

    // The `_arachi_get_type` method (commented out) would extract the specific type
    // of a component (e.g., 'controller', 'model') from its class name, after
    // accounting for its domain/namespace.
    protected function _arachi_get_type(
        array $h_params = [],
        array $h_args = []
    ) {

        $a_frags = explode('\\', get_called_class());
        $a_domains = $this->arachi_get_domain();
        $a_frags = array_diff_assoc($a_frags, $a_domains);

        return $a_frags[count($a_domains) + 1];
    }
    */

    /**
     * Converts the fully qualified class name to a filesystem path representation.
     *
     * This method replaces namespace separators (`\`) with directory separators (`/`)
     * to derive a path that can be used to locate the class file in a PSR-4 compliant
     * directory structure.
     *
     * @return string The filesystem path representation of the class.
     */
    public function get_path(): string {

        // Split the FQCN into its namespace parts.
        $a_namespaces = explode('\\', get_called_class());

        // Join the parts with a directory separator to form the file path.
        return implode('/', $a_namespaces);
    }

    /**
     * Checks if the object has a specific capability.
     *
     * This method determines if the current object (or any of its parent classes)
     * uses a specified capability trait. Capabilities in the Arachi framework are
     * typically implemented as traits within the `arachi\capabilities` namespace.
     *
     * @param string $capability The name of the capability to check for (e.g., 'http', 'persistable').
     * @return bool TRUE if the object has the capability, FALSE otherwise.
     */
    public function capable_of(
        string $capability,
    ): bool {

        // Get the class name of the current object.
        $cls = get_class($this);
        // Get all traits directly used by this class.
        $a_traits = class_uses($cls);
        // Iterate through parent classes to collect all inherited traits.
        while($cls = get_parent_class($cls)) {
            // Merge traits from parent classes with the current list.
            $a_traits = array_merge(class_uses($cls), $a_traits);
        }
        // Check if any of the collected traits match the specified capability pattern.
        if(!empty(preg_grep("/capabilities\\$capability$/", $a_traits))) {
            return TRUE;
        }

        // Return false if no matching capability trait is found.
        return FALSE;
    }

    /**
     * This commented-out method (`is_instantiable`) would typically check if a given class
     * can be instantiated. It would use PHP's Reflection API to determine if the class
     * is abstract, an interface, or has a private constructor, which would prevent instantiation.
     */
    /*
    public function is_instantiable(
        array $h_params = [],
        array $h_args = [
            'cls' => [
                'required' => TRUE,
            ]
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $o_rfl = new ReflectionClass($h_params['cls']);

        return $o_rfl->IsInstantiable();
    }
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
     * @param array<string, mixed> $h_params An associative array of parameters to pass to the callback method.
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
    ): mixed {

        // Determine the target object on which the callback method will be invoked.
        // If no resource is specified, the callback is called on the current object ($this).
        $o_resource = empty($resource) ? $this : $this->get_resource_object(type: $resource);

        // Check if the method exists and is callable on the target object.
        if(method_exists($o_resource, $callback) and is_callable([$o_resource, $callback])) {
            // If summary mode is enabled, create a summary log entry for the callback invocation.
            if($b_summary) {
                system::write_summary(o_obj: $this, message: "Calling callback: $callback");
            }
            // Dynamically call the callback method with the provided parameters.
            $return = $o_resource->{$callback}($h_params);
            // Format the return value based on the 'return_as' parameter.
            if($return_as == 'array') {
                return [$return]; // Wrap the return value in an array.
            } elseif($return_as) {
                return [$return_as => $return]; // Return as an associative array with a custom key.
            } else {
                return $return; // Return the value as is.
            }
        }

        // If the callback method does not exist or is not callable and passive mode is enabled,
        // return the default value (`$m_return`) or TRUE.
        if($b_passive) {
            return $m_return ?? TRUE;
        }

        // If not in passive mode and the callback failed (or didn't exist), return a critical error.
        return errors\crit::create(message: "Cannot call callback '$callback'.");
    }
}