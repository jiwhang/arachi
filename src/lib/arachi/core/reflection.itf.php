<?php
namespace arachi\core\reflection;

/*
 *
 */
interface obligations {

    /**
      *
      *
      *
      */
    public function capable_of(
        array $h_params = [],
        array $h_args = [
            'capability' => [
                'required' => TRUE,
            ]
        ]
    );

    /**
      *
      *
      *
      */
    public function is_instantiable(
        array $h_params = [],
        array $h_args = [
            'cls' => [
                'required' => TRUE,
            ]
        ]
    );

    /**
      *
      *
      *
      */
    public function call_callback(
        array $h_params = [],
        array $h_args = [
            'callback' => [
                'required' => TRUE, 
            ],
            'h_params' => [
                'default' => [],
            ],
            'm_return' => [],
            'b_passive' => [],
            'b_summary' => [],
        ]
    );
}
