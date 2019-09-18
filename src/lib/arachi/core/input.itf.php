<?php
namespace arachi\core\input;

/*
 *
 */
interface obligations {

    /**
      *
      *
      *
      */
    public function get_input(
        array $h_params = [],
        array $h_args = [
            'input' => [],
            'a_inputs' => [],
        ]
    );

    /**
      *
      *
      *
      */
    public function set_input(
        array $h_params = [],
        array $h_args = [
            'input' => [],
            'value' => [],
            'h_inputs' => [],
        ]
    );

    /**
      *
      *
      *
      */
    public function merge_input(
        array $h_params = [],
        array $h_args = [
            'input' => [
                'required' => TRUE,
            ],
            'value' => [
                'required' => TRUE,
            ],
        ]
    );

}
