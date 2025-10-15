<?php
/**
 * Arachi WWW Initialization Library
 * =================================
 *
 * This library provides the core functions required to bootstrap the Arachi framework
 * for a web-based (WWW) request. It handles environment setup, configuration loading,
 * fallback error handling, and request dispatching.
 *
 * @package Arachi\Inits\WWW
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
namespace arachi\inits\www;

use arachi\system;
use arachi\system\errors;
use arachi\system\handlers\errors\crit as handler_crit;
use arachi\services\dispatchers\apps\dispatcher;

if(!defined('ARACHI_STARTING_DIR')) {
    define('ARACHI_STARTING_DIR', dirname(__DIR__, 7));
}

if(!defined('ARACHI_DIR')) {
    define('ARACHI_DIR', ARACHI_STARTING_DIR . '/vendor/arachi/arachi');
}

/**
 * Sets up fallback HTTP error handlers.
 *
 * This function ensures that if the application fails very early in the bootstrap
 * process, there is a graceful way to inform the user. It registers default
 * handlers for critical errors like 503 (Service Unavailable) and 404 (Not Found),
 * preventing a "white screen of death" if the main application doesn't get to a
 * point where it can register its own, more specific handlers.
 *
 * @return void
 */
function setup_handlers() {

    $http_handler_lib_default = ARACHI_DIR . '/src/lib/handlers/http.lib.php';
    $b_default_http_handlers_loaded = FALSE;
    foreach(['503', '404'] as $code) {
        if(empty($GLOBALS['arachi']['handlers']['http'][$code])) {
            if(!$b_default_http_handlers_loaded and FALSE === include_once($http_handler_lib_default)) {
                $GLOBALS['arachi']['messages'][] = __FILE__ . '(' . __LINE__ . ")  Cannot load default http handlers: '$http_handlers'";
                process_error();
            }
            $http_handler_function_default = 'arachi\handlers\http\code_' . $code;
            if(!function_exists($http_handler_function_default)) {
                $GLOBALS['arachi']['messages'][] = __FILE__ . '(' . __LINE__ . ')' . " The default load http handler '$http_handler_function_default()' is not defined in '$http_handler_lib_default'";
                process_error();
            }
            $GLOBALS['arachi']['handlers']['http'][$code] = $http_handler_function_default;
            $b_default_http_handlers_loaded = TRUE;
        }
    }
}

/**
 * Loads the primary application configuration.
 *
 * This function is responsible for locating and loading the `local.cfg.php` file.
 * It prioritizes the project-specific configuration found in the root `/etc`
 * directory, but falls back to the default framework configuration if one is not
 * present. This allows projects to easily override default settings.
 *
 * @return void
 */
function load_config() {

    $local_cfg = is_readable(ARACHI_STARTING_DIR . '/etc/local.cfg.php') 
        ? ARACHI_STARTING_DIR . '/etc/local.cfg.php' 
        : ARACHI_STARTING_DIR . '/vendor/arachi/arachi/src/etc/local.cfg.php';

    if(FALSE === (include_once($local_cfg))) {
        $GLOBALS['arachi']['messages'][] = __FILE__ . '(' . __LINE__ . ")  Cannot load local cfg: '$local_cfg'";
        process_error();
    }
}

/**
 * Dispatches the incoming request to the appropriate application task.
 *
 * This function is the heart of the request lifecycle. It creates the main
 * dispatcher, which analyzes the URL, matches it to a configured route, and
 * executes the corresponding application task (controller) to handle the request
 * and generate a response.
 *
 * @return void
 */
function process_request() {

    $o_dispatcher = new dispatcher;

    if(system::is_error($m_return = $o_dispatcher->dispatch())) {
        process_error(code: $m_return->get_code());
    }
}

/**
 * Handles critical errors during the bootstrap process.
 *
 * This function serves as a centralized exit point for any unrecoverable error
 * that occurs during initialization. It determines the correct HTTP status code,
 * invokes the globally registered handler for that code to display a user-friendly
 * error page, and terminates the script.
 *
 * @param NULL|string|errors $code The error code or object to handle.
 * @return void
 */
function process_error(NULL|string|errors $code = '503') {

    /*
    if($code instanceof errors) {
        $code = $code->get_code();
    } else {
        $code = '503';
    }
*/
    if(empty($GLOBALS['arachi']['handlers']['http'][$code])) {
        $GLOBALS['arachi']['messages'][] = __FILE__ . '(' . __LINE__ . '): ' . "The default http handler is not loaded for code: '$code'";
        $code = '503';
    }

    $GLOBALS['arachi']['handlers']['http'][$code]();
    exit(1);
}