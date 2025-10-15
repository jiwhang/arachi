<?php
declare(strict_types=1);
namespace arachi\services;

/**
 * Base Dispatcher Class for Arachi Framework
 *
 * This file defines the abstract `dispatchers` class, which serves as the base
 * for all dispatcher components within the Arachi framework. It extends the core
 * `services` class and implements dispatcher contracts, providing a structured
 * foundation for managing and routing requests to appropriate handlers or tasks.
 *
 * @package Arachi
 * @subpackage Services.Dispatchers
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\services;

/**
 * Abstract Base Class for Dispatcher Components
 *
 * This class serves as the foundational parent for all dispatcher-related classes
 * in the Arachi framework. It extends the `services` class, inheriting core
 * service functionalities, and implements the `dispatchers\contracts` interface,
 * ensuring a consistent approach to request dispatching.
 */
abstract class dispatchers
    extends services
    implements dispatchers\contracts {
}