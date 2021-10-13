<?php
namespace arachi\helpers\routers;

/*
 *
 */
use arachi\apps;
use arachi\system\errors;
use arachi\tasks;

interface contracts {

    /**
     * @param array $h_routes
     * @return errors|string|array|apps|tasks
     */
    public function route(
        array $h_routes,
    ): errors|string|array|apps|tasks;
}