<?php
namespace arachi\system\processes;

/*
 *
 */

use arachi\system\processes;

class process
    extends processes {

    function __construct(
        array $h_params = [],
        array $h_args = [
            'type' => [],
            'o_process' => []
        ]
    ) {

        if(!empty($h_params['o_process']) and !empty($h_params['type'])) {
            self::$ho_system_processes[$h_params['type']] = $h_params['o_process'];
        }
    }
}