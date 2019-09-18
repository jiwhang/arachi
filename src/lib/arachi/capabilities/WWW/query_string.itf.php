<?php
namespace arachi\capabilities\WWW\query_string;

/*
 *
 */
interface obligations {

    public function WWW_get_query_string(
        array $h_params = [],
        array $h_args = []   
    );

    public function WWW_set_query_string(
        array $h_params = [],
        array $h_args = [
            'h_query_strings' => [
                'required' => TRUE,
            ]
        ]
    );

    public  function WWW_merge_query_string(
        array $h_params = [],
        array $h_args = [
            'h_query_strings' => [
                'required' => TRUE,
            ]
        ]
    );

    public function WWW_validate_query_string(
        array $h_params = [],
        array $h_args = [
            'op' => [
                'required' => true,
            ],
            'activity' => [
                'required' => true,
            ],
        ]
    );

    public function WWW_load_query_string(
        array $h_params = [],
        array $h_args = [
            'op' => [
                'required' => true,
            ],
            'activity' => [
                'required' => true,
            ],
        ]
    );
}
