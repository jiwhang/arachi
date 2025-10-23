<?php
namespace system;

/**
 * Base error handling class for Arachi framework
 *
 * Provides comprehensive error handling functionality for the Arachi framework.
 * Includes support for multiple error levels (ERROR, WARN, NOTICE, INFO, DEBUG),
 * custom error codes, detailed stack traces, error controller integration,
 * and error handler registration.
 * Serves as the foundation for all error types in the framework.
 *
 * @package Arachi
 * @subpackage System
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

//use system;
use system\errors\crit;
use system\errors\implementations;

/**
 * Abstract error handling class for Arachi framework
 *
 * Provides a comprehensive error handling system with support for:
 * - Multiple error levels (error, warning, notice, info, debug)
 * - Custom error codes for specific error types
 * - Detailed stack trace tracking
 * - Error controller integration
 * - Error handler registration
 *
 * @package Arachi
 * @subpackage System
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 *
 * @extends \system
 */
abstract class errors
    extends \system
    implements errors\contracts {

    use implementations;

    /**
     * @var string|null Error message describing the error
     */
    public ?string $system_error_message = NULL;

    /**
     * @var string|null Error level (e.g., 'error', 'warning', 'critical')
     */
    public ?string $system_error_level = NULL;

    /**
     * @var string|null Optional error code for specific error types
     */
    public ?string $system_error_code = NULL;

    /**
     * @var array<int, array{
     *     file: string|null,
     *     class: string|null,
     *     line: int|null,
     *     function: string|null
     * }> Stack trace information for the error
     */
    protected array $ah_system_error_trace = [];

    protected static array $a_system_error_levels = ['PHP', 'CRIT', 'ERROR', 'WARN', 'NOTICE', 'INFO', 'DEBUG'];

    /**
     * Initialize a new error object
     *
     * Creates a new error object with the specified message, level, and optional code.
     * If error tracking is enabled, stores the error in the system error history.
     * 
     * @param string $message Error message describing the error
     * @param string $level Error level (e.g., 'error', 'warning', 'critical')
     * @param string|null $code Optional error code for specific error types
     * @return void
     */
    public function __construct(
        string $message,
        string $level,
        ?string $code = NULL,
    ) {

        $this->system_error_message = $message;
        $this->system_error_code = $code;
        $this->system_error_level = $level;
        
        if(self::$b_keep_errors) {
            self::$ah_errors[$level][] = [
                'message' => $message,
                'code' => $code,
                'ah_stack' => $this->_system_get_stack(),
            ];
        }
    }

    /**
     * Factory method for creating error objects.
     *
     * @param string $level The error level (e.g., 'crit', 'error', 'warn').
     * @param string $message The error message.
     * @param string|null $code Optional error code.
     * @return errors An error object of the specified level.
     */
    protected static function _create_error(
        string $level,
        string $message,
        ?string $code = null
    ): errors {
        $class_name = self::class . '\\' . strtolower($level);

        if (class_exists($class_name) && is_subclass_of($class_name, self::class)) {
            return new $class_name($message, $code);
        }

        return crit::create(message: "Error level '$level' not found.");
    }

    /**
     * Retrieve detailed stack trace information
     *
     * Gets a formatted array of stack trace information, including:
     * - File names and paths
     * - Class names and methods
     * - Line numbers
     * - Function names
     *
     * @return array<int, array{
     *     file: string|null,
     *     class: string|null,
     *     line: int|null,
     *     function: string|null
     * }> Formatted stack trace information
     */
    protected function _system_get_stack(): array {

        $ah_trace = debug_backtrace();
        $ah_stack = [];
        foreach(array_reverse($ah_trace) as $h_trace) {
            $ah_stack[] = [
                'file' => empty($h_trace['file']) ? NULL : $h_trace['file'],
                'class' => empty($h_trace['class']) ? NULL : $h_trace['class'],
                'line' => empty($h_trace['line']) ? NULL : $h_trace['line'],
                'function' => empty($h_trace['function']) ? NULL : $h_trace['function'],
                //'args' => var_export($h_trace['args'], TRUE),
            ];
        }

        return $ah_stack;
    }

    /**
     * Process and handle the error
     *
     * Handles the error through a multi-step process:
     * 1. Attempts to find a controller method specific to the error level
     * 2. Falls back to registered error handlers for the error level and code
     *
     * @return mixed Result of error handling or '__ERROR_HANDLER_NOT_FOUND__' if no handler found
     */
    protected function _system_handle_error(): mixed {

        $error_level = strtolower($this->system_error_level);
        $method = "arachi_handle_$error_level";
        if(
            $o_controller = self::get_registered(type: 'process', name: 'controller') and
            method_exists($o_controller, $method)
        ) {
            return $o_controller->$method();
        }

        $handler_name = 'error\\' . $error_level;
        if($this->system_error_code) {
            $handler_name .= '\\' . strtoupper($this->system_error_code);
        } else {
            $handler_name .= '\\DEFAULT';
        }

        if($f_handler = self::get_registered(type: 'handler', name: $handler_name)) {
            return $f_handler();
        }

        /*
        if($error_level == 'crit') {
            return "No error handler is registered for the error: '$this->system_error_message'";
        }
        */

        return '__ERROR_' . strtoupper($error_level) . '_HANDLER_NOT_FOUND__';
    }

    /**
     * Get error message
     *
     * Returns the error message associated with this error.
     *
     * @return string The error message
     */
    public function get_message(): string {

        return $this->system_error_message;
    }

    public function get_code(): ?string {

        return $this->system_error_code;
    }

    /**
     * Get the highest severity error level that has occurred.
     *
     * Returns the highest severity error level that has been recorded.
     * The order of severity is CRIT, ERROR, WARN, NOTICE, INFO, DEBUG.
     *
     * @return string|null The highest severity error level, or null if no errors.
     */
    protected static function _get_error_level(): array {

        return self::$a_system_error_levels;
    }

    /**
      *
      *
      *
     */
/*
    protected function _system_exits_controller_process(
        array $h_params = [],
        array $h_args = []
    ) {

        $error_level = strtolower($this->system_error_level);
        $method = "arachi_handle_$error_level";

        if(
            !empty(self::$ho_system_processes['controller']) and
            is_object(self::$ho_system_processes['controller']) and
            is_callable([self::$ho_system_processes['controller'], $method])
        ) {

            return TRUE;
        }

        return FALSE;
    }
 */
    /**
      *
      *
      *
     */
/*
    protected function _system_exits_handler(
        array $h_params = [],
        array $h_args = []
    ) {

        $error_level = strtolower($this->system_error_level);
        $method = "arachi_handle_$error_level";
        
        if(
            !empty(self::$h_system_handlers[$error_level]) and
            is_callable(self::$h_system_handlers[$error_level])
        ) {
            return TRUE;
        }

        return FALSE;
    }
*/
}
