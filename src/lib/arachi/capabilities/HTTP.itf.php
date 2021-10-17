<?php
namespace arachi\capabilities\HTTP;

/*
 *
 */
use arachi\system\errors;

interface contracts {

    /**
     * @return int
     */
    public function HTTP_get_response_code(): int;

    /**
     * @return errors|array
     */
    public function HTTP_get_header(): errors|array;

    /**
     * @return errors|string
     */
    public function HTTP_get_content(): errors|string;

    /**
     * @return string
     */
    public function HTTP_get_scheme(): string;

    /**
     * @param string $query_string
     * @param string|null $method
     * @return bool|string|errors
     */
    public function HTTP_query_string_exists(
        string $query_string,
        string $method = NULL,
    ): bool|string|errors;

    /**
     * @return array
     */
    public function HTTP_get_query_string(): array;

    /**
     * @return errors|bool
     */
    public function HTTP_load_query_string(): errors|bool;

    /**
     * @param array $h_query_strings
     * @return errors|bool
     */
    public  function HTTP_merge_query_string(
        array $h_query_strings,
    ): errors|bool;
}