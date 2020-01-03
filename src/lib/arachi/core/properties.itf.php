<?php
namespace arachi\core\properties;

/*
 *
 */
interface obligations {

    /**
      *
      *
      *
      */
    public function static_property_exists(
        array $h_params = [],
        array $h_args = [
            'property' => [],
            'a_properties' => [],
        ]
    ) : bool;

    /**
      *
      *
      *
      */
    public function property_exists(
        array $h_params = [],
        array $h_args = [
            'property' => [],
            'a_properties' => [],
        ]
    );

    /**
      *
      *
      *
      */
    public function create_property(
        array $h_params = [],
        array $h_args = [
            'property' => [],
            'value' => [],
            'h_properties' => [],
        ]
    );

    /**
      *
      *
      *
      */
    public function replace_property(
        array $h_params = [],
        array $h_args = [
            'property' => [],
            'value' => [],
            'h_properties' => [],
        ]
    );

    /**
      *
      *
      *
      */
    public function get_static_property(
        array $h_params = [],
        array $h_args = [
            'property' => [],
            'key' => [],
            'a_keys' => [],
            'a_properties' => [],
            'h_properties' => [],
            'b_static' => [
                'required' => TRUE,
                'default' => TRUE,
            ]
        ]
    );

    /**
      *
      *
      *
      */
    public function get_property(
        array $h_params = [],
        array $h_args = [
            'property' => [],
            'key' => [],
            'a_keys' => [],
            'a_properties' => [],
            'h_properties' => [],
            'b_static' => [
                'required' => TRUE,
                'default' => FALSE,
            ],
            'on_fail' => [],
        ]
    );

    /**
      *
      *
      *
      */
    public function set_static_property(
        array $h_params = [],
        array $h_args = [
            'property' => [],
            'key' => [],
            'value' => [],
            'h_values' => [],
            'a_properties' => [],
            'h_properties' => [],
            'b_static' => [
                'required' => TRUE,
                'default' => TRUE,
            ]
        ]
    );

    /**
      *
      *
      *
      */
    public function append_static_property(
        array $h_params = [],
        array $h_args = [
            'property' => [],
            'key' => [],
            'value' => [],
            'h_values' => [],
            'a_properties' => [],
            'h_properties' => [],
            'b_static' => [
                'required' => TRUE,
                'default' => TRUE,
            ],
            'operation' => [
                'required' => TRUE,
                'default' => 'append',
            ],
        ]
    );

    /**
      *
      *
      *
      */
    public function append_property(
        array $h_params = [],
        array $h_args = [
            'property' => [],
            'key' => [],
            'value' => [],
            'h_values' => [],
            'a_properties' => [],
            'h_properties' => [],
            'operation' => [
                'required' => TRUE,
                'default' => 'append',
            ],
        ]
    );

    /**
      *
      *
      *
      */
    public function set_property(
        array $h_params = [],
        array $h_args = [
            'property' => [],
            'key' => [],
            'value' => [],
            'h_values' => [],
            'a_properties' => [],
            'h_properties' => [],
            'b_static' => [
                'required' => TRUE,
                'default' => FALSE,
            ],
            'operation' => [
                'required' => TRUE,
                'default' => NULL, //[append | prepend] update / set is decided by value types types.
            ],
        ]
    );
}
