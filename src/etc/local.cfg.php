<?php
/**
 * Local Configuration File for Arachi Framework
 *
 * This file serves as the main entry point for loading all configuration files
 * required by the Arachi framework. It loads environment settings, path definitions,
 * and the core Arachi configuration in the correct order.
 *
 * The file attempts to load configurations from the application directory first,
 * falling back to framework defaults if application-specific configurations are not found.
 *
 * @package Arachi
 * @subpackage Configuration
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
namespace local\config;

// Load local environment configuration
// First tries to load from application directory, then falls back to framework default
$local_env_cfg = is_file(ARACHI_STARTING_DIR . '/etc/env.cfg.php') ?
    ARACHI_STARTING_DIR . '/etc/env.cfg.php' :  // Application-specific environment config
    __DIR__ . '/local/env.cfg.php';             // Framework default environment config
if(FALSE === include_once($local_env_cfg)) {
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . ") Cannot load local env cfg: '$local_env_cfg'";
    return FALSE;
}

// Load local paths configuration
// First tries to load from application directory, then falls back to framework default
$local_paths_cfg = is_file(ARACHI_STARTING_DIR . '/etc/paths.cfg.php') ?
    ARACHI_STARTING_DIR . '/etc/paths.cfg.php' : // Application-specific paths config
    __DIR__ . '/local/paths.cfg.php';            // Framework default paths config
if(FALSE === include_once($local_paths_cfg)) {
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . ") Cannot load local path cfg: '$local_paths_cfg'";
    return FALSE;
}

// Load core Arachi framework configuration
// Uses the vendor path defined in the paths configuration
if(FALSE === include_once($arachi_cfg = path\DIR_VENDOR . '/arachi/arachi/src/lib/arachi.cfg.php')) {
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . ") Cannot load arachi cfg: '$arachi_cfg'";
    return FALSE;
}

/*
// Load environments configuration (currently disabled)
// Would load environment-specific settings from the environments.cfg.php file
if(FALSE === ($h_environments = include_once(\local\config\path\DIR_ETC . '/environments.cfg.php'))) {
    return new \arachi\system\errors\crit(['message' => "Cannot load environments."]);
}
*/

// Return empty array as this configuration file doesn't provide any direct settings
return [];
