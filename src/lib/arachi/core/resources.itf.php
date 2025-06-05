<?php
namespace arachi\core\resources;

/**
 * Resources interface for Arachi framework
 *
 * Defines the contract for resource management in the Arachi framework.
 * Implementing classes must provide methods for managing and accessing resources.
 *
 * @package Arachi
 * @subpackage Core.Resources
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
use arachi\system\errors;

interface contracts {

    /**
     * Get a resource object
     * 
     * Retrieves a resource object from the specified provider. Resources are organized
     * by type, name, and optionally key. This method can either return a specific resource
     * value (when key is provided) or instantiate a new object of the resource class.
     * 
     * When instantiating an object, it uses the get_object method and passes any
     * additional parameters and inherited properties.
     *
     * @param string $type The resource type to retrieve
     * @param string $name The resource name within the type (defaults to 'default')
     * @param string $provider The provider to get the resource from (defaults to 'resource_provider')
     * @param array<string, mixed> $h_params Parameters to pass to the resource object constructor
     * @param string|null $key Optional key to retrieve a specific value from the resource
     * @param string|null $message Optional error message if the resource doesn't exist
     * @return object The resource object or a specific resource value
     */
    public function get_resource_object(
        string $type,
        string $name = 'default',
        string $provider = 'resource_provider',
        array $h_params = [],
        ?string $key = NULL,
        ?string $message = NULL,
    ): object;

    /**
      *
      *
      *
      */
    /*
    public function get_resource(
        array $h_params = [],
        array $h_args = [
            'resource' => [],
            'a_resources' => [],
        ]
    );
    */

    /**
     * Set resource data
     * 
     * Sets resource data in the resource storage. Can set a complete resource value,
     * set a specific named resource, or set multiple resources at once using an associative array.
     * 
     * Resources are stored in the h_arachi_resources property and are typically organized
     * in a hierarchical structure by type, name, and optionally key.
     *
     * @param mixed $value The value to set for the resource
     * @param string|null $resource The name of the resource to set
     * @param array<string, mixed> $h_resources Associative array of resource names and values to set
     * @return bool|errors TRUE on success, error object on failure
     */
    public function set_resource(
        mixed $value = NULL,
        ?string $resource = NULL,
        array $h_resources = [],
    ): bool|errors;
}
