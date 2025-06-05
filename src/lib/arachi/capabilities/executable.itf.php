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
     * Execute the object's phases
     * 
     * Main execution method that runs through all enabled phases in sequence.
     * Tracks execution time and status, and handles phase results.
     * 
     * The execution flow follows these steps:
     * 1. Start execution time tracking
     * 2. Run through all phases in sequence
     * 3. End execution time tracking
     * 4. Log execution details
     * 5. Return success or failure
     *
     * @return errors|bool TRUE on successful execution, error object on failure
     */
    public function execute(): errors|bool;
}
