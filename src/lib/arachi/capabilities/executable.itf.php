<?php
namespace arachi\capabilities\executable;

/*
 *
 */
use arachi\system\errors;

interface contracts {

    /**
     * @return errors|bool
     */
    public function execute(): errors|bool;
}