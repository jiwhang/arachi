<?php
/**
 * Example of Arachi Framework WWW Entry Point
 * ==========================================
 *
 * This file serves as the main entry point for the Arachi framework application.
 * It handles the initial bootstrap process, error handling setup, configuration loading,
 * and request dispatching to the appropriate application handler.
 *
 * The execution flow follows this sequence:
 * 1. Setup starting environment and error handlers
 * 2. Load local configuration
 * 3. Register critical error handlers
 * 4. Dispatch the request to the appropriate application
 * 5. Handle any unrecoverable errors
 *
 * @package Arachi
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
declare(strict_types = 1);

use arachi\system;
use arachi\system\handlers\errors\crit as handler_crit;
use arachi\helpers\dispatchers\apps\dispatcher;
use arachi\system\exceptions;

/**
 * ENVIRONMENT SETUP
 * ================
 * Define the base directory for the application, which serves as the root
 * reference point for loading configuration files and resources.
 * 
 * This constant (ARACHI_STARTING_DIR) points to the project root directory,
 * allowing the framework to locate files using consistent relative paths
 * regardless of the entry point location.
 */
if(!defined('ARACHI_STARTING_DIR')) {
    define('ARACHI_STARTING_DIR', dirname(__DIR__, 5));
}

/**
 * DEFAULT ERROR HANDLER SETUP
 * ==========================
 * Define a global error handler function that will be used as a fallback
 * when unrecoverable errors occur during request processing.
 *
 * This handler:
 * 1. Clears any previously set headers to prevent conflicting responses
 * 2. Sets a 503 Service Temporarily Unavailable status code
 * 3. Adds a Retry-After header to suggest when the client should retry
 * 4. Displays a user-friendly error page (503.tpl.php)
 *
 * The 503 status is used because it indicates a temporary service disruption,
 * which is appropriate for most unhandled error scenarios.
 */
if(empty($GLOBALS['\arachi\f_error_handler'])) {
    $GLOBALS['\arachi\f_error_handler'] = function() {
        // Clear all previously set headers
        header_remove();
        // Set HTTP 503 status code with the server's protocol
        header("{$_SERVER['SERVER_PROTOCOL']} 503 Service Temporarily Unavailable", TRUE, 503);
        // Suggest retry after 1 hour (3600 seconds)
        header('Retry-After: 3600');
        // Display the error page template
        include_once(dirname(__DIR__) . '/tpl/page-503.tpl.php');
    };
}

/**
 * LOCAL CONFIGURATION LOADING
 * ==========================
 * Load the application-specific configuration file that contains
 * environment-specific settings such as database credentials, service
 * endpoints, and application parameters.
 *
 * The framework attempts to find this file in two locations:
 * 1. First, in the project's etc directory (for custom project settings)
 * 2. If not found, in the vendor's framework directory (for default settings)
 *
 * If the configuration file cannot be loaded, this is a fatal error that
 * prevents the application from functioning correctly, so we jump to the
 * ERROR label to display a service unavailable message.
 */
$local_cfg = is_readable(ARACHI_STARTING_DIR . '/etc/local.cfg.php') 
    ? ARACHI_STARTING_DIR . '/etc/local.cfg.php' 
    : ARACHI_STARTING_DIR . '/vendor/arachi/arachi/src/etc/local.cfg.php';

if(FALSE === (include_once($local_cfg))) {
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . ")  Cannot load local cfg: '$local_cfg'";
    goto ERROR;
}

/**
 * CRITICAL ERROR HANDLER REGISTRATION
 * ==================================
 * Register a handler specifically for critical errors, which are unrecoverable
 * errors that prevent normal application flow. This handler ensures that even
 * if a fatal error occurs during request processing, the user receives a proper
 * error page rather than a white screen of death (WSOD).
 *
 * The handler uses the global error handler function defined earlier to provide
 * a consistent error response across different types of failure scenarios.
 */
new handler_crit(f_handler: $GLOBALS['\arachi\f_error_handler']);

// Legacy approaches commented out for reference:
//arachi\system::register(type: 'handler', level: 'crit');
//In case something goes wrong before the app execution, register default error handler to avoid WSOD.
//new handler(['level' => 'crit', 'f_handler' => $GLOBALS['\arachi\f_error_handler']]);

/**
 * REQUEST DISPATCHING
 * ==================
 * Now that all configuration is loaded and error handlers are in place,
 * we dispatch the incoming request to the appropriate application handler.
 *
 * The dispatcher component:
 * 1. Loads the routes configuration (routes.cfg.php)
 * 2. Uses the router to match the current URL against defined routes
 * 3. Instantiates the appropriate application handler based on the matching route
 * 4. Registers the application as a controller and resource provider
 * 5. Executes the application to generate and send the response
 *
 * If any error occurs during this process, or if the dispatch method returns FALSE,
 * we jump to the ERROR label to display a service unavailable message.
 */
$o_dispatcher = new dispatcher;

if(
    system::is_error($m_return = $o_dispatcher->dispatch()) or
    $m_return === FALSE
) {
    goto ERROR;
}
/*
try {
    system::is_error($m_return = $o_dispatcher->dispatch();
} catch(exceptions\error) {
    goto ERROR;
}
try {
    throw new exceptions\crit(message: 'Hello');
} catch(exceptions\crit $e) {
    goto ERROR;
}
*/
/**
 * SUCCESSFUL REQUEST COMPLETION
 * ============================
 * If we reach this point, the request has been successfully processed
 * and the response has been sent to the client. We exit with status code 0
 * to indicate successful execution.
 */
exit(0);

/**
 * ERROR HANDLING
 * =============
 * This label serves as the entry point for all unrecoverable errors that
 * occur during the request processing lifecycle. When execution jumps here,
 * we:
 *
 * 1. Call the global error handler function which displays a user-friendly
 *    error page with a 503 Service Temporarily Unavailable status
 * 2. Exit with status code 1 to indicate an error condition
 *
 * This provides a consistent error handling approach for all critical failures,
 * whether they occur during configuration loading, request dispatching, or
 * application execution.
 */
ERROR:
    $GLOBALS['\arachi\f_error_handler']();
    exit(1);