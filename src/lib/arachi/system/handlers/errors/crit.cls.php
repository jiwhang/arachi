<?php
namespace arachi\system\handlers\errors;

use arachi\system\handlers\errors;

class crit
    extends errors {

    function __construct(
        callable $f_handler,
    ) {

        parent::__construct('crit', $f_handler);
    }
}