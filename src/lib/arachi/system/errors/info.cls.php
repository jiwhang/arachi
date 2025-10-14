<?php
declare(strict_types=1);
namespace arachi\system\errors;

/**
 * Info class for Arachi framework
 *
 * Represents an informational message in the Arachi framework.
 * Extends the base errors class with info-specific functionality.
 *
 * @package Arachi
 * @subpackage System.Errors
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;

class info
    extends errors {

    /**
     * Create info instance
     *
     * Creates a new info instance with the specified message and optional code.
     * Sets the error level to INFO and automatically handles the info message.
     *
     * @param string $message Info message
     * @param string|null $code Optional info code
     */
    public function __construct(
        string $message,
        ?string $code = NULL,
    ) {

        parent::__construct(message: $message, level: 'INFO', code: $code);
        $this->_system_handle_error();
    }

    /**
     * Wrapper for the generic error factory.
     *
     * @param string $message The error message.
     * @param string|null $code Optional error code.
     * @return errors A new info object.
     */
    public static function create(
        string $message,
        ?string $code = null
    ): errors\info {
        return parent::_create_error('info', $message, $code);
    }

    /**
     * Handle info message
     *
     * Handles the info message using the parent class's error handling mechanism.
     *
     * @return mixed Result of info message handling
     */
    protected function _system_handle_error(): mixed {

        return parent::_system_handle_error();
    }
}