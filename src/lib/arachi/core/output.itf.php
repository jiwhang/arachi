<?php
namespace arachi\core\output;

/*
 *
 */
use arachi\system\errors;

interface contracts {

    /**
     * @param string|null $output
     * @param array $a_outputs
     * @return mixed
     */
    public function get_output(
        ?string  $output = NULL,
        array $a_outputs = [],
    ): mixed;

    /**
     * @param string|null $output
     * @param mixed|null $value
     * @param array $h_output
     * @return bool|errors
     */
    public function set_output(
        ?string $output = NULL,
        mixed $value = NULL,
        array $h_output = [],
    ): bool|errors;

    /**
     * @param string|null $output
     * @param mixed|null $value
     * @param array $h_output
     * @return bool|errors
     */
    public function append_output(
        ?string $output = NULL,
        mixed $value = NULL,
        array $h_output = [],
    ): bool|errors;

    /**
     * @param string|null $output
     * @param mixed|null $value
     * @return bool|errors
     */
    public function merge_output(
        ?string $output = NULL,
        mixed $value = NULL,
    ): bool|errors;
}