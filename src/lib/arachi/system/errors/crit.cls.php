<?php
declare(strict_types=1);
namespace arachi\system\errors;

/**
 * Critical Error Class for Arachi Framework
 *
 * This file defines the `crit` class, which represents a critical error
 * within the Arachi framework's error handling system. It extends the base `errors`
 * class and provides specialized functionality for handling errors that are
 * unrecoverable and necessitate the termination of application execution.
 *
 * @package Arachi
 * @subpackage System.Errors
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;

/**
 * Critical Error Class
 *
 * Represents a critical-level error. This class extends the base `errors` class
 * and is used for severe, unrecoverable errors that prevent the application
 * from continuing its normal operation. Such errors always lead to application termination.
 */
class crit
    extends errors {

    /**
     * Creates a new critical error instance.
     *
     * This constructor initializes a critical error message with a given message string
     * and an optional code. It automatically sets the error level to 'CRIT' and
     * triggers the system's error handling mechanism for critical errors, which
     * ultimately leads to application termination.
     *
     * @param string $message The critical error message.
     * @param string|null $code An optional code associated with the critical error.
     */
    public function __construct(
        string $message,
        ?string $code = NULL,
    ) {

        // Call the parent constructor, setting the error level to 'CRIT'.
        parent::__construct(message: $message, level: 'CRIT', code: $code);

        // Trigger the system's error handling mechanism for this critical error.
        $this->_system_handle_error();
    }

    /**
     * Factory method for creating new critical error objects.
     *
     * This static method provides a convenient way to instantiate a `crit` object,
     * leveraging the parent `_create_error` factory method to ensure consistency.
     *
     * @param string $message The critical error message.
     * @param string|null $code Optional error code.
     * @return errors\crit A new `crit` object.
     */
    public static function create(
        string $message,
        ?string $code = null
    ): errors\crit {
        // Delegate to the parent's factory method, specifying 'crit' as the level.
        return parent::_create_error('crit', $message, $code);
    }

    /**
     * Handles the critical error and terminates application execution.
     *
     * This method first delegates the handling of the critical error to the
     * parent class's generic error handling mechanism. After the parent handling
     * is complete, it explicitly terminates the application with an exit code of 1,
     * signifying an abnormal termination due to a critical error.
     *
     * @return never This method does not return, as it always terminates the application.
     */
    protected function _system_handle_error(): never {

        // Call the parent's error handling method to process the critical error.
        parent::_system_handle_error();
        
        // Terminate the application with a non-zero exit code to indicate failure.
        exit(1);
    }
}
