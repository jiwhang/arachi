<?php
namespace arachi\core\helper;

/*
 *
 */
interface obligations {

    /*
    public function arachi_create_slug(
        array $h_params = [],
        array $h_args = [
            'name' => [
                'required' => TRUE,
            ],
        ]
    );
    */

    /**
      *
      *
      *
      */
    public function get_object(
        array $h_params = [],
        array $h_args = [
            'cls' => [
                'required' => TRUE,
            ],
            'h_params' => [
                'required' => TRUE,
                'default' => [],
            ],
            'a_inherited_properties' => [
                'required' => TRUE,
                'default' => [],
            ],
        ]
    );
}
