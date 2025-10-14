<?php
declare(strict_types=1);
namespace arachi\system\summaries;

/**
 * Summary class for Arachi framework
 *
 * Represents a summary of events or messages in the Arachi framework.
 * Extends the base system class and provides functionality for creating
 * and managing summary messages.
 *
 * @package Arachi
 * @subpackage System.Summaries
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system;

class summary
    extends system\summaries {

    /**
     * Create summary instance
     *
     * Creates a new summary instance with the specified message and optional object.
     * If an object is provided, its class name is included in the summary.
     *
     * @param object|null $o_obj Optional object to associate with the summary
     * @param string $message Summary message
     */
    public function __construct(
        string $message,
        ?object $o_obj = NULL,
    ) {

        self::write(o_obj: $o_obj, message: $message);
    }

    /**
     * Write a summary message
     *
     * Writes a summary message for a given object. If summary tracking is enabled,
     * the message is stored in the static summaries array.
     *
     * @param object $o_obj The object to summarize
     * @param string $message The summary message
     * @return void
     */
    public static function write(
        object $o_obj,
        string $message,
    ): void {
        if(self::$b_keep_summaries) {
            $hash = spl_object_hash($o_obj);
            self::$ah_summaries[$hash]['name'] = get_class($o_obj);
            self::$ah_summaries[$hash]['a_messages'][] = $message;
        }
    }
}
