<?php
/**
 * Default Environment Configuration for Arachi Framework
 *
 * This file defines the default environment settings for the Arachi framework.
 * It configures PHP runtime behavior and framework-specific environment variables.
 * This is the fallback configuration used when no application-specific
 * environment configuration is provided.
 *
 * @package Arachi
 * @subpackage Configuration.Environment
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
namespace arachi\config\environment;

// Disable PHP error display in the browser
// This is a security measure for production environments
ini_set('display_errors', FALSE);

// Disable framework performance profiling
// This global variable controls whether performance metrics are collected and displayed
$GLOBALS['\arachi\config\environment\DISPLAY_PROFILE'] = FALSE;

// Return empty array as environment settings are applied directly via ini_set and globals
return [];
