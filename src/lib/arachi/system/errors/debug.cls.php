<?php
declare(strict_types=1);
namespace arachi\system\errors;

/**
 * Debug Error Class for Arachi Framework
 *
 * This file defines the `debug` class, which represents a debug-level message
 * within the Arachi framework's error handling system. It extends the base `errors`
 * class and provides specific functionality for handling messages at the DEBUG level.
 *
 * @package Arachi
 * @subpackage System.Errors
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;

/**
 * Debug Class
 *
 * Represents a debug-level message. This class extends the base `errors` class
 * and is used to log and handle messages that provide detailed information for
 * debugging purposes, typically not shown to end-users in production environments.
 */
class debug
    extends errors {

    /**
     * Creates a new debug instance.
     *
     * This constructor initializes a debug message with a given message string
     * and an optional code. It automatically sets the error level to 'DEBUG' and
     * triggers the system's error handling mechanism for debug messages.
     *
     * @param string $message The debug message.
     * @param string|null $code An optional code associated with the debug message.
     */
    public function __construct(
        string $message,
        ?string $code = NULL,
    ) {

        // Call the parent constructor, setting the error level to 'DEBUG'.
        parent::__construct(message: $message, level: 'DEBUG', code: $code);

        // Trigger the system's error handling mechanism for this debug message.
        $this->_system_handle_error();
    }

    /**
     * Factory method for creating new debug objects.
     *
     * This static method provides a convenient way to instantiate a `debug` object,
     * leveraging the parent `_create_error` factory method to ensure consistency.
     *
     * @param string $message The debug message.
     * @param string|null $code Optional error code.
     * @return errors\debug A new `debug` object.
     */
    public static function create(
        string $message,
        ?string $code = null
    ): errors\debug {
        // Delegate to the parent's factory method, specifying 'debug' as the level.
        return parent::_create_error('debug', $message, $code);
    }

    /**
     * Handles the debug message.
     *
     * This method delegates the handling of the debug message to the
     * parent class's generic error handling mechanism, ensuring consistent
     * processing across all error levels.
     *
     * @return mixed The result of the parent's error handling process.
     */
    protected function _system_handle_error(): mixed {

        // Call the parent's error handling method to process the debug message.
        return parent::_system_handle_error();
    }
}
