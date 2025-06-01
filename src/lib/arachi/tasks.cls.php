<?php
namespace arachi;

/**
 * Tasks base class for Arachi framework
 *
 * Abstract base class for tasks in the Arachi framework.
 * Extends the core arachi class and implements executable capabilities.
 * Provides task-specific functionality including execution handling.
 *
 * @package Arachi
 * @subpackage Tasks
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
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