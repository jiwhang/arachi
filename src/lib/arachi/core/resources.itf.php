<?php
namespace arachi\core\resources;

/*
 *
 */
interface obligations {

    /**
      *
      *
      *
      */
    public function get_resource_object(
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
    );

    /**
      *
      *
      *
      */
    public function get_resource(
        array $h_params = [],
        array $h_args = [
            'resource' => [],
            'a_resources' => [],
        ]
    );

    /**
      *
      *
      *
      */
    public function set_resource(
        array $h_params = [],
        array $h_args = [
            'resource' => [],
            'value' => [],
            'h_resources' => [],
        ]
    );
}
