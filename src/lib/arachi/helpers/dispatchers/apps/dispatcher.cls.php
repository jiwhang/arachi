<?php
namespace arachi\helpers\dispatchers\apps;

class dispatcher
    extends \arachi\helpers\dispatchers\apps {

    public function dispatch(
        array $h_params = [],
        array $h_args = []
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);        

        /* 
        if(!defined('\local\config\path\DIR_ETC')) {
            return new \arachi\system\errors\crit(['message' => "The constant: '\local\config\path\DIR_ETC' not defined."]);
        }
        */

        //Load local routes.
        if(!($h_routes = include_once($route_cfg = \local\config\path\DIR_ETC . '/routes.cfg.php'))) {
            return new \arachi\system\errors\crit(['message' => "Cannot load routes: '$route_cfg'."]);
        }
        
        //Load local resources
        if(!(is_file(\local\config\path\DIR_ETC . '/resources.cfg.php') and $h_resources = include_once(\local\config\path\DIR_ETC . '/resources.cfg.php'))) {
            if(FALSE === ($h_resources = include_once($resource_cfg = \arachi\config\path\DIR_SRC_ETC . '/local/resources.cfg.php'))) {
                return new \arachi\system\errors\crit(['message' => "Cannot load resource cfg: '$resource_cfg'."]);
            }
        }

        //Instantiate a router
        $o_router = $this->get_object(['cls' => '\arachi\helpers\routers\router']);

        //Map route to an app.
        if(\arachi\system::system_is_error($o_app = $o_router->route(array('h_routes' => $h_routes)))) {
            return $o_app;
        } 

        //Non-arachi app
        if(!is_object($o_app)) {
            $app = \local\config\path\DIR . "/$o_app";
            if(!include($app)) {
                return new \arachi\system\errors\error(['message' => "Cannot include non-arachi app '$app'."]);
            }
            return TRUE;
        }

        //Register the app as a controller/provider process.
        //From this point on, all types of events should be handled by the app.
        new \arachi\system\processes\process(['type' => 'controller', 'o_process' => $o_app]);
        new \arachi\system\processes\process(['type' => 'resource_provider', 'o_process' => $o_app]);
        new \arachi\system\processes\process(['type' => 'input_provider', 'o_process' => $o_app]);
        
        //Execute the app. 
        $o_app->execute();

        return TRUE;
    }
}
