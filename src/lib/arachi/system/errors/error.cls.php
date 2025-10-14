<?php
declare(strict_types=1);
namespace arachi\system\errors;

/**
 * Error class for Arachi framework
 *
 * Represents a standard error in the Arachi framework.
 * Extends the base errors class with error-specific functionality.
 *
 * @package Arachi
 * @subpackage System.Errors
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors as arachi_errors;

class error
    extends arachi_errors {

    /**
     * Create error instance
     *
     * Creates a new error instance with the specified message and optional code.
     * Automatically handles the error through the parent class.
     *
     * @param string $message Error message
     * @param string|null $code Optional error code
     */
    public function __construct(
        string $message,
        ?string $code = NULL,
    ) {

        parent::__construct(message: $message, level: 'ERROR', code: $code);

        $this->_system_handle_error();
    }

    /**
     * Wrapper for the generic error factory.
     *
     * @param string $message The error message.
     * @param string|null $code Optional error code.
     * @return errors A new error object.
     */
    public static function create(
        string $message,
        ?string $code = null
    ): arachi_errors\error {

        return parent::_create_error('error', $message, $code);
    }

    /**
     * Handle error
     *
     * Handles the error using the parent class's error handling mechanism.
     *
     * @return mixed Result of error handling
     */
    protected function _system_handle_error(): mixed {

        return parent::_system_handle_error();
    }
}