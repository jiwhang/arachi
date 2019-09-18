<?php
namespace arachi;

/*
 *
 */
class system {

    static protected $b_system_keep_errors= TRUE;
    static protected $b_system_keep_summaries = TRUE;
    static protected $ah_system_errors = [];
    static protected $ah_system_summaries = [];
    static protected $h_system_handlers = [];
    static protected $ho_system_processes = [];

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
    protected function _system_get_type(
        array $h_params = [],
        array $h_args = []
    ) {

        $a_types = explode('\\', get_class($this));
        if($a_types[0] == 'arachi') {
            return $a_types[2];
        }
        return $a_types[1];
    }

    public static function system_is_error($m_arg) {

        //Is this arachi error object?
        if($m_arg instanceof \arachi\system\errors\error) {
            return $m_arg;
        }

        return FALSE;
    }

    public static function system_is_warning($m_arg) {

        //Is this arachi error object?
        if($m_arg instanceof \arachi\system\errors\warning) {
            return $m_arg;
        }

        return FALSE;
    }

    public static function system_is_notice($m_arg) {

        //Is this arachi error object?
        if($m_arg instanceof \arachi\system\errors\notice) {
            return $m_arg;
        }

        return FALSE;
    }

    public static function system_is_info($m_arg) {

        //Is this arachi error object?
        if($m_arg instanceof \arachi\system\errors\info) {
            return $m_arg;
        }

        return FALSE;
    }

    public static function system_is_debug($m_arg) {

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

    static public function system_get_handler(
        array $h_params = [],
        array $h_args = [
            'level' => [
                'required' => TRUE,
            ],
        ]
    ) {

        if(!empty(self::$h_system_handlers[$h_params['level']])) {
            return self::$h_system_handlers[$h_params['level']];
        }

        return FALSE; 
    }

    public function arachi_get_summary(
        array $h_params = [],
        array $h_args = []
    ) {

        return self::$ah_system_summaries;
    }

    public function arachi_get_error(
        array $h_params = [],
        array $h_args = []
    ) {

        return self::$ah_system_errors;
    }
}
