<?php
/**
 * Default Path Configuration for Arachi Framework
 *
 * This file defines the default directory path constants used throughout the Arachi framework.
 * It establishes the directory structure for the application, including paths to
 * the root directory, application directory, web root, configuration files,
 * templates, and vendor libraries.
 *
 * This is the fallback configuration used when no application-specific
 * path configuration is provided.
 *
 * @package Arachi
 * @subpackage Configuration.Paths
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
declare(strict_types=1);
namespace local\config\path;

/**
 * Base directory constant - the project root directory
 * 
 * This is the top-level directory containing the entire project,
 * calculated as 7 directory levels up from this file.
 * 
 * @var string Absolute path to the project root directory
 */
define(__NAMESPACE__ . '\DIR_BASE', dirname(__DIR__, 7));

/**
 * Application directory constant
 * 
 * This is the main application directory containing the application code,
 * calculated as 6 directory levels up from this file.
 * 
 * @var string Absolute path to the application directory
 */
define(__NAMESPACE__ . '\DIR', dirname(__DIR__, 6));

/**
 * Web root directory constant
 * 
 * This is the publicly accessible directory containing web assets and entry points,
 * located in the 'htdocs' subdirectory of the application directory.
 * 
 * @var string Absolute path to the web root directory
 */
define(__NAMESPACE__ . '\DIR_HTDOCS', constant(__NAMESPACE__ . '\DIR') . '/htdocs');

/**
 * Additional directory constants
 * 
 * These constants define paths to important subdirectories within the application:
 * - DIR_ETC: Configuration files directory
 * - DIR_TPL: Template files directory
 * - DIR_VENDOR: Third-party libraries directory
 * 
 * @var string Absolute paths to various application subdirectories
 */
const DIR_ETC = DIR . '/etc';      // Configuration files directory
const DIR_TPL = DIR . '/tpl';      // Template files directory
const DIR_VENDOR = DIR . '/vendor'; // Third-party libraries directory

// This configuration file primarily defines constants using `define()` and `const`.
// It does not return any direct settings as an array, hence an empty array is returned.
return [];