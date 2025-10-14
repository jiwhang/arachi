<?php
declare(strict_types=1);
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
     * Sets the error level to NOTICE and automatically handles the notice.
     *
     * @param string $message Notice message
     * @param string|null $code Optional notice code
     */
    public function __construct(
        string $message,
        ?string $code = NULL,
    ) {

        parent::__construct(message: $message, level: 'NOTICE', code: $code);
        $this->_system_handle_error();
    }

    /**
     * Wrapper for the generic error factory.
     *
     * @param string $message The error message.
     * @param string|null $code Optional error code.
     * @return errors A new notice object.
     */
    public static function create(
        string $message,
        ?string $code = null
    ): errors\notice {
        return parent::_create_error('notice', $message, $code);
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