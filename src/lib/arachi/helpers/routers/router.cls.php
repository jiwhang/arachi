<?php
namespace arachi\helpers\routers;

/*
 *
 */

use arachi\apps;
use arachi\helpers\routers;
use arachi\system\errors;
use arachi\system\errors\error;
use arachi\tasks;

class router
    extends routers {

    /**
     * @param array $h_routes
     * @return errors|string|array|apps|tasks
     */
    public function route(
        array $h_routes,
    ):errors|string|array|apps|tasks {

        $path = NULL;
        foreach($h_routes as $route => $h_route) {
            if(
                empty($h_route['source']) or
                empty($h_route['target']) or
                empty($h_route['rule'])
            ) {
                continue;
            }
            if($h_route['source'] == 'HTTP_host') {
                $path = $_SERVER['HTTP_HOST'];
            } elseif($h_route['source'] == 'HTTP_path') {
                $path =  parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            } elseif($h_route['source'] == 'HTTP_query') {
                $path = $_SERVER['QUERY_STRING'];
            } elseif($h_route['source'] == 'HTTP_url') {
                $path = "{$_SERVER['HTTP_HOST']}/{$_SERVER['REQUEST_URI']}";
            } else {
            //Invalid source.
                continue;
            }
            if(preg_match($h_route['rule'], $path)) {
            //Matching route found.
                if(!empty($h_route['target_type']) and $h_route['target_type'] != 'object') {
                //sites / environments
                    return $h_route['target'];
                }
                //apps / tasks
                return $this->get_object(cls: $h_route['target']);
            }
        }

        return new error(message: "Failed to route, could not map '$path' to a target.");
    }
}