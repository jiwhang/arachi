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
declare(strict_types=1);
namespace local\config;

// Load local environment configuration.
// This section first attempts to load environment settings from the application's
// `etc/env.cfg.php` file. If not found, it falls back to the framework's default
// environment configuration located at `src/etc/local/env.cfg.php`.
$local_env_cfg = is_file(ARACHI_STARTING_DIR . '/etc/env.cfg.php') ?
    ARACHI_STARTING_DIR . '/etc/env.cfg.php' :  // Application-specific environment config.
    __DIR__ . '/local/env.cfg.php';             // Framework default environment config.
if(FALSE === include_once($local_env_cfg)) {
    // Note: The global variable `\arachi\a_messages` is used here. For consistency with other parts
    // of the framework, it might be preferable to use `arachi`['messages'] if this were a code change.
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . ") Cannot load local env cfg: '$local_env_cfg'";
    return FALSE;
}

// Load local paths configuration.
// Similar to environment configuration, this section prioritizes application-specific
// path definitions (`etc/paths.cfg.php`) and falls back to framework defaults.
$local_paths_cfg = is_file(ARACHI_STARTING_DIR . '/etc/paths.cfg.php') ?
    ARACHI_STARTING_DIR . '/etc/paths.cfg.php' : // Application-specific paths config.
    __DIR__ . '/local/paths.cfg.php';            // Framework default paths config.
if(FALSE === include_once($local_paths_cfg)) {
    // Note: The global variable `\arachi\a_messages` is used here. For consistency with other parts
    // of the framework, it might be preferable to use `arachi`['messages'] if this were a code change.
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . ") Cannot load local path cfg: '$local_paths_cfg'";
    return FALSE;
}

// Load core Arachi framework configuration.
// This configuration file defines fundamental framework settings and is crucial
// for the framework's operation. Its path is resolved using constants defined in `paths.cfg.php`.
if(FALSE === include_once($arachi_cfg = path\DIR_VENDOR . '/arachi/arachi/src/lib/arachi.cfg.php')) {
    // Note: The global variable `\arachi\a_messages` is used here. For consistency with other parts
    // of the framework, it might be preferable to use `arachi`['messages'] if this were a code change.
    $GLOBALS['\arachi\a_messages'][] = __FILE__ . '(' . __LINE__ . ") Cannot load arachi cfg: '$arachi_cfg'";
    return FALSE;
}

// This configuration file primarily handles the inclusion of other configuration files
// and does not define any direct settings itself. Therefore, it returns an empty array.
return [];