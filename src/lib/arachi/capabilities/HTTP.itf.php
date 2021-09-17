<?php
namespace arachi\capabilities\HTTP;

/*
 *
 */
interface contracts {

    public function HTTP_get_response_code();

    public function HTTP_get_header();

    public function HTTP_get_content();

    public function HTTP_get_scheme();

    public function HTTP_query_string_exists(
        array $h_params = [],
        array $h_args = [
            'method' => [
                'a_values' => ['get', 'post'],
            ],
            'query_string' => [
                'required' => TRUE,
            ],
        ]
    );

    public function HTTP_get_query_string();

    public function HTTP_load_query_string();

    public function HTTP_set_query_string(
        array $h_params = [],
        array $h_args = [
            'h_query_strings' => [
                'required' => TRUE,
            ]
        ]
    );

    public function HTTP_merge_query_string(
        array $h_params = [],
        array $h_args = [
            'h_query_strings' => [
                'required' => TRUE,
            ]
        ]
    );
}