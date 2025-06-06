<?php
namespace arachi\helpers\routers;

/**
 * Router implementation class for Arachi framework
 *
 * Concrete implementation of the router component in the Arachi framework.
 * Extends the abstract routers class to provide specific routing functionality.
 * Used for mapping HTTP requests to appropriate application handlers.
 *
 * @package Arachi
 * @subpackage Helpers.Routers
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\apps;
use arachi\helpers\routers;
use arachi\system\errors;
use arachi\system\errors\error;
use arachi\tasks;

class router
    extends routers {

    /**
     * Route HTTP requests to appropriate handlers
     *
     * Processes the provided routes configuration to match the current HTTP request
     * against defined routing rules. Returns the appropriate target based on the
     * first matching route, or an error if no route matches.
     *
     * @param array $h_routes Array of route configurations with keys:
     *                        'source' => Source type ('HTTP_host', 'HTTP_path', 'HTTP_query', 'HTTP_url')
     *                        'target' => Target handler (class name or string identifier)
     *                        'rule' => Regular expression pattern to match against the source
     *                        'target_type' => [Optional] If not 'object', returns target as string/array
     * @return errors|string|array|apps|tasks Returns:
     *                                       - error object if no route matches
     *                                       - string/array if target_type is not 'object'
     *                                       - apps/tasks object instance if target_type is 'object' or not specified
     */
    public function route(
        array $h_routes,
    ):errors|string|array|apps|tasks {

        $path = NULL;
        // Iterate through each route configuration
        foreach($h_routes as $route => $h_route) {
            // Skip routes with missing required parameters
            if(
                empty($h_route['source']) or
                empty($h_route['target']) or
                empty($h_route['rule'])
            ) {
                continue;
            }
            // Determine which part of the HTTP request to use based on source type
            if($h_route['source'] == 'HTTP_host') {
                // Use the hostname from the request
                $path = $_SERVER['HTTP_HOST'];
            } elseif($h_route['source'] == 'HTTP_path') {
                // Use the path portion of the URL
                $path =  parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
            } elseif($h_route['source'] == 'HTTP_query') {
                // Use the query string parameters
                $path = $_SERVER['QUERY_STRING'];
            } elseif($h_route['source'] == 'HTTP_url') {
                // Use the full URL (host + request URI)
                $path = "{$_SERVER['HTTP_HOST']}/{$_SERVER['REQUEST_URI']}";
            } else {
                // Skip routes with invalid source types
                continue;
            }
            // Check if the current path matches the route's rule pattern
            if(preg_match($h_route['rule'], $path)) {
                // Matching route found - determine how to return the target
                if(!empty($h_route['target_type']) and $h_route['target_type'] != 'object') {
                    // For non-object targets (like sites/environments), return the target directly
                    return $h_route['target'];
                }
                // For object targets (apps/tasks), instantiate and return the target object
                return $this->get_object(cls: $h_route['target']);
            }
        }

        // No matching route found - return an error with the path that couldn't be mapped
        return new error(message: "Failed to route, could not map '$path' to a target.");
    }
}
