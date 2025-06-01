<?php
namespace arachi\system\processes;

/**
 * Process management class for Arachi framework
 *
 * Provides process management functionality for the Arachi framework.
 * Manages process instances and their types.
 * Used for handling different types of processes in the system.
 *
 * @package Arachi
 * @subpackage System.Processes
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\processes;

class process
    extends processes {

    function __construct(
        ?string $type = NULL,
        ?object $o_process = NULL,
    ) {

        if($o_process and $type) {
            self::$ho_processes[$type] = $o_process;
        }
    }
}