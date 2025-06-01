<?php
namespace arachi\system\errors;

/**
 * Warning class for Arachi framework
 *
 * Represents a warning in the Arachi framework.
 * Extends the base errors class with warning-specific functionality.
 * Used to indicate non-critical issues that should be addressed.
 *
 * @package Arachi
 * @subpackage System.Errors
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;

class warn
    extends errors {

    /**
     * @param string $message
     * @param string|null $code
     */
    public function __construct(
        string $message,
        ?string $code = NULL,
    ) {


        parent::__construct(message: $message, level: 'WARN', code: $code);
        $this->_system_handle_error();
    }

    /**
     * @return mixed
     */
    protected function _system_handle_error(): mixed {

        return parent::_system_handle_error();
    }
}