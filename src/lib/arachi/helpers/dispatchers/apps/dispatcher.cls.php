<?php
namespace arachi\helpers\dispatchers\apps;

use arachi\helpers\dispatchers\apps;
use arachi\helpers\routers\router;
use arachi\system;
use arachi\system\errors;
use arachi\system\errors\crit;
use arachi\system\errors\error;
use arachi\system\processes\process;
use const arachi\config\path\DIR_SRC_ETC;
use const local\config\path\DIR;
/**
 * Apps dispatcher class for Arachi framework
 *
 * Dispatcher class for handling application-level requests in the Arachi framework.
 * Extends the apps class and provides functionality for dispatching requests
 * to appropriate handlers based on routing rules.
 *
 * @package Arachi
 * @subpackage Helpers.Dispatchers.Apps
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use const local\config\path\DIR_ETC;

class dispatcher
    extends apps {

    /**
     * @return errors|bool
     */
    public function dispatch(): errors|bool {

        /* 
        if(!defined('\local\config\path\DIR_ETC')) {
            return new \arachi\system\errors\crit(['message' => "The constant: '\local\config\path\DIR_ETC' not defined."]);
        }
        */

        //Load local routes.
        if(!($h_routes = include_once($route_cfg = DIR_ETC . '/routes.cfg.php'))) {
            return new crit(message: "Cannot load routes: '$route_cfg'.");
        }
        
        //Load local resources
        if(!(is_file(DIR_ETC . '/resources.cfg.php') and $h_resources = include_once(DIR_ETC . '/resources.cfg.php'))) {
            if(FALSE === ($h_resources = include_once($resource_cfg = DIR_SRC_ETC . '/local/resources.cfg.php'))) {
                return new crit(message: "Cannot load resource cfg: '$resource_cfg'.");
            }
        }

        //Instantiate a router
        $o_router = new router;

        //Map a route to an app.
        if(system::is_error($o_app = $o_router->route(h_routes: $h_routes))) {
            return $o_app;
        } 

        //Non-arachi app
        if(!is_object($o_app)) {
            $app = DIR . "/$o_app";
            if(!include($app)) {
                return new error(message: "Cannot include non-arachi app '$app'.");
            }
            return TRUE;
        }

        //Register the app as a controller/provider process.
        //From this point on, all types of events should be handled by the app.
        new process(type: 'controller', o_process: $o_app);
        new process(type: 'resource_provider', o_process: $o_app);
        new process(type: 'input_provider', o_process: $o_app);

        //Execute the app. 
        $o_app->execute();

        return TRUE;
    }
}