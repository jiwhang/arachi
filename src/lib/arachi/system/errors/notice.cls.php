<?php
declare(strict_types=1);
namespace arachi\system\errors;

/**
 * Notice Error Class for Arachi Framework
 *
 * This file defines the `notice` class, which represents a notice-level error
 * within the Arachi framework's error handling system. It extends the base `errors`
 * class and provides specific functionality for handling messages at the NOTICE level.
 *
 * @package Arachi
 * @subpackage System.Errors
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;

/**
 * Notice Class
 *
 * Represents a notice-level error. This class extends the base `errors` class
 * and is used to log and handle messages that indicate potential problems or
 * unusual but not critical events during application execution.
 */
class notice
    extends errors {

    /**
     * Creates a new notice instance.
     *
     * This constructor initializes a notice message with a given message string
     * and an optional code. It automatically sets the error level to 'NOTICE' and
     * triggers the system's error handling mechanism for notices.
     *
     * @param string $message The notice message.
     * @param string|null $code An optional code associated with the notice.
     */
    public function __construct(
        string $message,
        ?string $code = NULL,
    ) {

        // Call the parent constructor, setting the error level to 'NOTICE'.
        parent::__construct(message: $message, level: 'NOTICE', code: $code);
        // Trigger the system's error handling mechanism for this notice.
        $this->_system_handle_error();
    }

    /**
     * Factory method for creating new notice objects.
     *
     * This static method provides a convenient way to instantiate a `notice` object,
     * leveraging the parent `_create_error` factory method to ensure consistency.
     *
     * @param string $message The notice message.
     * @param string|null $code Optional error code.
     * @return errors\notice A new `notice` object.
     */
    public static function create(
        string $message,
        ?string $code = null
    ): errors\notice {
        // Delegate to the parent's factory method, specifying 'notice' as the level.
        return parent::_create_error('notice', $message, $code);
    }

    /**
     * Handles the notice message.
     *
     * This method delegates the handling of the notice message to the
     * parent class's generic error handling mechanism, ensuring consistent
     * processing across all error levels.
     *
     * @return mixed The result of the parent's error handling process.
     */
    protected function _system_handle_error(): mixed {

        // Call the parent's error handling method to process the notice.
        return parent::_system_handle_error();
    }
}
