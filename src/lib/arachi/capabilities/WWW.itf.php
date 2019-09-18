<?php
namespace arachi\capabilities\WWW;

/*
 *
 */
interface obligations {

    public function WWW_get_operation();
        
    public function WWW_set_operation(
        array $h_params = [],
        array $h_args = [
            'op' => [
                'required' => TRUE,
            ]
        ]
    );

    public function WWW_get_activity(
        array $h_params = [],
        array $h_args = [
            'op' => [
                'required' => TRUE,
            ]
        ]
    );

    public function WWW_set_activity(
        array $h_params = [],
        array $h_args = [
            'activity' => [
                'required' => TRUE,
            ]
        ]
    );
}
