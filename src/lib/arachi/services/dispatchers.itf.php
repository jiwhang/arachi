<?php
namespace arachi\services\dispatchers;

/**
 * Dispatchers Interface for Arachi Framework
 *
 * This file defines the `contracts` interface for event dispatching within
 * the Arachi framework. It specifies the methods that any class implementing
 * dispatcher capabilities must provide, ensuring a consistent API for
 * managing and routing events or actions to appropriate handlers.
 *
 * @package Arachi
 * @subpackage Services.Dispatchers
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

/**
 * Dispatchers Contracts Interface
 *
 * This interface defines the contract for classes that dispatch events or actions.
 * Implementations must provide a `dispatch` method that orchestrates the routing
 * of events to registered handlers, ensuring a standardized approach to event management.
 */
interface contracts {

    /**
     * Dispatches an event or action to registered handlers.
     *
     * This method is the core of the dispatcher's functionality, responsible
     * for taking an event or action and routing it to the appropriate handler(s).
     *
     * @return mixed The result of the dispatch operation, which can vary depending on the event and handlers.
     */
    public function dispatch();
}