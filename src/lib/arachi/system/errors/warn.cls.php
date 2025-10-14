<?php
declare(strict_types=1);
namespace arachi\system\errors;

/**
 * Warning Error Handler Class
 * 
 * Handles warning errors in the Arachi framework. This class extends the base
 * errors class to provide specialized handling for warning-level issues that
 * are non-critical but should be addressed. Warnings indicate potential problems
 * or deprecated usage that may cause issues in future versions.
 * 
 * @package arachi
 * @subpackage system\errors
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @see arachi\system\errors
 */

use arachi\system\errors;

class warn
    extends errors {

    /**
     * Constructor for Warning Error Handler
     * 
     * Initializes a new warning error handler instance with the specified
     * warning message and optional error code. The warning is processed
     * through the framework's error handling system.
     * 
     * @param string $message The warning message
     * @param string|null $code The warning code identifier
     */
    public function __construct(
        string $message,
        ?string $code = NULL,
    ) {

        parent::__construct(message: $message, level: 'WARN', code: $code);
        $this->_system_handle_error();
    }

    /**
     * Wrapper for the generic error factory.
     *
     * @param string $message The error message.
     * @param string|null $code Optional error code.
     * @return errors A new warn object.
     */
    public static function create(
        string $message,
        ?string $code = null
    ): errors\warn {

        return parent::_create_error('warn', $message, $code);
    }

    /**
     * System Error Handler Method
     * 
     * Delegates warning handling to the parent class's system error handler.
     * This method is called automatically during construction to process
     * the warning through the framework's error handling system.
     * 
     * @return mixed The result of the parent's error handling process
     */
    protected function _system_handle_error(): mixed {

        return parent::_system_handle_error();
    }
}