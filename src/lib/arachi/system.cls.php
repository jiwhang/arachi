<?php
declare(strict_types=1);
namespace arachi;

/**
 * System Base Class for Arachi Framework
 *
 * This file defines the core `system` class, which serves as the central hub
 * for framework-wide functionalities. It manages error handling, process tracking,
 * and provides utility methods for identifying component types and handling events.
 * This class is fundamental to the framework's operation and stability.
 *
 * @package Arachi
 * @subpackage System
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
use arachi\system\errors;

/**
 * Core System Class
 *
 * The `system` class is a foundational component of the Arachi framework.
 * It provides static properties and methods for managing global state,
 * such as error records, summaries, and registered handlers. It also offers
 * utility functions for type checking error objects and retrieving process information.
 */
class system implements system\contracts {

    /**
     * @var bool Flag indicating whether to keep records of all errors that occur.
     *           If TRUE, errors are stored in `$ah_errors`.
     */
    static protected bool $b_keep_errors= TRUE;
    /**
     * @var bool Flag indicating whether to keep records of all summaries generated.
     *           If TRUE, summaries are stored in `$ah_summaries`.
     */
    static protected bool $b_keep_summaries = TRUE;
    /**
     * @var array<string, array<int, array<string, mixed>>> Stores all recorded errors, categorized by level.
     */
    static protected array $ah_errors = [];
    /**
     * @var array<string, array<int, array<string, mixed>>> Stores all recorded exceptions, categorized by level.
     */
    static protected array $ah_exceptions = [];
    /**
     * @var array<string, array<string, mixed>> Stores all generated summaries.
     */
    static protected array $ah_summaries = [];
    /**
     * @var array<string, array<string, callable>> Stores registered handlers, categorized by level and code.
     */
    static protected array $h_handlers = [];
    /**
     * @var array<string, object> Stores active process objects, indexed by type.
     */
    static protected array $ho_processes = [];

    /**
     * Constructs a new system instance.
     *
     * Initializes the system with preferences for keeping error and summary records.
     * These settings control whether the system will store detailed logs of events.
     *
     * @param bool $b_keep_errors Whether to enable keeping records of errors. Defaults to TRUE.
     * @param bool $b_keep_summaries Whether to enable keeping records of summaries. Defaults to TRUE.
     */
    public function __construct(
        $b_keep_errors = TRUE,
        $b_keep_summaries = TRUE,
    ) {

        // Set the static flag for keeping error records.
        self::$b_keep_errors = $b_keep_errors;
        // Set the static flag for keeping summary records.
        self::$b_keep_summaries = $b_keep_summaries;
    }

    /**
     * Retrieves the type identifier of the system component.
     *
     * This method extracts the component type from the class name by removing
     * the namespace prefix. For example, `arachi\system\errors` would return `errors`.
     *
     * @return string The system component type as a string.
     */
    protected function _get_type() : string {

        // Split the fully qualified class name by namespace separator.
        $a_types = explode('\\', get_class($this));
        // If the root namespace is 'arachi', return the third segment (e.g., 'system' from 'arachi\system\errors').
        if($a_types[0] == 'arachi') {
            return $a_types[2];
        }

        // Otherwise, return the second segment (e.g., 'system' from 'apps\system').
        return $a_types[1];
    }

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
    public static function register(
        string $type,
        string $name,
        mixed $value
    ): void {
        switch($type) {
            case 'process':
                self::$ho_processes[$name] = $value;
                break;
            case 'handler':
                if (is_callable($value) && str_contains($name, '\\')) {
                    $a_name = explode('\\', $name);
                    $code = array_pop($a_name);
                    $level = implode('\\', $a_name);
                    self::set_handler($level, $value, $code);
                }
                break;
            // Add other component types here in the future.
        }
    }

    /**
     * Checks if the given argument is an instance of `arachi\system\errors\error`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `error`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|errors\error The `error` object if it's an instance, otherwise FALSE.
     */
    public static function is_error(mixed $m_arg) : bool|errors\error {

        // Check if the argument is an instance of the specific error class.
        if($m_arg instanceof errors\error) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * Checks if the given argument is an instance of `arachi\system\errors\warn`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `warn`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|errors\warn The `warn` object if it's an instance, otherwise FALSE.
     */
    public static function is_warning(mixed $m_arg) : bool|errors\warn {

        // Check if the argument is an instance of the specific warning class.
        if($m_arg instanceof errors\warn) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * Checks if the given argument is an instance of `arachi\system\errors\notice`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `notice`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|errors\notice The `notice` object if it's an instance, otherwise FALSE.
     */
    public static function is_notice(mixed $m_arg) : bool|errors\notice  {

        // Check if the argument is an instance of the specific notice class.
        if($m_arg instanceof errors\notice) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * Checks if the given argument is an instance of `arachi\system\errors\info`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `info`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|errors\info The `info` object if it's an instance, otherwise FALSE.
     */
    public static function is_info(mixed $m_arg) : bool|errors\info  {

        // Check if the argument is an instance of the specific info class.
        if($m_arg instanceof errors\info) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * Checks if the given argument is an instance of `arachi\system\errors\debug`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `debug`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|errors\debug The `debug` object if it's an instance, otherwise FALSE.
     */
    public static function is_debug(mixed $m_arg) : bool|errors\debug {

        // Check if the argument is an instance of the specific debug class.
        if($m_arg instanceof debug) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * Checks if the given argument is an instance of `arachi\system\errors\crit`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `crit`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|system\errors\crit The `crit` object if it's an instance, otherwise FALSE.
     */
    public static function is_crit(mixed $m_arg) : bool|errors\crit {

        // Check if the argument is an instance of the specific critical error class.
        if($m_arg instanceof system\errors\crit) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * Retrieves a registered process object by its type.
     *
     * This method allows access to active process instances managed by the system.
     *
     * @param string $type The type identifier of the process to retrieve.
     * @return object|bool The process object if found, or FALSE if no process of that type is registered.
     */
    static public function get_process(
        string $type,
    ) {

        // Check if a process of the given type is registered.
        if(!empty(self::$ho_processes[$type])) {
            return self::$ho_processes[$type];
        }

       return FALSE; // No process found for the given type.
    }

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
    static public function get_handler(
        string $level,
        ?string $code = 'DEFAULT',
    ) : callable|bool {

        // Check if a handler is registered for the specific level and code.
        if(!empty(self::$h_handlers[$level][$code])) {
            return self::$h_handlers[$level][$code];
        }

        /*
        // This commented-out block suggests a potential fallback to a default handler for a given level,
        // if a more specific handler for the code is not found.
        if(!empty(self::$h_handlers[$level])) {
            return self::$h_handlers[$level];
        }
        */

        return FALSE; // No handler found.
    }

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
    static public function set_handler(
        string $level,
        callable $handler,
        string $code = 'DEFAULT',
    ) : callable|bool {

        // Convert the code to uppercase for consistent indexing.
        $code = strtoupper($code);
        // Register the new handler for the specified le
        self::$h_handlers[$level][$code] = $handler;

        /*
        // This commented-out block suggests a potential return of a previously registered handler,
        // or a more complex logic for handling multiple handlers per level.
        if(!empty(self::$h_handlers[$level])) {
            return self::$h_handlers[$level];
        }
        */

        return FALSE; // Currently returns FALSE, but could return the old handler if it existed.
    }

    /**
     * Retrieves all recorded summaries.
     *
     * Summaries provide high-level information about the application's execution flow,
     * useful for debugging and monitoring.
     *
     * @return array<string, array{name: string, a_messages: array<string>}> An array of all recorded summaries.
     */
    public function get_summary() : array {

        // Return the static array containing all recorded summaries.
        return self::$ah_summaries;
    }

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
    public function get_error() : array {

        // Return the static array containing all recorded errors.
        return self::$ah_errors;
    }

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
    public function get_exception() : array {

        // Return the static array containing all recorded exceptions.
        return self::$ah_exceptions;
    }
}