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

/**
 * Summaries Contracts Interface
 *
 * This interface defines the contract for classes that manage application summaries.
 * Implementations must provide a method for writing summary messages, ensuring
 * a standardized approach to collecting and reporting high-level information
 * about application execution.
 */
interface contracts {

    /**
     * Writes a summary message for a given object.
     *
     * This method is responsible for recording a summary message, typically
     * associated with a specific object, to provide high-level insights
     * into application events or states.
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
