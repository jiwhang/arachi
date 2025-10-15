<?php
declare(strict_types=1);
namespace arachi\services\dispatchers;

/**
 * Apps Dispatcher Base Class for Arachi Framework
 *
 * This file defines the abstract `apps` dispatcher class, which serves as the base
 * for application-level dispatcher components within the Arachi framework. It extends
 * the core `dispatchers` class and provides a foundation for managing and routing
 * requests to specific applications or application tasks.
 *
 * @package Arachi
 * @subpackage Services.Dispatchers.Apps
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\services\dispatchers;

/**
 * Abstract Base Class for Application Dispatchers
 *
 * This class serves as the foundational parent for all application-specific
 * dispatcher classes in the Arachi framework. It extends the `dispatchers` class,
 * inheriting core dispatcher functionalities, and provides a common structure for
 * implementing logic to route requests to different applications.
 */
abstract class apps
    extends dispatchers {
}
