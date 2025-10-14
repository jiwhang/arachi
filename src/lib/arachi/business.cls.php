<?php
declare(strict_types=1);
/**
 * Business Logic Base Class for Arachi Framework
 *
 * This file defines the abstract base class for all business logic components
 * within the Arachi framework. Business classes encapsulate the core rules
 * and operations of the application domain, providing a structured way to
 * manage data and processes. By extending the core `arachi` class, business
 * components inherit fundamental framework functionalities.
 *
 * @package Arachi
 * @subpackage Business
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
namespace arachi;

use arachi;

/**
 * Abstract Base Class for Business Logic Components
 *
 * This class serves as the foundational parent for all business-related classes
 * in the Arachi framework. It provides a common structure and inherits core
 * framework capabilities, allowing specialized business implementations to build
 * upon a consistent base.
 */
abstract class business
    extends arachi {

}
