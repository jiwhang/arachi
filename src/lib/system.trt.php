<?php
declare(strict_types=1);
namespace system;

use system\errors;
use system\errors\crit;
use system\errors\debug;

/**
 * System Trait Implementations
 *
 * This trait provides the concrete implementations for the methods defined in
 * the `system\contracts` interface. It encapsulates the logic for
 * managing handlers, processes, errors, and other core system functionalities.
 *
 * @package Arachi
 * @subpackage System
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
trait implementations {
    /**
     * @var bool Flag indicating whether to keep records of all errors that occur.
     *           If TRUE, errors are stored in `$ah_errors`.
     */
    static protected bool $b_keep_errors= TRUE;
    /**
     * @var bool Flag indicating whether to keep records of all summaries generated.
     *           If TRUE, summaries are stored in `$ah_summaries`.
     */
    //static protected bool $b_keep_summaries = TRUE;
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
    //static protected array $ah_summaries = [];

    /**
     * @var array<string, callable> Stores registered handlers, indexed by name.
     */
    //static protected array $h_handlers = [];

    /**
     * @var array<string, object> Stores active process objects, indexed by type.
     */
   // static protected array $ho_processes = [];

    static protected array $h_routes = [];

    static protected array $h_paths = [];

    static protected ?string $environment = NULL;

    static protected array $a_system_error_levels = ['PHP', 'CRIT', 'ERROR', 'WARN', 'NOTICE', 'INFO', 'DEBUG'];

    /**
     * Constructs a new system instance.
     *
     * Initializes the system with preferences for keeping error and summary records.
     * These settings control whether the system will store detailed logs of events.
     *
     * @param bool $b_keep_errors Whether to enable keeping records of errors. Defaults to TRUE.
     * @param bool $b_keep_summaries Whether to enable keeping records of summaries. Defaults to TRUE.
     */
    private function __construct(
        $b_keep_errors = TRUE,
        $b_keep_summaries = TRUE,
    ) {

        self::_bootstrap();

        // Set the static flag for keeping error records.
        self::$b_keep_errors = $b_keep_errors;
        // Set the static flag for keeping summary records.
        //self::$b_keep_summaries = $b_keep_summaries;
    }

    static protected function _bootstrap(
        ?string $local_dir = NULL,
        ?string $arachi_dir = NULL,
    ) {

        //set paths
        //load resources
        //load routes



        //load environments

    }

    static protected function _set_path(
        string $name,
        string $path
    ) :bool {

        self::$h_paths[$name] = $path;

        return TRUE;
    }

    static public function get_path(
        string $name,
        string $path
    ) :bool|string {

        if(array_key_exists($name, self::$h_paths)) {
            return self::$h_paths[$name];
        }

        return TRUE;
    }

    static protected function _set_route() {


        self::$h_routes = include_once(LOCAL_DIR . '/etc/routes.cfg.php');

    }

    /**
     * Retrieves the type identifier of the system component.
     *
     * This method extracts the component type from the class name by removing
     * the namespace prefix. For example, `arachi\\system\\errors` would return `errors`.
     *
     * @return string The system component type as a string.
     */
    protected function _get_type() : string {

        // Split the fully qualified class name by namespace separator.
        $a_types = explode('\\', get_class($this));
        // If the root namespace is 'arachi', return the third segment (e.g., 'system' from 'arachi\\system\\errors').
        if($a_types[0] == 'arachi') {
            return $a_types[2];
        }

        // Otherwise, return the second segment (e.g., 'system' from 'apps\\system').
        return $a_types[1];
    }

    public static function request_service() {

        
    }

    /**
     * Checks if the given argument is an instance of `arachi\\system\\errors\\error`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `error`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|errors\\error The `error` object if it's an instance, otherwise FALSE.
     */
    public static function is_error(mixed $m_arg) : bool|errors\error {

        // Check if the argument is an instance of the specific error class.
        if($m_arg instanceof errors\error) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * Checks if the given argument is an instance of `arachi\\system\\errors\\warn`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `warn`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|errors\\warn The `warn` object if it's an instance, otherwise FALSE.
     */
    public static function is_warning(mixed $m_arg) : bool|errors\warn {

        // Check if the argument is an instance of the specific warning class.
        if($m_arg instanceof errors\warn) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * Checks if the given argument is an instance of `arachi\\system\\errors\\notice`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `notice`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|errors\\notice The `notice` object if it's an instance, otherwise FALSE.
     */
    public static function is_notice(mixed $m_arg) : bool|errors\notice  {

        // Check if the argument is an instance of the specific notice class.
        if($m_arg instanceof errors\notice) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * Checks if the given argument is an instance of `arachi\\system\\errors\\info`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `info`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|errors\\info The `info` object if it's an instance, otherwise FALSE.
     */
    public static function is_info(mixed $m_arg) : bool|errors\info  {

        // Check if the argument is an instance of the specific info class.
        if($m_arg instanceof errors\info) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * Checks if the given argument is an instance of `arachi\\system\\errors\\debug`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `debug`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|errors\\debug The `debug` object if it's an instance, otherwise FALSE.
     */
    public static function is_debug(mixed $m_arg) : bool|errors\debug {

        // Check if the argument is an instance of the specific debug class.
        if($m_arg instanceof debug) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * Checks if the given argument is an instance of `arachi\\system\\errors\\crit`.
     *
     * This utility method provides a standardized way to determine if a variable
     * holds a framework-specific error object of type `crit`.
     *
     * @param mixed $m_arg The argument to check.
     * @return bool|system\\errors\\crit The `crit` object if it's an instance, otherwise FALSE.
     */
    public static function is_crit(mixed $m_arg) : bool|errors\crit {

        // Check if the argument is an instance of the specific critical error class.
        if($m_arg instanceof crit) {
            return $m_arg;
        }

        return FALSE;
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
    public static function get_error() : array {

        // Return the static array containing all recorded errors.
        return self::$ah_errors;
    }

    public static function get_error_level(): array {

        return self::$a_system_error_levels;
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