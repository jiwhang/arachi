<?php
namespace arachi;

/*
 *
 */
class system {

    static protected bool $b_system_keep_errors= TRUE;
    static protected bool $b_system_keep_summaries = TRUE;
    static protected array $ah_system_errors = [];
    static protected array $ah_system_summaries = [];
    static protected array $h_system_handlers = [];
    static protected array $ho_system_processes = [];

    /**
      *
      *
      *
      */
    public function __construct(
        $h_params = [],
        $h_args = [
            'b_keep_errors' => [],
            'b_keep_summaries' => [],
        ]
    ) {

        self::$b_system_keep_errors = $h_params['b_keep_errors'] ?? TRUE;
        self::$b_system_keep_summaries = $h_params['b_keep_summaries'] ?? TRUE;

    }

    /**
      *
      *
      *
      */
      protected function _system_get_type() : string {

        $a_types = explode('\\', get_class($this));
        if($a_types[0] == 'arachi') {
            return $a_types[2];
        }

        return $a_types[1];
    }

    public static function system_is_error(mixed $m_arg) : bool|\arachi\system\errors\error {

        //Is this arachi error object?
        if($m_arg instanceof \arachi\system\errors\error) {
            return $m_arg;
        }

        return FALSE;
    }

    public static function system_is_warning(mixed $m_arg) : bool|\arachi\system\errors\warn {

        //Is this arachi error object?
        if($m_arg instanceof \arachi\system\errors\warn) {
            return $m_arg;
        }

        return FALSE;
    }

    public static function system_is_notice(mixed $m_arg) : bool|\arachi\system\errors\notice  {

        //Is this arachi error object?
        if($m_arg instanceof \arachi\system\errors\notice) {
            return $m_arg;
        }

        return FALSE;
    }

    public static function system_is_info(mixed $m_arg) : bool|\arachi\system\errors\info  {

        //Is this arachi error object?
        if($m_arg instanceof \arachi\system\errors\info) {
            return $m_arg;
        }

        return FALSE;
    }

    public static function system_is_debug(mixed $m_arg) : bool|\arachi\system\errors\debug {

        //Is this arachi error object?
        if($m_arg instanceof \arachi\system\errors\debug) {
            return $m_arg;
        }

        return FALSE;
    }

    static public function system_get_process(
        array $h_params = [],
        array $h_args = [
            'type' => [
                'required' => TRUE,
            ],
        ]
    ) {

        if(!empty(self::$ho_system_processes[$h_params['type']])) {
            return self::$ho_system_processes[$h_params['type']];
        }

       return FALSE; 
    }

    static public function system_get_handler(string $level) : callable|bool {

        if(!empty(self::$h_system_handlers[$level])) {
            return self::$h_system_handlers[$level];
        }

        return FALSE; 
    }
    public function arachi_get_summary() : array {

        return self::$ah_system_summaries;
    }

    public function arachi_get_error() : array {

        return self::$ah_system_errors;
    }
}