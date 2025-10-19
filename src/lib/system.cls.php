<?php
declare(strict_types=1);

/**
 * System Base Class for Arachi Framework
 *
 * This file defines the core `system` class, which serves as the central hub
 * for framework-wide functionalities. It manages error handling, process tracking,
 * and provides utility methods for identifying component types and handling events.
 * This class is fundamental to the framework's operation and stability.
 *
 * @package Arachi
 * @subpackage System
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

/**
 * Core System Class
 *
 * The `system` class is a foundational component of the Arachi framework.
 * It provides static properties and methods for managing global state,
 * such as error records, summaries, and registered handlers. It also offers
 * utility functions for type checking error objects and retrieving process information.
 */
class system
    implements
        \system\contracts,
        \system\core\registry\contracts,
        \system\core\summary\contracts {

    use \system\implementations;
    use \system\core\registry\implementations;
    use \system\core\summary\implementations;

}
