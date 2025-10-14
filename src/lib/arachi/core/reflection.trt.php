<?php
declare(strict_types=1);
namespace arachi\core\reflection;

/**
 * Reflection capabilities trait for Arachi framework
 *
 * Provides reflection functionality for the Arachi framework.
 * Includes methods for class inspection, method calling, and capability checking.
 * Enables runtime type inspection and dynamic method invocation.
 *
 * @package Arachi
 * @subpackage Core.Reflection
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors\crit;
use arachi\system\summaries\summary;

trait implementations {

    /**
     * Get the fully qualified class name
     * 
     * Returns the fully qualified class name (FQCN) of the current object,
     * including the namespace, prefixed with a backslash.
     *
     * @return string The fully qualified class name with leading backslash
     */
    public function get_cls(): string {

        //Return the fully qualified class name with a leading backslash
        return '\\' . get_called_class();
    }

    /**
     * Get the short class name
     * 
     * Returns the short name of the class (without namespace).
     * This is the last part of the fully qualified class name.
     *
     * @return string The short class name
     */
    public function get_name(): string {

        //Split the FQCN by backslashes
        $a_names = explode('\\', get_called_class());

        //Return the last element, which is the short name
        return array_pop($a_names);
    }

    /**
      *
      *
      *
      */
    protected function _is_local(): bool|string {

        //Get the class name parts
       $a_path = explode('\\', get_class($this));
        //Check if the top-level namespace is 'arachi'
       if($a_path[0] != 'arachi') {
            //If not, it's a local class; return the top-level namespace
           return $a_path[0];
       }

        //If it's an 'arachi' class, it's not local
       return FALSE;
    }

    /*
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
     * Get the filesystem path representation of the class
     * 
     * Converts the fully qualified class name to a filesystem path
     * by replacing namespace separators (\) with directory separators (/).
     * Useful for locating class files in a PSR-4 compliant directory structure.
     *
     * @return string The filesystem path representation of the class
     */
    public function get_path(): string {

        //Split the FQCN into namespace parts
        $a_namespaces = explode('\\', get_called_class());

        //Join the parts with a directory separator
        return implode('/', $a_namespaces);
    }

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
    ): bool {

        //Get the class of the current object
        $cls = get_class($this);
        //Get all traits used by this class
        $a_traits = class_uses($cls);
        //Iterate through parent classes
        while($cls = get_parent_class($cls)) {
            //Merge parent traits with the current list
            $a_traits = array_merge(class_uses($cls), $a_traits);
        }
        //Check if any trait matches the capability pattern
        if(!empty(preg_grep("/capabilities\\\\$capability$/", $a_traits))) {
            return TRUE;
        }

        //Return false if no matching capability trait is found
        return FALSE;
    }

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
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $o_rfl = new ReflectionClass($h_params['cls']);

        return $o_rfl->IsInstantiable();
    }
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
    ): mixed {

        //Determine the target object for the callback
        $o_resource = empty($resource) ? $this : $this->get_resource_object(type: $resource);
        //Check if the method exists and is callable on the target object
        if(method_exists($o_resource, $callback) and is_callable([$o_resource, $callback])) {
            //If summary mode is enabled, create a summary log
            if($b_summary) {
                new summary(o_obj: $this, message: "Calling callback: $callback");
            }
            //Call the callback method with the provided parameters
            $return = $o_resource->{$callback}($h_params);
            //Format the return value based on the 'return_as' parameter
            if($return_as == 'array') {
                return [$return];
            } elseif($return_as) {
                return [$return_as => $return];
            } else {
                return $return;
            }
        }

        //If in passive mode, return the default value or TRUE
        if($b_passive) {
            return $m_return ?? TRUE;
        }

        //If not passive and callback failed, return a critical error
        return new crit(message: "Cannot call callback '$callback'.");
    }
}
