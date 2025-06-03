<?php
namespace local\config\path;

/**
 * Defines base directory for local.
 * @var string
 */
define(__NAMESPACE__ . '\DIR_BASE', dirname(__DIR__, 7));

/**
 * Defines directory for local.
 * @var string
 */
define(__NAMESPACE__ . '\DIR', dirname(__DIR__, 6));

/**
 * Defines directory for local.
 * @var string
 */
define(__NAMESPACE__ . '\DIR_HTDOCS', constant(__NAMESPACE__ . '\DIR') . '/htdocs');

/**
 *  Defines directory for local.
 *  @var string
 */
const DIR_ETC = DIR . '/etc';
const DIR_TPL = DIR . '/tpl';
const DIR_VENDOR = DIR . '/vendor';

return [];