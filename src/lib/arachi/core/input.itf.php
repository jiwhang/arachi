<?php
namespace arachi\core\input;

use arachi\system\errors;

interface contracts {

    /**
     * @param string $provider
     * @param string|null $input
     * @param array $a_inputs
     * @return mixed
     */
    public function get_input(
        string $provider = 'input_provider',
        ?string $input = NULL,
        array $a_inputs = [],
    ): mixed;

    /**
     * @param mixed|null $value
     * @param string|null $input
     * @param array $h_inputs
     * @return bool|errors
     */
    public function set_input(
        mixed $value = NULL,
        ?string $input = NULL,
        array $h_inputs = [],
    ): bool|errors;

    /**
     * @param string|null $input
     * @param array $value
     * @return bool|errors
     */
    public function merge_input(
        ?string $input = NULL,
        array $value = [],
    ): bool|errors;
}