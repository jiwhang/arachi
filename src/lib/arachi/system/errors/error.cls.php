<?php
namespace arachi\system\errors;

/*
 *
 */

use arachi\system\errors;

class error
    extends errors {

    /**
     * @param string $message
     * @param string|null $code
     */
    public function __construct(
        string $message,
        ?string $code = NULL,
    ) {

        parent::__construct(message: $message, level: 'ERROR', code: $code);

        $this->_system_handle_error();
    }

    /**
     * @return mixed
     */
    protected function _system_handle_error(): mixed {

        return parent::_system_handle_error();
    }
}