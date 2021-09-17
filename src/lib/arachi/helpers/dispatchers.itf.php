<?php
namespace arachi\helpers\dispatchers;

/*
 *
 */
interface contracts {

    public function dispatch(
        array $h_params = [],
        array $h_args = []
    );
}
