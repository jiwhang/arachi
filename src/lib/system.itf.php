<?php
namespace system;

use system\errors;

/**
 * Interface for the core system class of the Arachi framework.
 *
 * Defines the contract for core system functionality, including error handling,
 * process management, and type identification.
 *
 * @package Arachi
 * @subpackage System
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

/**
 * System Contracts Interface
 *
 * This interface defines the contract for the core system component of the Arachi framework.
 * Implementations must provide methods for registering system components, checking error types,
 * managing processes, and handling global error/event handlers. It ensures a standardized
 * way to interact with the framework's foundational services.
 */
interface contracts {




    /**
     * Retrieves all recorded errors, categorized by their level.
     *
     * This method provides access to detailed information about errors that have
     * occurred during the application's execution, useful for debugging.
     *
     * @return array<string, array<int, array{
     *     message: string,
     *     code: string|null,
     *     ah_stack: array<int, array{
     *         file: string|null,
     *         class: string|null,
     *         line: int|null,
     *         function: string|null
     *     }>
     * }>> An associative array of errors, grouped by error level.
     */
    public static function get_error() : array;

    /**
     * Retrieves all recorded exceptions, categorized by their level.
     *
     * This method provides access to detailed information about exceptions that have
     * been caught and recorded during the application's execution, useful for debugging.
     *
     * @return array<string, array<int, array{
     *     message: string,
     *     code: string|null,
     *     ah_stack: array<int, array{
     *         file: string|null,
     *         class: string|null,
     *         line: int|null,
     *         function: string|null
     *     }>
     * }>> An associative array of exceptions, grouped by exception level.
     */
    public function get_exception() : array;
}