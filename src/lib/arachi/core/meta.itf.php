<?php

namespace arachi\core\meta;

use arachi\system\errors;

interface contracts {

    /**
     * Get metadata
     *
     * Retrieves metadata values from the specified meta key.
     * Supports both single and multiple metadata retrieval.
     *
     * @param string|null $meta Specific meta key to retrieve
     * @param array $a_meta Array of meta keys to retrieve
     * @param array $h_meta Additional metadata parameters
     * @return mixed Retrieved metadata value(s)
     */
    public function get_meta(
        ?string $meta = NULL,
        array $a_meta = [],
        array $h_meta = [],
    ): mixed;

    /**
     * Set metadata
     *
     * Sets metadata values for the specified meta key.
     * Returns TRUE on success or an error object if setting fails.
     *
     * @param string|null $meta Meta key to set
     * @param mixed|null $value Value to set
     * @param array $h_meta Additional metadata parameters
     * @return bool|errors TRUE on success or error object on failure
     */
    public function set_meta(
        ?string $meta = NULL,
        mixed $value = NULL,
        array $h_meta = [],
    ): bool|errors;

    /**
     * Append metadata
     *
     * Appends additional metadata values to the existing metadata.
     * Returns TRUE on success or an error object if appending fails.
     *
     * @param string|null $meta Meta key to append to
     * @param mixed|null $value Value to append
     * @return bool|errors TRUE on success or error object on failure
     */
    public function append_meta(
        ?string $meta = NULL,
        mixed $value = NULL,
    ): bool|errors;
}