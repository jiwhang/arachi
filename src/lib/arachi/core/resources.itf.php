<?php
namespace arachi\core\resources;

/*
 *
 */
use arachi\system\errors;

interface contracts {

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
     * @param string|null $resource
     * @param mixed|null $value
     * @param array $h_resources
     * @return bool|errors
     */
    public function set_resource(
        mixed $value = NULL,
        ?string $resource = NULL,
        array $h_resources = [],
    ): bool|errors;
}