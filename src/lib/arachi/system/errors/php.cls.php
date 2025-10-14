<?php
declare(strict_types=1);
namespace arachi\system\errors;

use \arachi\system\errors;
/**
 * PHP Error Handler Class
 * 
 * Handles PHP errors in the Arachi framework. This class extends the base errors
 * class to provide specialized handling for PHP-generated errors including
 * warnings, notices, fatal errors, and user-defined errors. It maps PHP error
 * type codes to human-readable error type names and processes them through
 * the framework's error handling system.
 * 
 * @package arachi
 * @subpackage system\errors
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @see arachi\system\errors
 */
class php
    extends errors {

    /**
     * @var array<int, string> Map of PHP error type codes to their string representations
     */
    const H_PHP_ERROR_TYPES = [
        1 => 'ERROR',
        2 => 'WARNING',
        4 => 'PARSE',
        8 => 'NOTICE',
        16 => 'CORE_ERROR',
        32 => 'CORE_WARNING',
        64 => 'COMPILE_ERROR',
        128 => 'COMPILE_WARNING',
        256 => 'USER_ERROR',
        512 => 'USER_WARNING',
        1024 => 'USER_NOTICE',
        2048 => 'STRICT',
        4096 => 'RECOVERABLE_ERROR',
        8192 => 'DEPRECATED',
        16384 => 'USER_DEPRECATED',
    ];

    /**
     * Constructor for PHP Error Handler
     * 
     * Initializes a new PHP error handler instance with the specified error
     * message and optional error code. If a numeric error code is provided,
     * it will be converted to its corresponding string representation.
     * 
     * @param string $message The error message
     * @param string|null $code The error code (can be numeric or string)
     */
    public function __construct(
        string $message,
        ?string $code = NULL,
    ) {

        if(!empty($code) and !empty(self::H_PHP_ERROR_TYPES[$code])) {
            $code = self::H_PHP_ERROR_TYPES[$code];
        }

        parent::__construct(message: "$code:\n$message", level: 'PHP', code: $code);

        $this->_system_handle_error();
    }

    /**
     * Wrapper for the generic error factory.
     *
     * @param string $message The error message.
     * @param string|null $code Optional error code.
     * @return errors A new php object.
     */
    public static function create(
        string $message,
        ?string $code = null
    ): errors\php {

        return parent::_create_error('php', $message, $code);
    }

    /**
     * System Error Handler Method
     * 
     * Delegates error handling to the parent class's system error handler.
     * This method is called automatically during construction to process
     * the PHP error through the framework's error handling system.
     * 
     * @return mixed The result of the parent's error handling process
     */
    protected function _system_handle_error(): mixed {

        return parent::_system_handle_error();
    }
}