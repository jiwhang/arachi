<?php
namespace arachi;

/*
 *
 */

use arachi;
use arachi\capabilities\executable\contracts;
use arachi\capabilities\executable\implementations;

abstract class tasks
    extends arachi
    implements contracts {

    use implementations;

/*
    public function __construct(array $h_params = []) {

        if(!empty($h_params['h_config'])) {

            
        }

    }
 */

}