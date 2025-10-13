<?php
namespace arachi\system\summaries;

/**
 * Interface for summary components in the Arachi framework.
 *
 * @package Arachi
 * @subpackage System
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
interface contracts {

    /**
     * Writes a summary message for a given object.
     *
     * @param object $o_obj The object to summarize.
     * @param string $message The summary message.
     * @return void
     */
    public static function write(
        object $o_obj,
        string $message,
    ): void;

}