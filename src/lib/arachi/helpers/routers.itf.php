<?php
namespace arachi\helpers\routers;

/*
 *
 */
interface contracts {

    public function route(
        array $h_params = [],
        array $h_args = []
    );
}
