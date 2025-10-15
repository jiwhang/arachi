<?php
namespace arachi\services\routers;

/**
 * Routers Interface for Arachi Framework
 *
 * This file defines the `contracts` interface for routing functionality within
 * the Arachi framework. It specifies the methods that any class implementing
 * routing capabilities must provide, ensuring a consistent API for mapping
 * incoming requests to appropriate handlers or tasks.
 *
 * @package Arachi
 * @subpackage Services.Routers
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\apps;
use arachi\system\errors;
use arachi\tasks;

/**
 * Routers Contracts Interface
 *
 * This interface defines the contract for classes that handle request routing.
 * Implementations must provide a `route` method that maps incoming requests
 * (based on URL patterns, HTTP methods, and other conditions) to specific
 * application components (tasks or applications).
 */
interface contracts {

    /**
     * Routes the incoming request to the appropriate handler based on provided route definitions.
     *
     * This method is the core of the routing mechanism. It takes a collection of route
     * definitions and attempts to find a match for the current request. Upon a successful
     * match, it returns the corresponding handler (which could be a string, an array,
     * an application object, or a task object).
     *
     * @param array<string, array{
     *   pattern: string,
     *   task: string,
     *   method?: string,
     *   content_type?: string,
     *   conditions?: array<string, mixed>
     * }> $h_routes An associative array of route definitions. Each definition specifies:
     *   - `pattern`: The URL pattern (typically a regular expression) to match against the request.
     *   - `task`: The class name of the task to instantiate if this route matches.
     *   - `method`: An optional HTTP method requirement (e.g., 'GET', 'POST').
     *   - `content_type`: An optional required Content-Type header for the request.
     *   - `conditions`: Optional additional matching conditions.
     * @return errors|string|array<string, mixed>|apps|tasks The result of the route handling:
     *   - `errors`: If routing fails or no matching route is found.
     *   - `string`: If the route returns a direct string response (e.g., a redirect URL).
     *   - `array`: If the route returns structured data.
     *   - `apps`: If the route resolves to an application instance.
     *   - `tasks`: If the route resolves to a task instance.
     */
    public function route(
        array $h_routes,
    ): errors|string|apps|tasks;
}