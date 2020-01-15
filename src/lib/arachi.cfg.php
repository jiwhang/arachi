<?php
namespace arachi\config;

//Load arachi paths.
if(FALSE === include_once(dirname(__DIR__) . '/etc/paths.cfg.php')) {
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . ") Cannot load arachi path cfg '" . dirname(__DIR__) . "/etc/paths.cfg.php'";
    return FALSE;
}

//Load arachi lib.
if(FALSE === include_once(\arachi\config\path\DIR_SRC_LIB . '/arachi.lib.php')) {
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . "): Cannot load arachi lib '" .\arachi\config\path\DIR_SRC_LIB . '/arachi.lib.php';
    return FALSE;
}

//Register error handler
set_error_handler('\arachi\lib\arachi_handle');

//Register shutdown handler
register_shutdown_function('\arachi\lib\arachi_shutdown');

//Register autoload handler.
if(!spl_autoload_register('\arachi\lib\arachi_autoload', TRUE, TRUE)) {
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . "): Cannot register arachi autoload handler '\arachi\lib\arachi_autoload'";
    return FALSE;
}

//Register composer autoloader
$composer_autoloader = dirname(dirname(dirname(__DIR__))) . "/autoload.php";
if(!include_once($composer_autoloader)) { 
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . "): Cannot include composer autoloader '$composer_autoloader'";
}

return [];
