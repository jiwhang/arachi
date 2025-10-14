<?php
declare(strict_types=1);
namespace arachi\system\errors;

/**
 * Standard Error Class for Arachi Framework
 *
 * This file defines the `error` class, which represents a standard error
 * within the Arachi framework's error handling system. It extends the base `errors`
 * class and provides specific functionality for handling messages at the ERROR level.
 *
 * @package Arachi
 * @subpackage System.Errors
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors as arachi_errors;

/**
 * Error Class
 *
 * Represents a standard error. This class extends the base `errors` class
 * and is used to log and handle messages that indicate a problem that prevents
 * normal operation, but may not be immediately critical or fatal.
 */
class error
    extends arachi_errors {

    /**
     * Creates a new error instance.
     *
     * This constructor initializes an error message with a given message string
     * and an optional code. It automatically sets the error level to 'ERROR' and
     * triggers the system's error handling mechanism for errors.
     *
     * @param string $message The error message.
     * @param string|null $code An optional code associated with the error.
     */
    public function __construct(
        string $message,
        ?string $code = NULL,
    ) {

        // Call the parent constructor, setting the error level to 'ERROR'.
        parent::__construct(message: $message, level: 'ERROR', code: $code);

        // Trigger the system's error handling mechanism for this error.
        $this->_system_handle_error();
    }

    /**
     * Factory method for creating new error objects.
     *
     * This static method provides a convenient way to instantiate an `error` object,
     * leveraging the parent `_create_error` factory method to ensure consistency.
     *
     * @param string $message The error message.
     * @param string|null $code Optional error code.
     * @return arachi_errors\error A new `error` object.
     */
    public static function create(
        string $message,
        ?string $code = null
    ): arachi_errors\error {

        // Delegate to the parent's factory method, specifying 'error' as the level.
        return parent::_create_error('error', $message, $code);
    }

    /**
     * Handles the error message.
     *
     * This method delegates the handling of the error message to the
     * parent class's generic error handling mechanism, ensuring consistent
     * processing across all error levels.
     *
     * @return mixed The result of the parent's error handling process.
     */
    protected function _system_handle_error(): mixed {

        // Call the parent's error handling method to process the error.
        return parent::_system_handle_error();
    }
}
