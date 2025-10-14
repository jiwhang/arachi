<?php
declare(strict_types=1);
namespace arachi\system\errors;

/**
 * Debug class for Arachi framework
 *
 * Represents a debug-level error in the Arachi framework.
 * Extends the base errors class with debug-specific functionality.
 *
 * @package Arachi
 * @subpackage System.Errors
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;

class debug
    extends errors {

    /**
     * Create debug instance
     *
     * Creates a new debug instance with the specified message and optional code.
     * Sets the error level to DEBUG and automatically handles the debug message.
     *
     * @param string $message Debug message
     * @param string|null $code Optional debug code
     */
    public function __construct(
        string $message,
        ?string $code = NULL,
    ) {

        parent::__construct(message: $message, level: 'DEBUG', code: $code);

        $this->_system_handle_error();
    }

    /**
     * Wrapper for the generic error factory.
     *
     * @param string $message The error message.
     * @param string|null $code Optional error code.
     * @return errors A new debug object.
     */
    public static function create(
        string $message,
        ?string $code = null
    ): errors\debug {
        return parent::_create_error('debug', $message, $code);
    }

    /**
     * Handle debug message
     *
     * Handles the debug message using the parent class's error handling mechanism.
     *
     * @return mixed Result of debug message handling
     */
    protected function _system_handle_error(): mixed {

        return parent::_system_handle_error();
    }
}