<?php
declare(strict_types=1);
namespace arachi\system;

/**
 * Summaries base class for Arachi framework
 *
 * Abstract base class for summary components in the Arachi framework.
 * Extends the system class to provide summary-specific functionality.
 *
 * @package Arachi
 * @subpackage System
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system;

abstract class summaries
    extends system
    implements system\summaries\contracts {

}