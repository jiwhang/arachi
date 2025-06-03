<?php
namespace arachi\config;

//Load arachi paths.
use const arachi\config\path\DIR_SRC_LIB;

if(FALSE === include_once(dirname(__DIR__) . '/etc/paths.cfg.php')) {
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . ") Cannot load arachi path cfg '" . dirname(__DIR__) . "/etc/paths.cfg.php'";
    return FALSE;
}

//Load arachi lib.
if(FALSE === include_once(DIR_SRC_LIB . '/arachi.lib.php')) {
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . "): Cannot load arachi lib '" . DIR_SRC_LIB . '/arachi.lib.php';
    return FALSE;
}

//Register error handler
set_error_handler('\arachi\lib\handle');

//Register shutdown handler
register_shutdown_function('\arachi\lib\shutdown');

//Register autoload handler.
if(!spl_autoload_register('\arachi\lib\autoload', TRUE, TRUE)) {
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . "): Cannot register arachi autoload handler '\arachi\lib\arachi_autoload'";
    return FALSE;
}

//Register composer autoloader
$composer_autoloader = dirname(__DIR__, 4) . '/autoload.php';
if(!include_once($composer_autoloader)) { 
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . "): Cannot include composer autoloader '$composer_autoloader'";
}

return [];