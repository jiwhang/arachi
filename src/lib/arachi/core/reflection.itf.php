<?php
namespace arachi\core\reflection;

/*
 *
 */
interface contracts {

    /**
     * @return string
     */
    public function get_cls(): string;

    /**
     * @return string
     */
    public function get_name(): string;

    /**
     * @return string
     */
    public function get_path(): string;

    /**
     * @param string $capability
     * @return bool
     */
    public function capable_of(
        string $capability,
    ): bool;

    /**
      *
      *
      *
      */
    /*
    public function is_instantiable(
        array $h_params = [],
        array $h_args = [
            'cls' => [
                'required' => TRUE,
            ]
        ]
    );
    */

    /**
      *
      *
      *
      */
    public function call_callback(
        string $callback,
        ?string $resource = NULL,
        array $h_params = [],
        ?string $return_as = NULL,
        mixed $m_return = [],
        bool $b_passive = FALSE,
        bool $b_summary = FALSE,
    ): mixed;
}