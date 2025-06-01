<?php
namespace arachi\helpers\dispatchers;

/**
 * Dispatchers interface for Arachi framework
 *
 * Defines the contract for event dispatching in the Arachi framework.
 * Implementing classes must provide methods for dispatching events and actions.
 *
 * @package Arachi
 * @subpackage Helpers.Dispatchers
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
interface contracts {

    /**
     * Dispatch event
     *
     * Dispatches an event or action to registered handlers.
     *
     * @return mixed Result of dispatch operation
     */
    public function dispatch();
}