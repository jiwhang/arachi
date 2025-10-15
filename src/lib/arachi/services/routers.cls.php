<?php
declare(strict_types=1);
namespace arachi\services;

/**
 * Base Router Class for Arachi Framework
 *
 * This file defines the abstract `routers` class, which serves as the base
 * for all router components within the Arachi framework. It extends the core
 * `services` class and implements router contracts, providing a structured
 * foundation for managing and routing requests to appropriate handlers or tasks.
 *
 * @package Arachi
 * @subpackage Services.Routers
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\services;

/**
 * Abstract Base Class for Router Components
 *
 * This class serves as the foundational parent for all router-related classes
 * in the Arachi framework. It extends the `services` class, inheriting core
 * service functionalities, and implements the `routers\contracts` interface,
 * ensuring a consistent approach to request routing.
 */
abstract class routers
    extends services
    implements routers\contracts {

}