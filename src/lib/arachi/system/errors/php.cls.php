<?php
namespace arachi\system\errors;

/*
 *
 */

use arachi\system\errors;

class php
    extends errors {

    const H_PHP_ERROR_TYPES = [
        1 => 'ERROR',
        2 => 'WARNING',
        4 => 'PARSE',
        8 => 'NOTICE',
        16 => 'CORE_ERROR',
        32 => 'CORE_WARNING',
        64 => 'COMPILE_ERROR',
        128 => 'COMPILE_WARNING',
        256 => 'USER_ERROR',
        512 => 'USER_WARNING',
        1024 => 'USER_NOTICE',
        2048 => 'STRICT',
        4096 => 'RECOVERABLE_ERROR',
        8192 => 'DEPRECATED',
        16384 => 'USER_DEPRECATED',
    ];

    public function __construct(
        array $h_params = [],
        array $h_args = [
            'message' => [
                'required' => TRUE,
            ],
            'code' => [],
        ]
    ) {

        $code= NULL;
        if(!empty($h_params['code']) and !empty(self::H_PHP_ERROR_TYPES[$h_params['code']])) {
            $code = self::H_PHP_ERROR_TYPES[$h_params['code']];
        }

        $h_parent_params = [
            'message' => "$code:\n{$h_params['message']}",
            'code' => $code,
            'level' => 'PHP',
        ];

        parent::__construct($h_parent_params);

        $this->_system_handle_error();
    }

    protected function _system_handle_error(
        array $h_params = [],
        array $h_args = []
    ) {

        parent::_system_handle_error();
    }
}