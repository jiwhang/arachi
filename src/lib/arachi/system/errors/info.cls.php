<?php
declare(strict_types=1);
namespace arachi\system\errors;

/**
 * Info Error Class for Arachi Framework
 *
 * This file defines the `info` class, which represents an informational message
 * within the Arachi framework's error handling system. It extends the base `errors`
 * class and provides specific functionality for handling messages at the INFO level.
 *
 * @package Arachi
 * @subpackage System.Errors
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;

/**
 * Info Class
 *
 * Represents an informational message. This class extends the base `errors` class
 * and is used to log and handle messages that provide general information about
 * the application's state or execution flow, without indicating a problem.
 */
class info
    extends errors {

    /**
     * Creates a new info instance.
     *
     * This constructor initializes an informational message with a given message string
     * and an optional code. It automatically sets the error level to 'INFO' and
     * triggers the system's error handling mechanism for informational messages.
     *
     * @param string $message The informational message.
     * @param string|null $code An optional code associated with the info message.
     */
    public function __construct(
        string $message,
        ?string $code = NULL,
    ) {

        // Call the parent constructor, setting the error level to 'INFO'.
        parent::__construct(message: $message, level: 'INFO', code: $code);
        // Trigger the system's error handling mechanism for this info message.
        $this->_system_handle_error();
    }

    /**
     * Factory method for creating new info objects.
     *
     * This static method provides a convenient way to instantiate an `info` object,
     * leveraging the parent `_create_error` factory method to ensure consistency.
     *
     * @param string $message The informational message.
     * @param string|null $code An optional code associated with the info message.
     * @return errors\info A new `info` object.
     */
    public static function create(
        string $message,
        ?string $code = null
    ): errors\info {
        // Delegate to the parent's factory method, specifying 'info' as the level.
        return parent::_create_error('info', $message, $code);
    }

    /**
     * Handles the informational message.
     *
     * This method delegates the handling of the informational message to the
     * parent class's generic error handling mechanism, ensuring consistent
     * processing across all error levels.
     *
     * @return mixed The result of the parent's error handling process.
     */
    protected function _system_handle_error(): mixed {

        // Call the parent's error handling method.
        return parent::_system_handle_error();
    }
}
