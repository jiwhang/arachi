<?php
declare(strict_types=1);
namespace arachi\helpers\routers;

/**
 * HTTP Router Implementation
 *
 * This class handles HTTP request routing by matching incoming requests against
 * defined route patterns and dispatching them to appropriate handlers. It extends
 * the base routers class and implements specific HTTP routing functionality.
 *
 * Key features:
 * - Extracts different components from HTTP requests (host, path, query, full URL)
 * - Matches request paths against regular expression patterns
 * - Routes requests to appropriate handler objects or returns target information
 * - Supports both object instantiation and direct value returns based on configuration
 *
 * @package arachi\helpers
 * @subpackage routers
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Jiwhang Kim <jiwhang.kim@truecoder.org>
 */

use arachi\apps;
use arachi\helpers\routers;
use arachi\system\errors;
use arachi\tasks;

    class router extends routers {

    /**
     * Extract path information from HTTP request based on source type
     *
     * @param string $source The source type to retrieve the path from.
     *                       Acceptable values are 'HTTP_host', 'HTTP_path', 'HTTP_query', or 'HTTP_url'.
     * @return string|null Returns the resolved path as a string or null if the source type is unrecognized.
     * @test
     * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
     * @access protected
     */
    protected function _get_source_path(
        string $source,
    ): ?string {

        $path = match(strtolower($source)) {
            'http_host' => $_SERVER['HTTP_HOST'], //Host name (e.g., 'example.com')
            'http_path' => parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), //Path portion ('/users/profile')
            'http_query' => $_SERVER['QUERY_STRING'], //Query string ('id=123&action=view')
            'http_url' => "{$_SERVER['HTTP_HOST']}/{$_SERVER['REQUEST_URI']}", //Full URL
            default => NULL,
        };

        return $path;
    }

    /**
     * Determines if a target matches a given path based on a specified rule.
     *
     * @param string $target The target being matched.
     * @param string $rule The pattern rule used to match against the path.
     * @param string $path The path to be checked against the rule.
     * @return bool Returns TRUE if the path matches the rule; otherwise, FALSE.
     * @test
     * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
     * @access protected
     */
    protected function _is_target_match_path(
        string $target,
        string $rule,
        string $path,
    ): bool {

        $b_return = FALSE;
        if(preg_match($rule, $path)) {
            //Matching route found
            $b_return = TRUE;
        }

        return $b_return;
    }

    /**
     * Processes a set of route configurations and attempts to map the current path to a target.
     *
     * @param array<string, array{
     *     source: string,
     *     target: string,
     *     rule: string,
     *     target_type?: string
     * }> $h_routes An array of route configurations where each configuration includes 'source', 'target', 'rule', and optionally 'target_type'.
     * @return errors|string|apps|tasks Returns an error object if no route matches, a string for non-object targets, or an instantiated object for apps or tasks.
     * @test
     * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
     * @access public
     * @throws error When no matching route is found
     */
    public function route(
        array $h_routes,
    ):errors|string|apps|tasks {
        $path = NULL;

        //Iterate through each route configuration
        foreach($h_routes as $route => $h_route) {
            //Skip routes with missing required parameters
            if(
                empty($h_route['source']) or  //Source (what to match)
                empty($h_route['target']) or  //Target (where to route)
                empty($h_route['rule'])       //Rule (matching pattern)
            ) {
                continue;
            }

            //Get path from HTTP request based on source type
            if(empty($path = $this->_get_source_path(source: $h_route['source']))) {
                continue;
            }

            //Check if path matches the rule pattern
            if($this->_is_target_match_path(
                target: $h_route['target'],
                rule: $h_route['rule'],
                path: $path,
            )) {
                    //For non-object targets, return the target directly
                    if (!empty($h_route['target_type']) and $h_route['target_type'] != 'object') {
                        return $h_route['target'];
                    }

                    //For object targets, instantiate and return the object
                    return $this->get_object(cls: $h_route['target']);
            }
        }

        //No matching route found
        return errors\error::create(message: "Failed to route, could not map '$path' to a target.", code: '404');
    }
}