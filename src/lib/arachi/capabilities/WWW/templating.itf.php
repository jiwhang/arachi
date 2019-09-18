<?php
namespace arachi\capabilities\WWW\templating;

/*
 *
 */
interface obligations {

    
    public function WWW_validate_tpl();

    public function WWW_translate_tpl();

    public function WWW_get_tpl_files(
        array $h_params = [],
        array $h_args = [
            'type' => [
                'required' => TRUE,
            ],
            'name' => [],
            'op' => []
        ]
    );

    public function WWW_get_tpl_content(
        array $h_params = [],
        array $h_args = [
            'op' => [
                'required' => TRUE,
            ],
            'activity' => [
                'required' => TRUE,
            ],
            'a_tpl_files' => [
                'required' => TRUE,
            ],
            'h_tpls' => [
                'required' => TRUE,
            ]
        ]
    );
}
