<?php
declare(strict_types=1);
namespace system\summaries;

/**
 * Summary Class for Arachi Framework
 *
 * This file defines the `summary` class, which is responsible for collecting
 * and managing high-level summaries of events or messages within the Arachi framework. It extends the base `system\summaries` class and provides a mechanism to
 * associate messages with specific objects, useful for debugging and monitoring
 * application execution flow.
 *
 * @package Arachi
 * @subpackage System.Summaries
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use system\summaries;

/**
 * Summary Class
 *
 * This class extends the abstract `system\summaries` class and provides
 * concrete functionality for creating and managing summary messages.
 * It allows associating messages with specific objects, tracking their
 * class names and a list of messages for each object.
 */
class summary
    extends summaries {

    /**
     * Creates a new summary instance.
     *
     * This constructor immediately writes a summary message, optionally associating
     * it with a specific object. This allows for real-time logging of events
     * or state changes within the application.
     *
     * @param string $message The summary message to record.
     * @param object|null $o_obj An optional object to associate with this summary. Its class name will be recorded.
     */
    /*
    public function __construct(
        string $message,
        ?object $o_obj = NULL,
    ) {

        // Delegate the actual writing of the summary message to the static `write` method.
        self::write(o_obj: $o_obj, message: $message);
    }
    */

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
    public static function write(
        object $o_obj,
        string $message,
    ): void {
        // Check if summary tracking is enabled.
        if(self::$b_keep_summaries) {
            // Generate a unique hash for the object to use as an identifier.
            $hash = spl_object_hash($o_obj);
            // Store the class name of the object.
            self::$ah_summaries[$hash]['name'] = get_class($o_obj);
            // Append the new message to the list of messages for this object.
            self::$ah_summaries[$hash]['a_messages'][] = $message;
        }
    }
}