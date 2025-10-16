<?php
declare(strict_types=1);
namespace arachi\core\resources;

/**
 * Resource Management Trait Implementations
 *
 * This trait provides concrete implementations for managing various resources
 * within the Arachi framework. It offers methods for checking resource existence,
 * retrieving resource values or objects, and setting resource configurations.
 * Resources are organized hierarchically by type, name, and optional keys,
 * supporting flexible and dynamic resource management.
 *
 * @package Arachi
 * @subpackage Core.Resources
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use system;
use system\errors;
use system\errors\crit;
use system\processes\process;

trait implementations {

    /**
     * @var array<string, array<string, array{
     *   cls?: string,
     *   a_inherited_properties?: array<string, mixed>,
     *   [key: string]: mixed
     * }>> Stores all resources, organized by type, name, and optional key.
     *                               Each resource can specify a class name (`cls`) for instantiation
     *                               and a list of properties to inherit (`a_inherited_properties`).
     */
    protected array $h_arachi_resources = [];

    /**
     * Internal method to check if a resource exists in the resource storage.
     *
     * Resources are identified by their type, name, and an optional key.
     * This method efficiently verifies the presence of a resource without retrieving its value.
     *
     * @param string $type The resource type to check (e.g., 'database', 'helper').
     * @param string $name The resource name within the type (e.g., 'default', 'main_db'). Defaults to 'default'.
     * @param string|null $key An optional key to check within the resource's configuration.
     * @return bool TRUE if the resource (or specific key within it) exists, FALSE otherwise.
     */
    protected function _exists_resource(
        string $type,
        string $name = 'default',
        ?string $key = NULL,
    ): bool {

        // Retrieve all resources from the object's properties.
        $h_resources = $this->get_property(property: 'h_arachi_resources');

        // Check for the existence of the resource type and name.
        if(!isset($h_resources[$type][$name])) {
            return FALSE;
        }

        // If a key is provided, check for its existence within the resource's configuration.
        if(!empty($key) and !isset($h_resources[$type][$name][$key])) {
            return FALSE;
        }

        // If all checks pass, the resource (or specific key) exists.
        return TRUE;
    }

    /**
     * Internal method to retrieve a resource from the internal storage.
     *
     * This method fetches a resource's configuration or prepares to instantiate
     * a new object based on the resource's definition. It handles error conditions
     * if the resource or a specific key within it is not defined.
     *
     * @param string $type The resource type to retrieve.
     * @param string $name The resource name within the type. Defaults to 'default'.
     * @param string|null $key An optional key to retrieve a specific value from the resource's configuration.
     * @param string|null $message An optional error message to use if the resource doesn't exist.
     * @return mixed The resource value, an object instance of the resource, or a critical error object.
     */
    protected function _get_resource(
        string $type,
        string $name = 'default',
        ?string $key = NULL,
        ?string $message = NULL
    ) {
        // Get all resources of a given type from the object's properties.
        $h_resource = $this->get_property(property: 'h_arachi_resources', key: $type);

        // Check if the specific resource name exists within the type.
        if(empty($h_resource = $h_resource[$name])) {
            // Return a critical error if the resource is not defined.
            return crit::create(message: "Resource type / name: $type / $name is not defined by the class: " . get_class($this));
        }

        // If a key is provided, return the specific value associated with that key.
        if(!empty($key)) {
            // Check if the key exists in the resource's configuration.
            if(!array_key_exists($key, $h_resource)) {
                // Return a critical error if the key is not defined.
               return  crit::create(message: "Resource key: $key is not defined by the class: " . get_class($this));
            }
            // Return the value for the given key.
            return $h_resource[$key];
        }

        // Check if the resource has a class definition (`cls`) for instantiation.
        if(empty($h_resource['cls'])) {
            // Return a critical error if 'cls' is not defined, as it's needed to create an object.
            return crit::create(message: 'Resource cls is not defined by the class: ' . get_class($this));
        }

        // Instantiate and return the resource object, inheriting specified properties.
        return $this->get_object(
            cls:  $h_resource['cls'],
            a_inherited_properties: $h_resource['a_inherited_properties'] ?? [],
           //b_creator: TRUE, // This commented-out line suggests a potential flag for object creation.
        );
    }

    /**
     * Retrieves a resource object from the specified provider.
     *
     * This method is a high-level interface for accessing resources. It can fetch
     * resources from the current object (`self`) or from other registered process
     * providers. It supports retrieving specific resource values or instantiating
     * resource objects based on their configuration.
     *
     * @param string $type The resource type to retrieve (e.g., 'database', 'helper').
     * @param string $name The resource name within the type (e.g., 'default', 'main_db'). Defaults to 'default'.
     * @param string $provider The provider to get the resource from (e.g., 'self', 'resource_provider'). Defaults to 'resource_provider'.
     * @param array<string, mixed> $h_params Parameters to pass to the resource object constructor during instantiation.
     * @param string|null $key An optional key to retrieve a specific value from the resource's configuration.
     * @param string|null $message An optional error message to use if the resource doesn't exist.
     * @return object The resource object or a specific resource value, or a critical error object on failure.
     */
    public function get_resource_object(
        string $type,
        string $name = 'default',
        string $provider = 'resource_provider',
        array $h_params = [],
        ?string $key = NULL,
        ?string $message = NULL,
    ): object {

        $o_provider = NULL;
        // Determine the resource provider object.
        if($provider == 'self') {
            // If 'self' is specified, the current object is the provider.
            $o_provider = $this;
        } elseif(FALSE === ($o_provider = system::get_registered(type: 'process', name: $provider))) {
            // Otherwise, attempt to get the provider from the process manager.
            return crit::create(message: "Cannot find provider '$provider'.");
        }

        // Get resources of the specified type from the provider.
        $h_resource = $o_provider->get_property(property: 'h_arachi_resources', key: $type);
        // Check if the resource name exists within the type.
        if(empty($h_resource[$name])) {
            // Return a critical error if the resource name is not defined.
            return crit::create(message: "Resource type / name: $type /  $name is not defined by the class: " . get_class($o_provider));
        }
        $h_resource = $h_resource[$name];

        // If a key is provided, return the specific value for that key.
        if(!empty($key)) {
            // Check if the key exists within the resource's configuration.
            if(!array_key_exists($key, $h_resource)) {
                // Return a critical error if the key is not defined.
               return  crit::create(message: "Resource key: $key is not defined by the class: " . get_class($o_provider));
            }
            // Return the value associated with the key.
            return $h_resource[$key];
        }

        // Ensure the resource has a class (`cls`) defined for instantiation.
        if(empty($h_resource['cls'])) {
            // Return a critical error if 'cls' is not defined, as it's needed to create an object.
            return crit::create(message: 'Resource cls is not defined by the class: ' . get_class($o_provider));
        }

        // Instantiate and return the resource object with constructor parameters and inherited properties.
        return $this->get_object(
            cls:  $h_resource['cls'],
            h_params: $h_params ?? [],
            a_inherited_properties: $h_resource['a_inherited_properties'] ?? []
        );
    }

    /**
     * This commented-out method (`get_resource`) would likely provide a more generic
     * way to retrieve resource configurations, potentially returning the raw configuration
     * array rather than an instantiated object or specific value. It would also handle
     * different ways of specifying the resource (single resource, list of resources).
     */
    /*
    public function get_resource(
        array $h_params = [],
        array $h_args = [
            'resource' => [],
            'a_resources' => [],
            'provider' => [
                'required' => TRUE,
                'default' => 'resource_provider',
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $o_provider = NULL;
        if($h_params['provider'] == 'self') {
        //Set $this as the provider.
            $o_provider = $this;
        } elseif(FALSE === ($o_provider = (new process())->system_get_process(['type' => $h_params['provider']]))) {
        //Can we find the specfied input provider?
            return crit::create(message: "Cannot find provider '{$h_params['provider']}.");
        }

        $argc = count($h_params) - 1;

        if($argc == 0) {
            return $o_provider->get_property(property: 'h_arachi_resources');
        }

        if($argc == 1 and !empty($h_params['resource'])) {
            return $o_provider->get_property(property: 'h_arachi_resources', key: $h_params['resource']);
        }

        if($argc == 1 and !empty($h_params['a_resources'])) {
            return $o_provider->get_property(property: 'h_arachi_resources', a_keys: $h_params['a_resources']);
        }

        return crit::create(message: 'Failed to parse $h_params.');
    }
    */
    /**
     * Sets resource data in the internal resource storage.
     *
     * This method provides flexible ways to store resource configurations: setting
     * a complete resource value, setting a specific named resource, or setting
     * multiple resources at once using an associative array. Resources are stored
     * hierarchically by type, name, and optionally key.
     *
     * @param mixed $value The value to set for the resource. This can be a full resource definition or a specific value.
     * @param string|null $resource The name of the resource to set. If NULL, `resources` must be provided.
     * @param array<string, array{
     *   cls?: string,
     *   a_inherited_properties?: array<string, mixed>,
     *   [key: string]: mixed
     * }> $resources An associative array of resource names and their full definitions to set.
     * @return bool|errors TRUE on success, or an error object on failure due to invalid parameters.
     */
    public function set_resource(
        mixed $value = NULL,
        ?string $resource = NULL,
        array $resources = [],
    ): bool|errors {

        // Determine how to set the resource based on the number of arguments provided.
        $argc = func_num_args();

        // Case 1: Handle setting a single resource by its key.
        if($argc == 2 and $resource) {
            return $this->set_property(
                property: 'h_arachi_resources',
                value: $value,
                key: $resource,
            );
        }

        // Case 2: Handle setting multiple resources from an associative array.
        if($argc == 3 and $resources) {
            return $this->set_property(property: 'h_arachi_resources', h_values: $resources);
        }

        // Case 3: Handle replacing all resources with a new value (e.g., a completely new set of resources).
        if($argc == 1) {
            return $this->set_property(property: 'h_arachi_resources', value: $value);
        }

        // If parameters are invalid or do not match expected patterns, return a critical error.
        return crit::create(message: 'Failed to parse \'params\' for ' . get_called_class() . '::' . __METHOD__ . '()');
    }
}
