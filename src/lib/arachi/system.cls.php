<?php
declare(strict_types=1);
namespace arachi;

/**
 * System base class for Arachi framework
 *
 * Base class for system components in the Arachi framework.
 * Provides core system functionality including error handling,
 * process management, and type identification.
 *
 * @package Arachi
 * @subpackage System
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
use arachi\system\errors;

class system implements system\contracts {

    static protected bool $b_keep_errors= TRUE;
    static protected bool $b_keep_summaries = TRUE;
    static protected array $ah_errors = [];
    static protected array $ah_exceptions = [];
    static protected array $ah_summaries = [];
    static protected array $h_handlers = [];
    static protected array $ho_processes = [];

    /**
     * Construct system instance
     *
     * Creates a new system instance with specified error and summary handling preferences.
     *
     * @param bool $b_keep_errors Whether to keep error records
     * @param bool $b_keep_summaries Whether to keep summary records
     */
    public function __construct(
        $b_keep_errors = TRUE,
        $b_keep_summaries = TRUE,
    ) {

        self::$b_keep_errors = $b_keep_errors;
        self::$b_keep_summaries = $b_keep_summaries;
    }

    /**
     * Get system type
     *
     * Retrieves the type of the system component.
     * Returns the class name without the namespace prefix.
     *
     * @return string System type
     */
    protected function _get_type() : string {

        $a_types = explode('\\', get_class($this));
        if($a_types[0] == 'arachi') {
            return $a_types[2];
        }

        return $a_types[1];
    }

    /**
     * Register system component
     *
     * Registers a system component with the framework.
     * Returns TRUE on success or an error object if registration fails.
     *
     * @return bool|errors TRUE on success or error object on failure
     */
    public static function register() {

    }

    /**
     * @param mixed $m_arg
     * @return bool|error
     */
    public static function is_error(mixed $m_arg) : bool|errors\error {

        //Is this arachi error object?
        if($m_arg instanceof errors\error) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * @param mixed $m_arg
     * @return bool|warn
     */
    public static function is_warning(mixed $m_arg) : bool|errors\warn {

        //Is this arachi error object?
        if($m_arg instanceof errors\warn) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * @param mixed $m_arg
     * @return bool|notice
     */
    public static function is_notice(mixed $m_arg) : bool|errors\notice  {

        //Is this arachi error object?
        if($m_arg instanceof errors\notice) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * @param mixed $m_arg
     * @return bool|info
     */
    public static function is_info(mixed $m_arg) : bool|errors\info  {

        //Is this arachi error object?
        if($m_arg instanceof errors\info) {
            return $m_arg;
        }

        return FALSE;
    }

    public static function is_debug(mixed $m_arg) : bool|errors\debug {

        //Is this arachi error object?
        if($m_arg instanceof debug) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * @param mixed $m_arg
     * @return bool|system\errors\crit
     */
    public static function is_crit(mixed $m_arg) : bool|errors\crit {

        //Is this arachi error object?
        if($m_arg instanceof system\errors\crit) {
            return $m_arg;
        }

        return FALSE;
    }

    static public function get_process(
        string $type,
    ) {

        if(!empty(self::$ho_processes[$type])) {
            return self::$ho_processes[$type];
        }

       return FALSE; 
    }

    /**
     * @param string $level
     * @param string $code
     * @return callable|bool
     */
    static public function get_handler(
        string $level,
        ?string $code = 'DEFAULT',
    ) : callable|bool {

        if(!empty(self::$h_handlers[$level][$code])) {
            return self::$h_handlers[$level][$code];
        }

        /*
        if(!empty(self::$h_handlers[$level])) {
            return self::$h_handlers[$level];
        }
        */

        return FALSE; 
    }

    static public function set_handler(
        string $level,
        callable $handler,
        string $code = 'DEFAULT',
    ) : callable|bool {

        //if(!empty(self::$h_handlers[$level][$code])) {
        $code = strtoupper($code);
        self::$h_handlers[$level][$code] = $handler;
        //}

        /*
        if(!empty(self::$h_handlers[$level])) {
            return self::$h_handlers[$level];
        }
        */

        return FALSE;
    }

    /**
     * @return array<string, array{name: string, a_messages: array<string>}>
     */
    public function get_summary() : array {

        return self::$ah_summaries;
    }

    /**
     * @return array<string, array<int, array{
     *     message: string,
     *     code: string|null,
     *     ah_stack: array<int, array{
     *         file: string|null,
     *         class: string|null,
     *         line: int|null,
     *         function: string|null
     *     }>
     * }>>
     */
    public function get_error() : array {

        return self::$ah_errors;
    }

    /**
     * @return array<string, array<int, array{
     *     message: string,
     *     code: string|null,
     *     ah_stack: array<int, array{
     *         file: string|null,
     *         class: string|null,
     *         line: int|null,
     *         function: string|null
     *     }>
     * }>>
     */
    public function get_exception() : array {

        return self::$ah_exceptions;
    }
}
