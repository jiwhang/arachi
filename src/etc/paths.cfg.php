<?php
namespace arachi\config\path;

/**
 * Defines base directory.
 * @var string
 */
define(__NAMESPACE__ . '\DIR', dirname(__DIR__, 2));

/**
 * Defines base directory.
 * @var string
 */
define(__NAMESPACE__ . '\DIR_SRC', DIR . '/src');

/**
 * Defines test directory.
 * @var string
 */
define(__NAMESPACE__ . '\DIR_TEST', DIR . '/tests');

/**
 * Defines vendors directory.
 * @var string
 */
define(__NAMESPACE__ . '\DIR_VENDOR', DIR . '/vendor');

/**
 * Defines lib directory.
 * @var string
 */
define(__NAMESPACE__ . '\DIR_SRC_LIB', DIR_SRC . '/lib');

/**
 * Defines bin directory.
 * @var string
 */
define(__NAMESPACE__ . '\DIR_SRC_BIN', DIR_SRC . '/bin');

/**
 * Defines etc directory.
 * @var string
 */
define(__NAMESPACE__ . '\DIR_SRC_ETC', DIR_SRC . '/etc');

/**
 * Defines tpl directory.
 * @var string
 */
define(__NAMESPACE__ . '\DIR_SRC_TPL', DIR_SRC . '/tpl');

return [];
