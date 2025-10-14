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

use arachi\inits;

//Setup path
if(!defined('ARACHI_STARTING_DIR')) {
    define('ARACHI_STARTING_DIR', dirname(__DIR__, 5));
}

if(!defined('ARACHI_DIR')) {
    define('ARACHI_DIR', ARACHI_STARTING_DIR . '/vendor/arachi/arachi');
}

//Load init lib for www.
$www_init_lib =  ARACHI_DIR . '/src/lib/inits/www.lib.php';
if(FALSE === include_once($www_init_lib)) {
    $GLOBALS['arachi']['messages'][] = __FILE__ . '(' . __LINE__ . ')' . " The www init lib not found: '$www_init_lib'";
    $GLOBALS['arachi']['handlers']['http']['503'] = function() {
        // Clear all previously set headers
        header_remove();
        // Set HTTP 503 status code with the server's protocol
        header("{$_SERVER['SERVER_PROTOCOL']} 503 Service Temporarily Unavailable", TRUE, 503);
        // Suggest retry after 1 hour (3600 seconds)
        header('Retry-After: 3600');
        // Display the error page template
        include_once(ARACHI_DIR . '/src/tpl/page-503.tpl.php');
    };
    goto ERROR;
}

//Setup default HTTP handlers
inits\www\setup_handlers();

//Load configs
inits\www\load_config();

//Process request
inits\www\process_request();

exit(0);

//Error handling
ERROR:
    $GLOBALS['arachi']['handlers']['http']['503']();
    exit(1);