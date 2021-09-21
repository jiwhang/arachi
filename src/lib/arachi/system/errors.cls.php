<?php
namespace arachi\system;

/*
 *
 */

use arachi\system;

abstract class errors
    extends system {

    public ?string $system_error_message = NULL;
    public ?string $system_error_level = NULL;
    public ?string $system_error_code = NULL;
    protected array $ah_system_error_trace = [];

    /**
      *
      *
      *
      */
    public function __construct(
        array $h_params = [],
        array $h_args = [
            'message' => [
                'required' => TRUE,
            ],
            'code' => [],
            'level' => [
                'required' => TRUE,
            ],
            'm_param' => [],
        ]
    ) {

        $this->system_error_message = $h_params['message'];
        $this->system_error_code = $h_params['code'];
        $this->system_error_level = $h_params['level'];
        
        if(self::$b_system_keep_errors) {
            self::$ah_system_errors[$h_params['level']][] = [
                'message' => $h_params['message'],
                'code' => $h_params['code'] ?? NULL,
                'ah_stack' => $this->_system_get_stack(),
            ];
        }
    }

    /**
      *
      *
      *
      */
    protected function _system_get_stack() {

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
      *
      *
      *
     */
    protected function _system_handle_error(
        array $h_params = [],
        array $h_args = []
    ) {

        $error_level = strtolower($this->system_error_level);
        $method = "arachi_handle_$error_level";
        
        if(
            $o_controller = self::system_get_process(['type' => 'controller']) and
            method_exists($o_controller, $method)
        ) {
            return $o_controller->$method();
        }

        if($f_handler = self::system_get_handler(level: $error_level)) {
            return $f_handler();
        }

        if($error_level == 'crit') {
            echo "No error handler is registered for the error: '$this->system_error_message'";
        }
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