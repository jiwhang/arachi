<?php
namespace arachi\system\errors;

/*
 *
 */

use arachi\system\errors;

class crit
    extends errors {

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
        ]
    ) {

        $h_parent_params = [
            'message' => $h_params['message'] ?? NULL,
            'code' => $h_params['code'] ?? NULL,
            'level' => 'CRIT',
        ];
        parent::__construct($h_parent_params);

        $this->_system_handle_error();
    }

    protected function _system_handle_error(
        array $h_params = [],
        array $h_args = []
    ) {

        parent::_system_handle_error();
        
        exit(1);
    }
}