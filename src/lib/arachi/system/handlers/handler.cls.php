<?php
namespace arachi\system\handlers;

/*
 *
 */

use arachi\system\errors\crit;
use arachi\system\handlers;

class handler
    extends handlers {

    function __construct(
        array $h_params = [],
    ) {

        if(empty($h_params['f_handler']) or empty($h_params['level'])) {
            return new crit(message: 'Cannot set error handlers: Param \'level\' or \'f_handler\' is missing ');
        }

        self::$h_handlers[$h_params['level']] = $h_params['f_handler'];
    }
}