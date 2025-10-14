<?php
declare(strict_types=1);
namespace arachi\system;

/**
 * Summaries Base Class for Arachi Framework
 *
 * This file defines the abstract `summaries` class, which serves as the base
 * for all summary-related components within the Arachi framework. It extends
 * the core `system` class and provides a foundation for collecting and managing
 * high-level information about application execution, useful for debugging and monitoring.
 *
 * @package Arachi
 * @subpackage System
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system;

/**
 * Abstract Base Class for Summary Components
 *
 * This class serves as the foundational parent for all summary-related classes
 * in the Arachi framework. It extends the `system` class and implements the
 * `system\summaries\contracts` interface, ensuring a consistent approach to
 * collecting and reporting application summaries.
 */
abstract class summaries
    extends system
    implements system\summaries\contracts {

}
