<?php
namespace arachi\capabilities\executable;

/**
 * Executable interface for Arachi framework
 *
 * Defines the contract for executable components in the Arachi framework.
 * Implementing classes must provide methods for executing operations.
 *
 * @package Arachi
 * @subpackage Capabilities.Executable
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
use arachi\system\errors;

interface contracts {

    /**
     * Execute the component
     *
     * Executes the main operation of the component.
     * Returns TRUE on success or an error object if execution fails.
     *
     * @return bool|errors TRUE on success or error object on failure
     */
    public function execute(): errors|bool;
}