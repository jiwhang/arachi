<?php
namespace arachi\core\meta;

/*
 *
 */
interface obligations {

    /**
      *
      *
      *
      */
    public function get_meta(
        array $h_params = [],
        array $h_args = [
            'meta' => [],
            'a_meta' => [],
            'h_meta' => [],
        ]
    );

    /**
      *
      *
      *
      */
    public function set_meta(
        array $h_params = [],
        array $h_args = [
            'meta' => [],
            'value' => [],
            'h_meta' => [],
        ]
    );

    /**
      *
      *
      *
      */
    public function append_meta(
        array $h_params = [],
        array $h_args = [
            'meta' => [
                'required' => TRUE,
            ],
            'value' => [
                'required' => TRUE,
            ],
        ]
    );
}
