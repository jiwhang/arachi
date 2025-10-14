<?php
declare(strict_types=1);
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

    /**
     * Initialize a new process
     *
     * Creates a new process instance and optionally registers it in the process registry.
     * If both a type and process object are provided, the process is stored in the
     * static process registry under the specified type.
     *
     * @param string|null $type Process type identifier
     * @param object|null $o_process Process object to register
     * @return void
     */
    function __construct(
        ?string $type = NULL,
        ?object $o_process = NULL,
    ) {

        if($o_process and $type) {
            self::$ho_processes[$type] = $o_process;
        }
    }
}
