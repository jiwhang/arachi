<?php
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

    protected array $h_arachi_resources = [];

    /**
     * @param string $type
     * @param string $name
     * @param string|null $key
     * @return bool
     */
    protected function _exists_resource(
        string $type,
        string $name = 'default',
        ?string $key = NULL,
        //?string $message = NULL,
    ): bool {

        //Get h_resources
        $h_resources = $this->get_property(property: 'h_arachi_resources');

        //Resource exists?
        if(!isset($h_resources[$type][$name])) {
            return FALSE;
        }

        //Resource key exists?
        if(!empty($key) and !isset($h_resources[$type][$name][$key])) {
            return FALSE;
        }

        return TRUE;
    }

    /**
      *
      *
      *
      */
    protected function _get_resource(
        array $h_params = [],
        array $h_args = [
            'type' => [
                'required' => TRUE,
            ],
            'name' => [
                'required' => TRUE,
                'default' => 'default'
            ],
            'key' => [],
            'message' => [],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);


        $h_resource = $this->get_property(property: 'h_arachi_resources', key: $h_params['type']);

        if(empty($h_resource = $h_resource[$h_params['name']])) {
            return new crit(message: "Resource type / name: {$h_params['type']} /  {$h_params['name']} is not defined by the class: " . get_class($this));
        }

        if(!empty($h_params['key'])) {
            if(!array_key_exists($h_params['key'], $h_resource)) {
               return  new crit(message: "Resource key: {$h_params['key']} is not defined by the class: " . get_class($this));
            }
            return $h_resource[$h_params['key']];
        }

        if(empty($h_resource['cls'])) {
            return new crit(message: 'Resource cls is not defined by the class: ' . get_class($this));
        }

        return $this->get_object(
            cls:  $h_resource['cls'],
            a_inherited_properties: $h_resource['a_inherited_properties'] ?? [],
           //b_creator: TRUE,
        );
    }

    /**
     * @param string $type
     * @param string $name
     * @param string $provider
     * @param array $h_params
     * @param string|null $key
     * @param string|null $message
     * @return object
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
        if($provider == 'self') {
        //Set $this as the provider.
            $o_provider = $this;
        } elseif(FALSE === ($o_provider = (new process())->get_process(type: $provider))) {
        //Can we find the specfied input provider?
            return new crit(message: "Cannot find provider '$provider'.");
        }

        $h_resource = $o_provider->get_property(property: 'h_arachi_resources', key: $type);
        if(empty($h_resource[$name])) {
            return new crit(message: "Resource type / name: $type /  $name is not defined by the class: " . get_class($o_provider));
        }
        $h_resource = $h_resource[$name];

        if(!empty($key)) {
            if(!array_key_exists($key, $h_resource)) {
               return  new crit(message: "Resource key: $key is not defined by the class: " . get_class($o_provider));
            }
            return $h_resource[$key];
        }

        if(empty($h_resource['cls'])) {
            return new crit(message: 'Resource cls is not defined by the class: ' . get_class($o_provider));
        }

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
     * @param string|null $resource
     * @param mixed|null $value
     * @param array $h_resources
     * @return bool|errors
     */
    public function set_resource(
        mixed $value = NULL,
        ?string $resource = NULL,
        array $h_resources = [],
    ): bool|errors {

        $argc = func_num_args();
        if($argc == 2 and $resource) {
            return $this->set_property(
                property: 'h_arachi_resources',
                value: $value,
                key: $resource,
            );
        }

        if($argc == 3 and $h_resources) {
            return $this->set_property(property: 'h_arachi_resources', h_values: $h_resources);
        }

        if($argc == 1) {
            return $this->set_property(property: 'h_arachi_resources', value: $value);
        }

        return new crit(message: 'Failed to parse \'params\' for ' . get_called_class() . '::' . __METHOD__ . '()');
    }
}