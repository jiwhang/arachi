<?php
namespace arachi\system\errors;

/*
 *
 */

use arachi\system\errors;

class crit
    extends errors {

    /**
     * @param string $message
     * @param string|null $code
     */
    public function __construct(
        string $message,
        ?string $code = NULL,
    ) {

        parent::__construct(message: $message, level: 'CRIT', code: $code);

        $this->_system_handle_error();
    }

    /**
     * @return never
     */
    protected function _system_handle_error(): never {

        parent::_system_handle_error();
        
        exit(1);
    }
}