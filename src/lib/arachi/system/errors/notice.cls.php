<?php
namespace arachi\system\errors;

/**
 * Notice class for Arachi framework
 *
 * Represents a notice-level error in the Arachi framework.
 * Extends the base errors class with notice-specific functionality.
 *
 * @package Arachi
 * @subpackage System.Errors
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;

class notice
    extends errors {

    /**
     * Create notice instance
     *
     * Creates a new notice instance with the specified message and optional code.
     * Sets the error level to INFO and automatically handles the notice.
     *
     * @param string $message Notice message
     * @param string|null $code Optional notice code
     */
    public function __construct(
        string $message,
        ?string $code = NULL,
    ) {

        parent::__construct(message: $message, level: 'INFO', code: $code);
        $this->_system_handle_error();
    }

    /**
     * Handle notice
     *
     * Handles the notice using the parent class's error handling mechanism.
     *
     * @return mixed Result of notice handling
     */
    protected function _system_handle_error(): mixed {

        return parent::_system_handle_error();
    }
}