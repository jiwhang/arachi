<?php
namespace arachi\capabilities\executable;

/**
 * Executable Interface for Arachi Framework
 *
 * This file defines the `contracts` interface for executable components within
 * the Arachi framework. It specifies the methods that any class implementing
 * executable capabilities must provide, ensuring a consistent API for managing
 * and executing structured operations or tasks.
 *
 * @package Arachi
 * @subpackage Capabilities.Executable
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system\errors;

/**
 * Executable Contracts Interface
 *
 * This interface defines the contract for classes that are designed to be
 * executed through a structured lifecycle. Implementations must provide an
 * `execute` method that orchestrates the various phases of an operation,
 * handling execution flow, status tracking, and error conditions.
 */
interface contracts {

    /**
     * Executes the object's defined phases in a structured sequence.
     *
     * This is the main entry point for running an executable object. It orchestrates
     * the execution of all enabled phases, tracks performance metrics, and handles
     * overall success or failure of the execution flow.
     *
     * @return errors|bool TRUE on successful execution of all phases, or an error object on failure of any phase.
     */
    public function execute(): errors|bool;
}