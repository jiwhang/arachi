<?php
declare(strict_types=1);
namespace arachi\core\resources;

/**
 * Resource management trait for Arachi framework
 *
 * Provides resource handling functionality for the Arachi framework.
 * Includes methods for managing resources, including existence checking,
 * getting, and setting resources.
 * Supports resource types, names, and keys for organization.
 *
 * @package Arachi
 * @subpackage Core.Resources
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;
use arachi\system\errors\crit;
use arachi\system\processes\process;

trait implementations {

    /**
     * Resource storage array
     * 
     * Stores all resources organized by type, name, and optional key.
     * Each resource can have a class name and inherited properties.
     *
     * @var array<string, array<string, array{
     *   cls?: string,
     *   a_inherited_properties?: array<string, mixed>,
     *   [key: string]: mixed
     * }>> $h_arachi_resources
     */
    protected array $h_arachi_resources = [];

    /**
     * Check if a resource exists
     * 
     * Internal method to check if a resource exists in the resource storage.
     * Resources are identified by type, name, and optionally key.
     * 
     * This method checks the h_arachi_resources property for the existence of
     * the specified resource and returns TRUE if it exists, FALSE otherwise.
     *
     * @param string $type The resource type to check
     * @param string $name The resource name within the type (defaults to 'default')
     * @param string|null $key Optional key to check within the resource
     * @return bool TRUE if the resource exists, FALSE otherwise
     */
    protected function _exists_resource(
        string $type,
        string $name = 'default',
        ?string $key = NULL,
        //?string $message = NULL,
    ): bool {

        //Retrieve all resources from properties
        $h_resources = $this->get_property(property: 'h_arachi_resources');

        //Check for the existence of the resource type and name
        if(!isset($h_resources[$type][$name])) {
            return FALSE;
        }

        //If a key is provided, check for its existence as well
        if(!empty($key) and !isset($h_resources[$type][$name][$key])) {
            return FALSE;
        }

        //If all checks pass, the resource exists
        return TRUE;
    }

    /**
     * Get a resource from internal storage
     * 
     * Internal method to retrieve a resource from the h_arachi_resources property.
     * Resources are identified by type, name, and optionally key.
     * 
     * This method can either return a specific resource value (when key is provided)
     * or prepare to instantiate a new object of the resource class.
     *
     * @param string $type The resource type to retrieve
     * @param string $name The resource name within the type (defaults to 'default')
     * @param string|null $key Optional key to retrieve a specific value from the resource
     * @param string|null $message Optional error message if the resource doesn't exist
     * @return mixed The resource value, object, or an error object
     */
    protected function _get_resource(
        string $type,
        string $name = 'default',
        ?string $key = NULL,
        ?string $message = NULL
    ) {
        //Get all resources of a given type
        $h_resource = $this->get_property(property: 'h_arachi_resources', key: $type);

        //Check if the specific resource name exists within the type
        if(empty($h_resource = $h_resource[$name])) {
            //Return a critical error if the resource is not defined
            return new crit(message: "Resource type / name: $type / $name is not defined by the class: " . get_class($this));
        }

        //If a key is provided, return the specific value
        if(!empty($key)) {
            //Check if the key exists in the resource
            if(!array_key_exists($key, $h_resource)) {
                //Return a critical error if the key is not defined
               return  new crit(message: "Resource key: $key is not defined by the class: " . get_class($this));
            }
            //Return the value for the given key
            return $h_resource[$key];
        }

        //Check if the resource has a class definition
        if(empty($h_resource['cls'])) {
            //Return a critical error if 'cls' is not defined
            return new crit(message: 'Resource cls is not defined by the class: ' . get_class($this));
        }

        //Instantiate and return the resource object
        return $this->get_object(
            cls:  $h_resource['cls'],
            a_inherited_properties: $h_resource['a_inherited_properties'] ?? [],
           //b_creator: TRUE,
        );
    }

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
    ): object {

        $o_provider = NULL;
        //Determine the resource provider
        if($provider == 'self') {
            //Use the current object as the provider
            $o_provider = $this;
        } elseif(FALSE === ($o_provider = (new process())->get_process(type: $provider))) {
            //Attempt to get the provider from the process manager
            return new crit(message: "Cannot find provider '$provider'.");
        }

        //Get resources of the specified type from the provider
        $h_resource = $o_provider->get_property(property: 'h_arachi_resources', key: $type);
        //Check if the resource name exists
        if(empty($h_resource[$name])) {
            //Return a critical error if the resource name is not defined
            return new crit(message: "Resource type / name: $type /  $name is not defined by the class: " . get_class($o_provider));
        }
        $h_resource = $h_resource[$name];

        //If a key is provided, return the specific value for that key
        if(!empty($key)) {
            //Check if the key exists within the resource
            if(!array_key_exists($key, $h_resource)) {
                //Return a critical error if the key is not defined
               return  new crit(message: "Resource key: $key is not defined by the class: " . get_class($o_provider));
            }
            //Return the value associated with the key
            return $h_resource[$key];
        }

        //Ensure the resource has a class ('cls') defined for instantiation
        if(empty($h_resource['cls'])) {
            //Return a critical error if 'cls' is not defined
            return new crit(message: 'Resource cls is not defined by the class: ' . get_class($o_provider));
        }

        //Instantiate and return the resource object with parameters and properties
        return $this->get_object(
            cls:  $h_resource['cls'],
            h_params: $h_params ?? [],
            a_inherited_properties: $h_resource['a_inherited_properties'] ?? []
        );
    }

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
            return new crit(message: "Cannot find provider '{$h_params['provider']}.");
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

        return new crit(message: 'Failed to parse $h_params.');
    }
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
     * @param array<string, array{
     *   cls?: string,
     *   a_inherited_properties?: array<string, mixed>,
     *   [key: string]: mixed
     * }> $h_resources Associative array of resource names and values to set
     * @return bool|errors TRUE on success, error object on failure
     */
    public function set_resource(
        mixed $value = NULL,
        ?string $resource = NULL,
        array $resources = [],
    ): bool|errors {

        //Determine how to set the resource based on the number of arguments
        $argc = func_num_args();
        //Handle setting a single resource by key
        if($argc == 2 and $resource) {
            return $this->set_property(
                property: 'h_arachi_resources',
                value: $value,
                key: $resource,
            );
        }

        //Handle setting multiple resources from an array
        if($argc == 3 and $resources) {
            return $this->set_property(property: 'h_arachi_resources', h_values: $resources);
        }

        //Handle replacing all resources with a new value
        if($argc == 1) {
            return $this->set_property(property: 'h_arachi_resources', value: $value);
        }

        //Return a critical error if parameters are invalid
        return new crit(message: 'Failed to parse \'params\' for ' . get_called_class() . '::' . __METHOD__ . '()');
    }
}
