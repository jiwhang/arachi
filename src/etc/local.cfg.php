<?php
namespace local\config;

//Load local env
$local_env_cfg = is_file(ARACHI_STARTING_DIR . '/etc/env.cfg.php') ?
    ARACHI_STARTING_DIR . '/etc/env.cfg.php' :
    __DIR__ . '/local/env.cfg.php';
if(FALSE === include_once($local_env_cfg)) {
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . ") Cannot load local env cfg: '$local_env_cfg'";
    return FALSE;
}

//Load local paths
$local_paths_cfg = is_file(ARACHI_STARTING_DIR . '/etc/paths.cfg.php') ?
    ARACHI_STARTING_DIR . '/etc/paths.cfg.php' :
    __DIR__ . '/local/paths.cfg.php';
if(FALSE === include_once($local_paths_cfg)) {
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . ") Cannot load local path cfg: '$local_paths_cfg'";
    return FALSE;
}

//Load arachi cfg
if(FALSE === include_once($arachi_cfg = path\DIR_VENDOR . '/arachi/arachi/src/lib/arachi.cfg.php')) {
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . ") Cannot load arachi cfg: '$arachi_cfg'";
    return FALSE;
}

/*
//Load environments
if(FALSE === ($h_environments = include_once(\local\config\path\DIR_ETC . '/environments.cfg.php'))) {
    return new \arachi\system\errors\crit(['message' => "Cannot load environments."]);
}
*/
return [];