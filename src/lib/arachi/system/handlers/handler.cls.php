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
/**
 * Generic Handler Class
 *
 * This class extends the base `handlers` class and provides a concrete
 * implementation for registering and managing generic error handler functions.
 * It allows associating a callable function with a specific error level,
 * enabling custom responses to various error conditions.
 */
class handler
    extends handlers {

    /**
     * @var array<string, callable> A static map storing registered error handlers.
     *                               Handlers are indexed by error level (e.g., 'crit', 'warn').
     *                               This array is shared across all handler instances.
     */
    protected static array $h_handlers = [];

    /**
     * Constructor for the Error Handler.
     *
     * Creates a new handler instance and registers the specified error handler
     * function for the given error level. It performs validation to ensure
     * that both the handler function and the error level are provided.
     *
     * @param array{
     *     f_handler: callable,
     *     level: string
     * } $h_params An associative array containing the handler function (`f_handler`) and the error level (`level`).
     * @return void|errors\crit Returns void on successful registration, or a critical error object if required parameters are missing.
     */
    function __construct(
        array $h_params = [],
    ) {

        // Validate that both the handler function and the error level are provided.
        if(empty($h_params['f_handler']) or empty($h_params['level'])) {
            return errors\crit::create(message: 'Cannot set error handlers: Param \'level\' or \'f_handler\' is missing ');
        }

        // Register the handler function for the specified error level in the static registry.
        self::$h_handlers[$h_params['level']] = $h_params['f_handler'];
    }
}
