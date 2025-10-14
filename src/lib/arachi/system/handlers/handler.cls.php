<?php
declare(strict_types=1);
namespace arachi\system\handlers;

use arachi\system\errors;
use arachi\system\handlers;

/**
 * Error Handler Class
 * 
 * Manages error handlers in the Arachi framework. This class extends the base
 * handlers class to provide functionality for registering and managing error
 * handler functions for different error levels. It maintains a static registry
 * of handler functions mapped to specific error levels for centralized error
 * handling throughout the application.
 * 
 * @package arachi
 * @subpackage system\handlers
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @see arachi\system\handlers
 */
class handler
    extends handlers {

    /**
     * Static registry of error handlers
     * 
     * Maps error levels to their corresponding handler functions.
     * This array is shared across all handler instances.
     * 
     * @var array<string, callable> Map of error levels to their handlers
     */
    protected static array $h_handlers = [];

    /**
     * Constructor for Error Handler
     * 
     * Creates a new handler instance and registers the specified error handler
     * function for the given error level. Validates that both the handler
     * function and error level are provided before registration.
     * 
     * @param array{
     *     f_handler: callable,
     *     level: string
     * } $h_params Parameters for handler creation containing the handler function and error level
     * @return void|crit Returns void on success or critical error if required parameters are missing
     */
    function __construct(
        array $h_params = [],
    ) {

        //Validate that both handler function and error level are provided
        if(empty($h_params['f_handler']) or empty($h_params['level'])) {
            return errors\crit::create(message: 'Cannot set error handlers: Param \'level\' or \'f_handler\' is missing ');
        }

        //Register the handler function for the specified error level
        self::$h_handlers[$h_params['level']] = $h_params['f_handler'];
    }
}