<?php
namespace arachi\helpers;

/**
 * Base router class for Arachi framework
 *
 * Abstract base class for router components in the Arachi framework.
 * Extends the core helpers class and implements router contracts.
 * Used for managing and routing requests to appropriate handlers.
 *
 * @package Arachi
 * @subpackage Helpers.Routers
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\helpers;
use arachi\helpers\routers\contracts;

abstract class routers
    extends helpers
    implements contracts {

}