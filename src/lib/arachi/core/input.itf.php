<?php
namespace arachi\core\input;

use arachi\system\errors;

interface contracts {

    /**
     * Get input value
     *
     * Retrieves input data from the specified provider.
     * Supports both single input values and arrays of inputs.
     *
     * @param string $provider Input provider name (default: 'input_provider')
     * @param string|null $input Specific input name to retrieve
     * @param array $a_inputs Array of inputs to retrieve
     * @return mixed Retrieved input value(s)
     */
    public function get_input(
        string $provider = 'input_provider',
        ?string $input = NULL,
        array $a_inputs = [],
    ): mixed;

    /**
     * Set input value
     *
     * Sets input data for the specified input name.
     * Returns TRUE on success or an error object if setting fails.
     *
     * @param mixed|null $value Value to set
     * @param string|null $input Input name to set
     * @param array $h_inputs Array of input values to set
     * @return bool|errors TRUE on success or error object on failure
     */
    public function set_input(
        mixed $value = NULL,
        ?string $input = NULL,
        array $h_inputs = [],
    ): bool|errors;

    /**
     * Merge input values
     *
     * Merges additional input values into the existing input data.
     * Returns TRUE on success or an error object if merging fails.
     *
     * @param string|null $input Input name to merge
     * @param array $value Array of input values to merge
     * @return bool|errors TRUE on success or error object on failure
     */
    public function merge_input(
        ?string $input = NULL,
        array $value = [],
    ): bool|errors;
}