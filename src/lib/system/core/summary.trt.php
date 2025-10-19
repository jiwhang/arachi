<?php
declare(strict_types=1);
namespace system\core\summary;

/**
 * Summary Trait
 *
 * Provides the implementation for the summary interface.
 *
 * @package Arachi
 * @subpackage System\Core
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
trait implementations {

    /**
     * @var bool Flag indicating whether to keep records of all summaries generated.
     *           If TRUE, summaries are stored in `$ah_summaries`.
     */
    static protected bool $b_keep_summaries = TRUE;
    
    /**
     * @var array<string, array<string, mixed>> Stores all generated summaries.
     */
    static protected array $ah_summaries = [];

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
    ): bool {
        // Check if summary tracking is enabled.
        if(self::$b_keep_summaries) {
            // Generate a unique hash for the object to use as an identifier.
            $hash = spl_object_hash($o_obj);
            // Store the class name of the object.
            self::$ah_summaries[$hash]['name'] = get_class($o_obj);
            // Append the new message to the list of messages for this object.
            self::$ah_summaries[$hash]['a_messages'][] = $message;
        }

        return TRUE;
    }

    /**
     * Retrieves all recorded summaries.
     *
     * Summaries provide high-level information about the application's execution flow,
     * useful for debugging and monitoring.
     *
     * @return array<string, array{name: string, a_messages: array<string>}> An array of all recorded summaries.
     */
    public static function get_summary() : array {

        // Return the static array containing all recorded summaries.
        return self::$ah_summaries;
    }
}