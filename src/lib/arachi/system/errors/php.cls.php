<?php
namespace arachi\system\errors;

/*
 *
 */

use arachi\system\errors;

class php
    extends errors {

    /**
     * @var array<int, string> Map of PHP error type codes to their string representations
     */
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

    /**
     * @param string $message
     * @param string|null $code
     */
    public function __construct(
        string $message,
        ?string $code = NULL,
    ) {

        if(!empty($code) and !empty(self::H_PHP_ERROR_TYPES[$code])) {
            $code = self::H_PHP_ERROR_TYPES[$code];
        }

        parent::__construct(message: "$code:\n$message", level: 'PHP', code: $code);

        $this->_system_handle_error();
    }

    /**
     * @return mixed
     */
    protected function _system_handle_error(): mixed {

        return parent::_system_handle_error();
    }
}