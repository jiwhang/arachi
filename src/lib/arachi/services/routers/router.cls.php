<?php
declare(strict_types=1);
namespace arachi\services\routers;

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
 * @package arachi\services
 * @subpackage routers
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Jiwhang Kim <jiwhang.kim@truecoder.org>
 */

use arachi\apps;
use arachi\services\routers;
use system\errors;
use arachi\tasks;

/**
 * Router Class
 *
 * Extends the base `routers` class to provide concrete HTTP routing capabilities.
 * It uses a set of predefined rules to determine which application or task
 * should handle an incoming web request.
 */
class router extends \arachi\services\routers {

    /**
     * Extracts path information from the HTTP request based on a specified source type.
     *
     * This method is crucial for flexible routing, allowing the router to match
     * against different parts of the incoming URL (e.g., hostname, path, query string).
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

        // Use a match expression to efficiently determine the path based on the source type.
        $path = match(strtolower($source)) {
            'http_host' => $_SERVER['HTTP_HOST'], // Extracts the host name (e.g., 'example.com').
            'http_path' => parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), // Extracts the path portion (e.g., '/users/profile').
            'http_query' => $_SERVER['QUERY_STRING'], // Extracts the query string (e.g., 'id=123&action=view').
            'http_url' => "{$_SERVER['HTTP_HOST']}/{$_SERVER['REQUEST_URI']}", // Constructs the full URL.
            default => NULL, // Returns NULL for unrecognized source types.
        };

        return $path;
    }

    /**
     * Determines if a target matches a given path based on a specified regular expression rule.
     *
     * This method is a core component of the routing mechanism, allowing flexible pattern matching
     * against various parts of the HTTP request to identify the correct handler.
     *
     * @param string $target The target being matched (e.g., a class name or a string identifier).
     * @param string $rule The regular expression pattern rule used to match against the path.
     * @param string $path The actual path extracted from the HTTP request to be checked against the rule.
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
        // Perform a regular expression match against the path.
        if(preg_match($rule, $path)) {
            // If a match is found, set the return flag to TRUE.
            $b_return = TRUE;
        }

        return $b_return;
    }

    /**
     * Processes a set of route configurations and attempts to map the current HTTP path to a target.
     *
     * This is the main routing method. It iterates through defined routes, extracts relevant
     * path information, and attempts to find a match. Upon a successful match, it either
     * returns a direct target value or instantiates and returns a target object (application/task).
     *
     * @param array<string, array{
     *     source: string,
     *     target: string,
     *     rule: string,
     *     target_type?: string
     * }> $h_routes An associative array of route configurations. Each configuration must include
     *               'source' (what part of the request to match), 'target' (what to return/instantiate),
     *               'rule' (the regex pattern), and optionally 'target_type' ('object' or other).
     * @return errors|string|apps|tasks Returns an error object if no route matches, a string for non-object targets,
     *                                  or an instantiated object (of type `apps` or `tasks`) for object targets.
     * @test
     * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
     * @access public
     * @throws error When no matching route is found after checking all configurations.
     */
    public function route(
        array $h_routes,
    ):errors|string|apps|tasks {
        $path = NULL;

        // Iterate through each defined route configuration to find a match.
        foreach($h_routes as $route => $h_route) {
            // Skip routes that are missing essential parameters, as they are malformed.
            if(
                empty($h_route['source']) or  // The source (e.g., 'http_path') to match against.
                empty($h_route['target']) or  // The target (e.g., class name) to route to.
                empty($h_route['rule'])       // The regular expression rule for matching.
            ) {
                continue;
            }

            // Attempt to get the path information from the HTTP request based on the route's source type.
            if(empty($path = $this->_get_source_path(source: $h_route['source']))) {
                continue;
            }

            // Check if the extracted path matches the route's defined rule pattern.
            if($this->_is_target_match_path(
                target: $h_route['target'],
                rule: $h_route['rule'],
                path: $path,
            )) {
                    // If the target type is not explicitly 'object', return the target string directly.
                    if (!empty($h_route['target_type']) and $h_route['target_type'] != 'object') {
                        return $h_route['target'];
                    }

                    // If the target type is 'object' (or implied), instantiate and return the target class.
                    return $this->get_object(cls: $h_route['target']);
            }
        }

        // If no matching route is found after checking all configurations, return a 404 error.
        return errors\error::create(message: "Failed to route, could not map '$path' to a target.", code: '404');
    }
}