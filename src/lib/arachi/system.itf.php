<?php
namespace arachi\system;

use arachi\system\errors;
use arachi\system\errors\debug;
use arachi\system\errors\error;
use arachi\system\errors\info;
use arachi\system\errors\notice;
use arachi\system\errors\warn;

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
     * Registers a system component with the framework.
     *
     * This method provides a generic way to register various components,
     * such as processes, handlers, or other services, into the system's
     * static registry for global access.
     *
     * @param string $type The type of component to register (e.g., 'process', 'handler').
     * @param string $name The name or key to identify the component.
     * @param mixed $value The component itself to register (e.g., an object, a callable).
     * @return void
     */
    public static function register(string $type, string $name, mixed $value): void;

    /**
     * Checks if the given argument is an instance of `arachi\system\errors\error`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `error`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|errors\error The `error` object if it's an instance, otherwise FALSE.
     */
    public static function is_error(mixed $m_arg) : bool|errors\error;

    /**
     * Checks if the given argument is an instance of `arachi\system\errors\warn`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `warn`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|errors\warn The `warn` object if it's an instance, otherwise FALSE.
     */
    public static function is_warning(mixed $m_arg) : bool|errors\warn;

    /**
     * Checks if the given argument is an instance of `arachi\system\errors\notice`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `notice`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|errors\notice The `notice` object if it's an instance, otherwise FALSE.
     */
    public static function is_notice(mixed $m_arg) : bool|errors\notice;

    /**
     * Checks if the given argument is an instance of `arachi\system\errors\info`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `info`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|errors\info The `info` object if it's an instance, otherwise FALSE.
     */
    public static function is_info(mixed $m_arg) : bool|errors\info;

    /**
     * Checks if the given argument is an instance of `arachi\system\errors\debug`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `debug`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|errors\debug The `debug` object if it's an instance, otherwise FALSE.
     */
    public static function is_debug(mixed $m_arg) : bool|errors\debug;

    /**
     * Checks if the given argument is an instance of `arachi\system\errors\crit`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `crit`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|errors\crit The `crit` object if it's an instance, otherwise FALSE.
     */
    public static function is_crit(mixed $m_arg) : bool|errors\crit;

    /**
     * Retrieves a registered process object by its type.
     *
     * This method allows access to active process instances managed by the system.
     *
     * @param string $type The type identifier of the process to retrieve.
     * @return mixed The process object if found, or FALSE if no process of that type is registered.
     */
    public static function get_process(string $type);

    /**
     * Retrieves a registered handler for a specific error level and code.
     *
     * This method provides access to custom error or event handlers that have been
     * registered with the system. It allows for flexible and extensible error management.
     *
     * @param string $level The error level (e.g., 'warn', 'error', 'crit').
     * @param string|null $code The specific error code. Defaults to 'DEFAULT'.
     * @return callable|bool The registered handler (a callable function) if found, otherwise FALSE.
     */
    public static function get_handler(string $level, ?string $code = 'DEFAULT') : callable|bool;

    /**
     * Registers a handler for a specific error level and code.
     *
     * This method allows custom functions or methods to be associated with particular
     * error levels and codes, enabling tailored responses to different types of events.
     *
     * @param string $level The error level (e.g., 'warn', 'error', 'crit') for which to register the handler.
     * @param callable $handler The callable function or method that will handle the event.
     * @param string $code The specific error code to associate with the handler. Defaults to 'DEFAULT'.
     * @return callable|bool The previously registered handler if one existed, otherwise FALSE.
     */
    public static function set_handler(string $level, callable $handler, string $code = 'DEFAULT') : callable|bool;

    /**
     * Retrieves all recorded summaries.
     *
     * Summaries provide high-level information about the application's execution flow,
     * useful for debugging and monitoring.
     *
     * @return array<string, array{name: string, a_messages: array<string>}> An array of all recorded summaries.
     */
    public function get_summary() : array;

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
    public function get_error() : array;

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
