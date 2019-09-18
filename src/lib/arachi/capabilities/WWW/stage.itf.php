<?php
namespace arachi\capabilities\WWW\stage;

/*
 *
 */
interface obligations {

    public function WWW_goto_stage(
        array $h_params = [],
        array $h_args = [
            'activity' => [],
            'op' => [],
            'ah_messages' => [
                'required' => TRUE,
                'default' => [],
            ],
            'result' => [
                'required' => TRUE,
            ]
        ]
    );
}
