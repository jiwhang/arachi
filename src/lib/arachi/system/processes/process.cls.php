<?php
declare(strict_types=1);
namespace arachi\system\processes;

/**
 * Process Management Class for Arachi Framework
 *
 * This file defines the `process` class, which is responsible for managing
 * process instances within the Arachi framework. It provides a mechanism
 * to register and track different types of processes, allowing for centralized
 * management and retrieval of active process objects.
 *
 * @package Arachi
 * @subpackage System.Processes
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\processes;

/**
 * Process Class
 *
 * This class extends the base `processes` class and provides the concrete
 * implementation for managing individual process instances. It allows for
 * the registration of a process object under a specific type, making it
 * accessible throughout the system.
 */
class process
    extends processes {

    /**
     * Initializes a new process instance and optionally registers it.
     *
     * The constructor allows for the immediate registration of a process object
     * into the static process registry. If both a type and a process object are
     * provided, the object is stored for later retrieval by its type identifier.
     *
     * @param string|null $type The type identifier for the process (e.g., 'http_request', 'background_job').
     * @param object|null $o_process The actual process object to register.
     * @return void
     */
    function __construct(
        ?string $type = NULL,
        ?object $o_process = NULL,
    ) {

        // If both a process object and a type are provided, register the process.
        if($o_process and $type) {
            self::$ho_processes[$type] = $o_process; // Store the process object in the static registry.
        }
    }
}