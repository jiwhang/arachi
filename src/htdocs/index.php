<?php
declare(strict_types = 1);

use arachi\system;
use arachi\system\handlers\errors\crit as handler_crit;
use arachi\helpers\dispatchers\apps\dispatcher;
use arachi\system\exceptions;

if(!defined('ARACHI_STARTING_DIR')) {
    define('ARACHI_STARTING_DIR', dirname(__DIR__, 5));
}

//Default error handler
if(empty($GLOBALS['\arachi\f_error_handler'])) {
    $GLOBALS['\arachi\f_error_handler'] = function() {
        header_remove();
        header("{$_SERVER['SERVER_PROTOCOL']} 503 Service Temporarily Unavailable", TRUE, 503);
        header('Retry-After: 3600');
        include_once(dirname(__DIR__) . '/tpl/page-503.tpl.php');
    };
}

//Load local config file.
$local_cfg = is_readable(ARACHI_STARTING_DIR . '/etc/local.cfg.php') ? ARACHI_STARTING_DIR . '/etc/local.cfg.php' : ARACHI_STARTING_DIR . '/vendor/arachi/arachi/src/etc/local.cfg.php';
if(FALSE === (include_once($local_cfg))) {
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . ")  Cannot load local cfg: '$local_cfg'";
    goto ERROR;
}

new handler_crit(f_handler: $GLOBALS['\arachi\f_error_handler']);
//arachi\system::register(type: 'handler', level: 'crit');
//In case something goes wrong before the app execution, register default error handler to avoid WSOD.
//new handler(['level' => 'crit', 'f_handler' => $GLOBALS['\arachi\f_error_handler']]);

//Dispatch the requested app.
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
exit(0);

//Handles errors can't/won't be handled by the app.
ERROR:
    $GLOBALS['\arachi\f_error_handler']();
    exit(1);