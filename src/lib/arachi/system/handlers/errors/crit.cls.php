<?php
namespace arachi\system\handlers\errors;

use arachi\system\handlers\errors;

class crit
    extends errors {

    function __construct(
        callable $f_handler,
        string $code = 'DEFAULT',
    ) {

        parent::__construct('crit', f_handler: $f_handler, code: $code);
    }
}