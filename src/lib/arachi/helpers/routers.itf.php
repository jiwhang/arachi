<?php
namespace arachi\helpers\routers;

/**
 * Routers interface for Arachi framework
 *
 * Defines the contract for routing in the Arachi framework.
 * Implementing classes must provide methods for URL and request routing.
 *
 * @package Arachi
 * @subpackage Helpers.Routers
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
use arachi\apps;
use arachi\system\errors;
use arachi\tasks;

interface contracts {

    /**
     * Route request
     *
     * Routes the request to the appropriate handler based on the provided routes.
     * Returns either an error, string, array, app, or task object.
     *
     * @param array<string, array{
     *   pattern: string,
     *   task: string,
     *   method?: string,
     *   content_type?: string,
     *   conditions?: array<string, mixed>
     * }> $h_routes Array of route definitions where:
     *   - pattern: URL pattern to match
     *   - task: Task class to instantiate
     *   - method: Optional HTTP method requirement (GET, POST, etc.)
     *   - content_type: Optional required Content-Type header
     *   - conditions: Optional additional matching conditions
     * @return errors|string|array<string, mixed>|apps|tasks Route handling result:
     *   - errors: If routing fails
     *   - string: If route returns a string response
     *   - array: If route returns structured data
     *   - apps: If route returns an application instance
     *   - tasks: If route returns a task instance
     */
    public function route(
        array $h_routes,
    ): errors|string|apps|tasks;
}