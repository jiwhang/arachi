<?php
declare(strict_types=1);
namespace arachi\system\handlers;

use arachi\system\handlers;
use arachi\system\errors as arachi_errors;

class errors
    extends handlers {

    /**
     * @var array<string, array<string, callable>> Map of error levels to their handlers
     */
    protected static array $h_handlers = [];

    /**
     * Create error handler instance
     *
     * Creates a new error handler instance for a specific error level and code.
     * Registers the handler function in the static handlers array.
     *
     * @param string $level Error level to handle
     * @param callable $f_handler Handler function to call
     * @param string $code Optional error code, defaults to 'DEFAULT'
     */
    function __construct(
        string $level,
        callable $f_handler,
        string $code = 'DEFAULT',
    ) {

        /*
        if(empty($h_params['f_handler']) or empty($h_params['level'])) {
            return arachi_errors\crit::create(message: 'Cannot set error handlers: Param \'level\' or \'f_handler\' is missing ');
        }
        */
        $code = strtoupper($code);
        self::$h_handlers[$level][$code] = $f_handler;
    }
}