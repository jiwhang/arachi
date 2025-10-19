<?php
declare(strict_types=1);
namespace system\core\summary;

/**
 * Summary Interface
 *
 * Defines the contract for summary components in the Arachi framework.
 *
 * @package Arachi
 * @subpackage System\Core
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
interface contracts {
    /**
     * Writes a summary message for a given object.
     *
     * This static method records a summary message, associating it with a specific
     * object (identified by its hash). If summary tracking is enabled (`$b_keep_summaries`),
     * the message is stored in the static `$ah_summaries` array, grouped by the object.
     *
     * @param object $o_obj The object to associate the summary with. Its class name will be used.
     * @param string $message The summary message to record.
     * @return void
     */
    public static function write_summary(
        object $o_obj,
        string $message,
    ): bool;
}