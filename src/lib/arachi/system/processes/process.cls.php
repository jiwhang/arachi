<?php
namespace arachi\system\processes;

/*
 *
 */

use arachi\system\processes;

class process
    extends processes {

    function __construct(
        ?string $type = NULL,
        ?object $o_process = NULL,
    ) {

        if($o_process and $type) {
            self::$ho_system_processes[$type] = $o_process;
        }
    }
}