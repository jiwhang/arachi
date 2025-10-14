<?php
namespace arachi\inits\www;

use arachi\system;
use arachi\system\errors;
use arachi\system\handlers\errors\crit as handler_crit;
use arachi\helpers\dispatchers\apps\dispatcher;

if(!defined('ARACHI_STARTING_DIR')) {
    define('ARACHI_STARTING_DIR', dirname(__DIR__, 7));
}

if(!defined('ARACHI_DIR')) {
    define('ARACHI_DIR', ARACHI_STARTING_DIR . '/vendor/arachi/arachi');
}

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

function load_config() {

    $local_cfg = is_readable(ARACHI_STARTING_DIR . '/etc/local.cfg.php') 
        ? ARACHI_STARTING_DIR . '/etc/local.cfg.php' 
        : ARACHI_STARTING_DIR . '/vendor/arachi/arachi/src/etc/local.cfg.php';

    if(FALSE === (include_once($local_cfg))) {
        $GLOBALS['arachi']['messages'][] = __FILE__ . '(' . __LINE__ . ")  Cannot load local cfg: '$local_cfg'";
        process_error();
    }
}

function process_request() {

    $o_dispatcher = new dispatcher;

    if(system::is_error($m_return = $o_dispatcher->dispatch())) {
        process_error(code: $m_return->get_code());
    }
}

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
    //$GLOBALS['\arachi\f_error_handler']();
    exit(1);
}