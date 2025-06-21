<?php
namespace arachi\system\summaries;

/**
 * Summary class for Arachi framework
 *
 * Class for creating and managing summary messages in the Arachi framework.
 * Extends the system class to provide summary-specific functionality.
 *
 * @package Arachi
 * @subpackage System.Summaries
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */

use arachi\system;

class summary
    extends system{

    /**
     * @var array<string, array{
     *     name: string,
     *     a_messages: array<int, string>
     * }> Array mapping object hashes to their class names and associated messages
     */
    protected static array $ah_summaries = [];

    /**
     * Create summary instance
     *
     * Creates a new summary instance associated with an object and message.
     * Stores the summary if summaries are enabled.
     *
     * @param object $o_obj Object to associate with the summary
     * @param string $message Summary message
     */
    public function __construct(
        object $o_obj,
        string $message,
    ) {
        // Call parent constructor with default values
        parent::__construct(TRUE, TRUE);

        if(self::$b_keep_summaries) {
            $hash = spl_object_hash($o_obj);
            self::$ah_summaries[$hash]['name'] = get_class($o_obj);
            self::$ah_summaries[$hash]['a_messages'][] = $message;
        }
    }
}
