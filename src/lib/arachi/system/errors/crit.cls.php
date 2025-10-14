<?php
declare(strict_types=1);
namespace arachi\system\errors;

/**
 * Critical Error class for Arachi framework
 *
 * Represents a critical error in the Arachi framework.
 * Extends the base errors class with critical error-specific functionality.
 * Critical errors terminate the application execution.
 *
 * @package Arachi
 * @subpackage System.Errors
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;

class crit
    extends errors {

    /**
     * Create critical error instance
     *
     * Creates a new critical error instance with the specified message and optional code.
     * Sets the error level to CRIT and automatically handles the error.
     * Critical errors terminate the application execution.
     *
     * @param string $message Critical error message
     * @param string|null $code Optional critical error code
     */
    public function __construct(
        string $message,
        ?string $code = NULL,
    ) {

        parent::__construct(message: $message, level: 'CRIT', code: $code);

        $this->_system_handle_error();
    }

    /**
     * Wrapper for the generic error factory.
     *
     * @param string $message The error message.
     * @param string|null $code Optional error code.
     * @return errors|null A new crit object, or null if creation fails.
     */
    public static function create(
        string $message,
        ?string $code = null
    ): errors\crit {
        return parent::_create_error('crit', $message, $code);
    }

    /**
     * Handle critical error
     *
     * Handles the critical error using the parent class's error handling mechanism.
     * Always terminates the application with exit code 1 after handling.
     *
     * @return never Never returns, always exits the application
     */
    protected function _system_handle_error(): never {

        parent::_system_handle_error();
        
        exit(1);
    }
}