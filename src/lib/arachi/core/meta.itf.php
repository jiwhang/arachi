<?php

namespace arachi\core\meta;

use arachi\system\errors;

interface contracts {

    /**
     * @param string|null $meta
     * @param array $a_meta
     * @param array $h_meta
     * @return mixed
     */
    public function get_meta(
        ?string $meta = NULL,
        array $a_meta = [],
        array $h_meta = [],
    ): mixed;

    /**
     * @param string|null $meta
     * @param mixed|null $value
     * @param array $h_meta
     * @return bool|errors
     */
    public function set_meta(
        ?string $meta = NULL,
        mixed $value = NULL,
        array $h_meta = [],
    ): bool|errors;

    /**
     * @param string|null $meta
     * @param mixed|null $value
     * @return bool|errors
     */
    public function append_meta(
        ?string $meta = NULL,
        mixed $value = NULL,
    ): bool|errors;
}