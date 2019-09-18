<?php
namespace arachi\core\output;

/*
 *
 */
interface obligations {

    /**
      *
      *
      *
      */
    public function get_output(
        array $h_params = [],
        array $h_args = [
            'output' => [],
            'a_outputs' => [],
        ]
    );

    /**
      *
      *
      *
      */
    public function set_output(
        array $h_params = [],
        array $h_args = [
            'output' => [],
            //'key' => [],
            'value' => [],
            'h_output' => [],
        ]
    );

    /**
      *
      *
      *
      */
    public function append_output(
        array $h_params = [],
        array $h_args = [
            'output' => [],
            'value' => [],
            'h_output' => [],
        ]
    );

    /**
      *
      *
      *
      */
    public function merge_output(
        array $h_params = [],
        array $h_args = [
            'output' => [
                'required' => TRUE,
            ],
            'value' => [
                'required' => TRUE,
            ],
        ]
    );
}
