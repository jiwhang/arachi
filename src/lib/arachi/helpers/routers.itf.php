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
     * @param array $h_routes Array of route definitions
     * @return errors|string|array|apps|tasks Route handling result
     */
    public function route(
        array $h_routes,
    ): errors|string|array|apps|tasks;
}