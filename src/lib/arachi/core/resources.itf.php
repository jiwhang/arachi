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
     * Get resource object
     *
     * Retrieves a resource object of the specified type and name.
     * Supports custom providers and parameter customization.
     *
     * @param string $type Resource type
     * @param string $name Resource name (default: 'default')
     * @param string $provider Resource provider (default: 'resource_provider')
     * @param array $h_params Additional parameters for the resource
     * @param string|null $key Optional key for the resource
     * @param string|null $message Optional message for the resource
     * @return object Resource object instance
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
     * Set resource value
     *
     * Sets a value for the specified resource.
     * Returns TRUE on success or an error object if setting fails.
     *
     * @param mixed|null $value Value to set for the resource
     * @param array $h_resources Additional resource parameters
     * @return bool|errors TRUE on success or error object on failure
     */
    public function set_resource(
        mixed $value = NULL,
        ?string $resource = NULL,
        array $h_resources = [],
    ): bool|errors;
}