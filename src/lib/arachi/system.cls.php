<?php
namespace arachi;

/*
 *
 */
use arachi\system\errors;
use arachi\system\errors\debug;
use arachi\system\errors\error;
use arachi\system\errors\info;
use arachi\system\errors\notice;
use arachi\system\errors\warn;

class system {

    static protected bool $b_keep_errors= TRUE;
    static protected bool $b_keep_summaries = TRUE;
    static protected array $ah_errors = [];
    static protected array $ah_summaries = [];
    static protected array $h_handlers = [];
    static protected array $ho_processes = [];

    public function __construct(
        $b_keep_errors = TRUE,
        $b_keep_summaries = TRUE,
    ) {

        self::$b_keep_errors = $b_keep_errors;
        self::$b_keep_summaries = $b_keep_summaries;
    }

    /**
     * @return string
     */
    protected function _get_type() : string {

        $a_types = explode('\\', get_class($this));
        if($a_types[0] == 'arachi') {
            return $a_types[2];
        }

        return $a_types[1];
    }

    public static function register(

    ) : bool|errors {

    }

    /**
     * @param mixed $m_arg
     * @return bool|error
     */
    public static function is_error(mixed $m_arg) : bool|error {

        //Is this arachi error object?
        if($m_arg instanceof error) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * @param mixed $m_arg
     * @return bool|warn
     */
    public static function is_warning(mixed $m_arg) : bool|warn {

        //Is this arachi error object?
        if($m_arg instanceof warn) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * @param mixed $m_arg
     * @return bool|notice
     */
    public static function is_notice(mixed $m_arg) : bool|notice  {

        //Is this arachi error object?
        if($m_arg instanceof notice) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * @param mixed $m_arg
     * @return bool|info
     */
    public static function is_info(mixed $m_arg) : bool|info  {

        //Is this arachi error object?
        if($m_arg instanceof info) {
            return $m_arg;
        }

        return FALSE;
    }

    /**
     * @param mixed $m_arg
     * @return bool|debug
     */
    public static function is_debug(mixed $m_arg) : bool|debug {

        //Is this arachi error object?
        if($m_arg instanceof debug) {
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
     * @return callable|bool
     */
    static public function get_handler(string $level) : callable|bool {

        if(!empty(self::$h_handlers[$level])) {
            return self::$h_handlers[$level];
        }

        return FALSE; 
    }

    /**
     * @return array
     */
    public function get_summary() : array {

        return self::$ah_summaries;
    }

    /**
     * @return array
     */
    public function get_error() : array {

        return self::$ah_errors;
    }
}