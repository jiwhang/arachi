<?php
namespace arachi\core\resources;

/**
 * Resources Interface for Arachi Framework
 *
 * This file defines the `contracts` interface for resource management within
 * the Arachi framework. It specifies the methods that any class implementing
 * resource management capabilities must provide, ensuring a consistent API
 * for interacting with application resources.
 *
 * @package Arachi
 * @subpackage Core.Resources
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;

/**
 * Resource Management Contracts Interface
 *
 * This interface defines the contract for classes that manage application resources.
 * Implementations must provide methods for retrieving and setting resource objects
 * or their configurations, ensuring a standardized approach to resource access.
 */
interface contracts {

    /**
     * Retrieves a resource object from the specified provider.
     *
     * This method is responsible for fetching a resource, either by returning a
     * specific value from its configuration or by instantiating a new object
     * based on the resource's class definition. It supports passing parameters
     * to the constructor and inheriting properties.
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
    ): object;

    /**
     * This commented-out method (`get_resource`) would typically define a contract
     * for a more generic resource retrieval method, potentially returning the raw
     * configuration array rather than an instantiated object or specific value.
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
     * Sets resource data in the resource storage.
     *
     * This method defines the contract for storing resource configurations.
     * Implementations must provide ways to set a complete resource value,
     * a specific named resource, or multiple resources at once using an associative array.
     *
     * @param mixed $value The value to set for the resource. This can be a full resource definition or a specific value.
     * @param string|null $resource The name of the resource to set. If NULL, `resources` must be provided.
     * @param array<string, array{
     *   cls?: string,
     *   a_inherited_properties?: array<string, mixed>,
     *   [key: string]: mixed
     * }> $resources An associative array of resource names and their full definitions to set.
     * @return bool|errors TRUE on success, or an error object on failure.
     */
    public function set_resource(
        mixed $value = NULL,
        ?string $resource = NULL,
        array $resources = [],
    ): bool|errors;
}