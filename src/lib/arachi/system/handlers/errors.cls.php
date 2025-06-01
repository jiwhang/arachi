<?php
namespace arachi\system\handlers;

use arachi\system\handlers;

class errors
    extends handlers {

    function __construct(
        string $level,
        callable $f_handler,
        string $code = 'DEFAULT',
    ) {

        /*
        if(empty($h_params['f_handler']) or empty($h_params['level'])) {
            return new crit(message: 'Cannot set error handlers: Param \'level\' or \'f_handler\' is missing ');
        }
        */
        $code = strtoupper($code);
        self::$h_handlers[$level][$code] = $f_handler;
    }
}