<?php
namespace arachi\system\handlers;

/*
 *
 */

use arachi\system\errors\crit;
use arachi\system\handlers;

class handler
    extends handlers {

    /**
     * @var array<string, callable> Map of error levels to their handlers
     */
    protected static array $h_handlers = [];

    /**
     * Create handler instance
     *
     * Creates a new handler instance with the specified parameters.
     * Registers the handler function in the static handlers array.
     *
     * @param array{
     *     f_handler: callable,
     *     level: string
     * } $h_params Parameters for handler creation
     * @return void|crit Returns void on success or critical error if required parameters are missing
     */
    function __construct(
        array $h_params = [],
    ) {

        if(empty($h_params['f_handler']) or empty($h_params['level'])) {
            return new crit(message: 'Cannot set error handlers: Param \'level\' or \'f_handler\' is missing ');
        }

        self::$h_handlers[$h_params['level']] = $h_params['f_handler'];
    }
}