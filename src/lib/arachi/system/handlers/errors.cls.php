<?php
declare(strict_types=1);
/**
 * Arachi System Error Handlers Base Class
 * =======================================
 *
 * This file defines the `errors` handler class, which serves as the base
 * for registering and managing error-specific handlers within the Arachi framework.
 * It extends the core `system\handlers` class and provides a mechanism to
 * associate callable functions with specific error levels and codes.
 *
 * @package Arachi
 * @subpackage System.Handlers
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
namespace arachi\system\handlers;

use arachi\system\handlers;
use arachi\system\errors as arachi_errors;

/**
 * Error Handlers Class
 *
 * This class extends the base `handlers` class and provides the concrete
 * implementation for managing error-specific handlers. It maintains a static
 * map of error levels and codes to their corresponding callable handler functions,
 * allowing the system to dispatch errors to custom logic.
 */
class errors
    extends handlers {

    /**
     * @var array<string, array<string, callable>> A static map storing registered error handlers.
     *                                               Handlers are indexed first by error level (e.g., 'crit', 'warn')
     *                                               and then by an optional specific error code.
     */
    protected static array $h_handlers = [];

    /**
     * Creates a new error handler instance and registers it with the system.
     *
     * This constructor takes an error level, a callable handler function, and an
     * optional error code. It converts the code to uppercase for consistent indexing
     * and stores the handler in the static `$h_handlers` map, making it available
     * for the system's error dispatching mechanism.
     *
     * @param string $level The error level (e.g., 'crit', 'error', 'warn') for which to register the handler.
     * @param callable $f_handler The callable function or method that will handle errors of this level/code.
     * @param string $code An optional specific error code. Defaults to 'DEFAULT' if not provided.
     */
    function __construct(
        string $level,
        callable $f_handler,
        string $code = 'DEFAULT',
    ) {

        /*
        // This commented-out block shows a potential validation for required parameters.
        // If 'f_handler' or 'level' were missing, a critical error would be returned.
        if(empty($h_params['f_handler']) or empty($h_params['level'])) {
            return arachi_errors\crit::create(message: 'Cannot set error handlers: Param \'level\' or \'f_handler\' is missing ');
        }
        */
        // Convert the error code to uppercase for consistent lookup in the handlers map.
        $code = strtoupper($code);
        // Register the provided handler function for the specified level and code.
        self::$h_handlers[$level][$code] = $f_handler;
    }
}
