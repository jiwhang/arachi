<?php
/**
 * Framework Path Configuration for Arachi Framework
 *
 * This file defines the directory path constants used throughout the Arachi framework.
 * It establishes the directory structure for the framework itself, including paths to
 * the framework root, source code, libraries, binaries, configuration files,
 * templates, tests, and vendor libraries.
 *
 * These paths are used by the framework to locate its own components and resources.
 * They differ from the application paths defined in local/paths.cfg.php, which are
 * used to locate application-specific resources.
 *
 * @package Arachi
 * @subpackage Configuration.Paths
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
declare(strict_types=1);
namespace arachi\config\path;

/**
 * Framework base directory constant
 * 
 * This is the root directory of the Arachi framework,
 * calculated as 2 directory levels up from this file.
 * 
 * @var string Absolute path to the framework root directory
 */
define(__NAMESPACE__ . '\DIR', dirname(__DIR__, 2));

/**
 * Source code directory constant
 * 
 * This is the main directory containing the framework source code,
 * located in the 'src' subdirectory of the framework root.
 * 
 * @var string Absolute path to the source code directory
 */
const DIR_SRC = DIR . '/src';

/**
 * Tests directory constant
 * 
 * This directory contains the framework's test suite,
 * located in the 'tests' subdirectory of the framework root.
 * 
 * @var string Absolute path to the tests directory
 */
const DIR_TEST = DIR . '/tests';

/**
 * Documentation directory constant
 * 
 * This directory contains the framework's documentation files,
 * located in the 'docs' subdirectory of the framework root.
 * 
 * @var string Absolute path to the documentation directory
 */
const DIR_DOCS = DIR . '/docs';

/**
 * Binary directory constant
 * 
 * This directory contains executable binaries and scripts
 * located in the 'bin' subdirectory of the framework root.
 * 
 * @var string Absolute path to the binaries directory
 */
const DIR_BIN = DIR . '/bin';

/**
 * Web root directory constant
 * 
 * This is the document root for the web server,
 * located in the 'htdocs' subdirectory of the framework root.
 * 
 * @var string Absolute path to the web root directory
 */
const DIR_HTDOCS = DIR . '/htdocs';

/**
 * Configuration directory constant
 * 
 * This directory contains framework configuration files,
 * located in the 'etc' subdirectory of the framework root.
 * 
 * @var string Absolute path to the configuration directory
 */
const DIR_ETC = DIR . '/etc';
/**
 * Vendor libraries directory constant
 * 
 * This directory contains third-party libraries used by the framework,
 * located in the 'vendor' subdirectory of the framework root.
 * 
 * @var string Absolute path to the vendor libraries directory
 */
const DIR_VENDOR = DIR . '/vendor';

/**
 * Library directory constant
 * 
 * This directory contains the framework's core library files,
 * located in the 'lib' subdirectory of the source directory.
 * 
 * @var string Absolute path to the library directory
 */
const DIR_SRC_LIB = DIR_SRC . '/lib';

/**
 * Binary directory constant
 * 
 * This directory contains executable scripts and binaries for the framework,
 * located in the 'bin' subdirectory of the source directory.
 * 
 * @var string Absolute path to the binary directory
 */
const DIR_SRC_BIN = DIR . '/bin';

/**
 * Configuration directory constant
 * 
 * This directory contains framework configuration files,
 * located in the 'etc' subdirectory of the source directory.
 * 
 * @var string Absolute path to the configuration directory
 */
const DIR_SRC_ETC = DIR_SRC . '/etc';

/**
 * Templates directory constant
 * 
 * This directory contains framework template files,
 * located in the 'tpl' subdirectory of the source directory.
 * 
 * @var string Absolute path to the templates directory
 */
const DIR_SRC_TPL = DIR_SRC . '/tpl';


// This configuration file primarily defines constants using `define()` and `const`.
// It does not return any direct settings as an array, hence an empty array is returned.
return [];