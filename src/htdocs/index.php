<?php
/**
 * Arachi Framework WWW Entry Point
 * ================================
 *
 * This file serves as the main entry point for all web requests. Its primary
 * responsibility is to perform the absolute minimal setup required to load the
 * core initialization library (`inits/www.lib.php`).
 *
 * The bootstrap sequence is as follows:
 * 1. Define critical path constants (`ARACHI_DIR`).
 * 2. Load the WWW initialization library.
 * 3. If the library fails to load, trigger a minimal, self-contained 503 error.
 * 4. Execute the bootstrap functions from the library.
 *
 * @package Arachi
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
declare(strict_types = 1);

use arachi\inits;

/**
 * Define essential directory path constants.
 * ARACHI_STARTING_DIR is the project root.
 * ARACHI_DIR points to the core framework source directory, which is critical
 * for locating all other framework files.
 */
if(!defined('ARACHI_STARTING_DIR')) {
    define('ARACHI_STARTING_DIR', dirname(__DIR__, 5));
}
if(!defined('ARACHI_DIR')) {
    define('ARACHI_DIR', ARACHI_STARTING_DIR . '/vendor/arachi/arachi');
}

/**
 * Load the WWW initialization library.
 * This file contains the main bootstrap functions. Its successful inclusion is
 * so critical that we have a dedicated error handler here just in case it fails,
 * to prevent a "white screen of death" (WSOD).
 */
$www_init_lib =  ARACHI_DIR . '/src/lib/arachi/inits/www.lib.php';
if(FALSE === include_once($www_init_lib)) {
    // If the init library is missing, we can't use the standard error system.
    // Define a minimal, inline 503 handler as a last resort.
    $GLOBALS['arachi']['messages'][] = __FILE__ . '(' . __LINE__ . ')' . " The www init lib not found: '$www_init_lib'";
    $GLOBALS['arachi']['handlers']['http']['503'] = function() {
        header_remove();
        header("{$_SERVER['SERVER_PROTOCOL']} 503 Service Temporarily Unavailable", TRUE, 503);
        header('Retry-After: 3600');
        include_once(ARACHI_DIR . '/src/tpl/page-503.tpl.php');
    };
    goto ERROR;
}

/**
 * Execute the core bootstrap sequence from the library.
 * These functions handle setting up error handlers, loading configuration,
 * and dispatching the request to the application.
 */
// 1. Ensure fallback error handlers are in place.
inits\www\setup_handlers();

// 2. Load the primary application configuration.
inits\www\load_config();

// 3. Process the incoming request.
inits\www\process_request();

// Normal execution should be terminated by the dispatcher.
// Reaching this point is unexpected, but we exit cleanly.
exit(0);

/**
 * Last-Resort Error Handling.
 * This `goto` label is only used if the critical `www.lib.php` file fails to
 * load. It triggers the minimal, inline 503 handler defined above.
 */
ERROR:
    $GLOBALS['arachi']['handlers']['http']['503']();
    exit(1);