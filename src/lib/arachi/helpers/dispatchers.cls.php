<?php
declare(strict_types=1);
namespace arachi\helpers;

/**
 * Base dispatcher class for Arachi framework
 *
 * Abstract base class for dispatcher components in the Arachi framework.
 * Extends the core helpers class and implements dispatcher contracts.
 * Used for managing and dispatching requests to appropriate handlers.
 *
 * @package Arachi
 * @subpackage Helpers.Dispatchers
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\helpers;

abstract class dispatchers
    extends helpers
    implements dispatchers\contracts {
}