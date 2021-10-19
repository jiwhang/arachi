<?php
namespace arachi\capabilities\HTTP;

use arachi\system\errors;
use arachi\system\errors\crit;

trait implementations {

    /**
     * @return errors|string
     */
    public function HTTP_get_content(): errors|string {

        return $this->get_output(output: 'HTTP_content');
    }

    /**
     * @return array|mixed
     */
    public function HTTP_get_header(): errors|array {

        return $this->get_output(output: 'a_HTTP_headers') ?? [];
    }

    public function HTTP_get_query_string(): array {

        return $this->get_output(output: 'h_HTTP_query_strings') ?? [];
    }

    /**
     * @return int
     */
    public function HTTP_get_response_code(): int {

        return $this->get_output(output: 'HTTP_response_code');
    }

    /**
     * @return string
     */
    public function HTTP_get_scheme(): string {

        if(
            (!empty($_SERVER['HTTPS']) and strtolower($_SERVER['HTTPS']) != 'off') or
            (!empty($_SERVER['SERVER_PORT']) and ($_SERVER['SERVER_PORT'] == 443))
        ) {
            return 'https';
        }

        return 'http';
    }

    public function HTTP_load_query_string(): errors|bool {

        $h_HTTP_query_strings = [
            'get' => $_GET,
            'post' => $_POST,
        ];

        $this->HTTP_set_query_string(h_query_strings: $h_HTTP_query_strings);

        return TRUE;
    }

    public function HTTP_merge_query_string(
        array $h_query_strings,
    ): errors|bool {

        $this->merge_output(
            output: 'h_HTTP_query_strings',
            value: $h_query_strings,
        );

        return TRUE;
    }

    /**
     * @param array|string[] $a_values
     * @param string $query_string
     * @return bool|string|errors
     */
    public function HTTP_query_string_exists(
        string $query_string,
        string $method = NULL,
    ): bool|string|errors {

        $h_HTTP_query_strings = $this->HTTP_get_query_string();
        if(empty($method)) {
            foreach($h_HTTP_query_strings as $method => $h_HTTP_query_string) {
                if(
                    isset($h_HTTP_query_string[$query_string]) and
                    $h_HTTP_query_string[$query_string] !== ''
                ) {
                    return $h_HTTP_query_string[$query_string];
                }
            }

            return FALSE;
        }

        //'' is considered as not existing.
        if(
            isset($h_HTTP_query_strings[$method][$query_string]) and
            $h_HTTP_query_strings[$method][$query_string] !== ''
        ) {
            return $h_HTTP_query_strings[$method][$query_string];
        }

        return FALSE;
    }

    public function HTTP_set_query_string(
        array $h_query_strings,
    ): bool|errors {

        $this->set_output(
            output: 'h_HTTP_query_strings',
            value: $h_query_strings,
        );

        return TRUE;
    }

    /**
     * @param string $header
     * @return errors|bool
     */
    protected function _HTTP_append_header(
        string $header,
    ): errors|bool {

        $this->append_output(output: 'a_HTTP_headers', value: $header);

        return TRUE;
    }

    /**
     * @return errors|bool
     */
    protected function _HTTP_dispatch_content(): errors|bool {

        $HTTP_content = $this->HTTP_get_content();

        echo $HTTP_content;

        return TRUE;
    }

    /**
     * @return errors|bool
     */
    protected function _HTTP_dispatch_header(): errors|bool {

        //Get response code
        if(empty($HTTP_response_code = $this->HTTP_get_response_code())) {
            return new crit(message: 'Cannot dispatch HTTP header: response code is not set.');
        }
        http_response_code($HTTP_response_code);

        //Get other headers.
        $a_HTTP_headers = $this->HTTP_get_header();

        //Set all the other headers.
        foreach($a_HTTP_headers as $http_header) {
            header($http_header);
        }

        return TRUE;
    }

    /**
     * @param string $content
     * @return errors|bool
     */
    protected function _HTTP_set_content(
        string $content,
    ): errors|bool {

        return $this->set_output(output: 'HTTP_content', value: $content);
    }

    /**
     * @param string $a_headers
     * @return errors|bool
     */
    protected function _HTTP_set_header(
        string $a_headers,
    ): errors|bool {

        $this->set_output(output: 'a_HTTP_headers', value: $a_headers);

        return TRUE;
    }

    /**
     * @param int $code
     * @return errors|bool
     */
    protected function _HTTP_set_response_code(
        int $code,
    ): errors|bool {

        $this->set_output(output: 'HTTP_response_code', value: $code);

        return TRUE;
    }

    protected function _HTTP_validate_query_string(
        array $h_params = [],
        array $h_args = [
            'method' => [
                'required' => TRUE,
                'a_values' => ['get', 'post'],
            ],
            'query_string' => [
                'required' => TRUE,
            ],
            'required' => [],
            'type' => [
                'a_values' => ['string', 'number', 'array'],
            ],
            'size_min' => [
                'type' => 'number',
            ],
            'size_max' => [
                'type' => 'number',
            ],
        ],
        array $h_rules = [
            'at_least_one' => ['required', 'type', 'size_min', 'size_max'],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $h_HTTP_query_strings = $this->HTTP_get_query_string();
        $ah_messages = [];
        //Required?
        if(!empty($h_params['required'])) {
            //The query string does not exist.
            if(!$this->HTTP_query_string_exists(
                query_string: $h_params['query_string'],
                method: $h_params['method'],
            )) {
                $ah_messages[] = [
                    'alert' => 'danger',
                    'level' => 'error',
                    'message' => "The required query string '{$h_params['query_string']}' is missing.",
                    'query_string' => $h_params['query_string'],
                ];
            }
        }

        if(!empty($h_params['type'])) {
            if(!(TRUE === ($m_return = $this->_HTTP_validate_query_string_type(
                    [
                        'method' => $h_params['method'],
                        'query_string' => $h_params['query_string'],
                        'type' => $h_params['type'],
                    ]
                )))) {
                $ah_messages = $ah_messages + $m_return;
            }
        }

        if(isset($h_params['size_min']) or isset($h_params['size_max'])) {
            unset($h_params['required']);
            if(!(TRUE === ($m_return = $this->_HTTP_validate_query_string_size($h_params)))) {
                $ah_messages = $ah_messages + $m_return;
            }
        }

        return $ah_messages ?: TRUE;
    }

    protected function _HTTP_validate_query_string_size(
        array $h_params = [],
        array $h_args = [
            'query_string' => [
                'required' => TRUE,
            ],
            'method' => [
                'required' => TRUE,
                'a_values' => ['get', 'post'],
            ],
            'type' => [
                'required' => TRUE,
                'a_values' => ['string', 'number', 'array'],
            ],
            'size_min' => [
                'type' => 'number',
            ],
            'size_max' => [
                'type' => 'number',
            ],
        ],
        array $h_rules = [
            'at_least_one' => ['size_min', 'size_max'],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $h_HTTP_query_strings = $this->HTTP_get_query_string();

        //The query string does not exist.
        if(!$this->HTTP_query_string_exists(
            query_string: $h_params['query_string'],
            method: $h_params['method'],
        )) {
            return TRUE;
        }

        $query_string_value = $h_HTTP_query_strings[$h_params['method']][$h_params['query_string']];

        $ah_messages = [];
        switch($h_params['type']) {
            case 'string':
                if(isset($h_params['size_max'])) {
                    if(strlen($query_string_value) > $h_params['size_max']) {
                        //return FALSE;
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$h_params['query_string']}' = '$query_string_value' has more than {$h_params['size_max']} characters."];
                    }
                }
                if(isset($h_params['size_min'])) {
                    if(strlen($query_string_value) < $h_params['size_min']) {
                        //return FALSE;
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$h_params['query_string']}' = '$query_string_value' has less than {$h_params['size_min']} characters."];
                    }
                }
                break;
            case 'number':
                if(isset($h_params['size_max'])) {
                    if($query_string_value > $h_params['size_max']) {
                        //return FALSE;
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$h_params['query_string']}' = $query_string_value is bigger than {$h_params['size_max']}."];
                    }
                }
                if(isset($h_params['size_min'])) {
                    if($query_string_value < $h_params['size_min']) {
                        //return FALSE;
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$h_params['query_string']}' = $query_string_value is smaller than {$h_params['size_min']}."];
                    }
                }
                break;
            case 'array':
                if(isset($h_params['size_max'])) {
                    if(count($query_string_value) > $h_params['size_max']) {
                        //return FALSE;
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$h_params['query_string']}' = " . print_r($query_string_value, TRUE) . " has more than than {$h_params['size_max']} elements."];
                    }
                }
                if(isset($h_params['size_min'])) {
                    if(count($query_string_value) < $h_params['size_min']) {
                        //return FALSE;
                        $ah_messages[] = ['alert' => 'danger', 'level' => 'error', 'message' => "The query string '{$h_params['query_string']}' = " . print_r($query_string_value, TRUE) . " has less than {$h_params['size_min']} elements."];
                    }
                }
                break;
        }

        return $ah_messages ?: TRUE;
    }

    protected function _HTTP_validate_query_string_type(
        array $h_params = [],
        array $h_args = [
            'method' => [
                'required' => TRUE,
                'a_values' => ['get', 'post'],
            ],
            'query_string' => [
                'required' => TRUE,
            ],
            'type' => [
                'required' => TRUE,
                'a_values' => ['string', 'number', 'array', 'date'],
            ],
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);

        $h_HTTP_query_strings = $this->HTTP_get_query_string();

        //The query string does not exist.
        if(!$this->HTTP_query_string_exists(
            query_string: $h_params['query_string'],
            method: $h_params['method'],
        )) {
            return TRUE;
        }

        switch($h_params['type']) {
            case 'string':
                if(is_string($h_HTTP_query_strings[$h_params['method']][$h_params['query_string']])) {
                    return TRUE;
                }

                return [['alert' => 'danger', 'level' => 'error', 'message' => "Query string '{$h_params['query_string']}' must be a string.", 'query_string' => $h_params['query_string']]];
                break;
            case 'number':
                if(is_numeric($h_HTTP_query_strings[$h_params['method']][$h_params['query_string']])) {
                    return TRUE;
                }

                return [['alert' => 'danger', 'level' => 'error', 'message' => "Query string '{$h_params['query_string']}' must be a number.", 'query_string' => $h_params['query_string']]];
                break;
            case 'array':
                if(is_array($h_HTTP_query_strings[$h_params['method']][$h_params['query_string']])) {
                    return TRUE;
                }

                return [['alert' => 'danger', 'level' => 'error', 'message' => "Query string '{$h_params['query_string']}' must be an array.", 'query_string' => $h_params['query_string']]];
                break;
            default:
                return new crit(message: "Cannot validate type of the query string '{$h_params['query_string']}', type '{$h_params['type']}' is unknown.");
                break;
        }

        return FALSE;
    }
    /*
    protected function _arachi_upload_HTTP_file(
        array $h_params = [],
        array $h_args = [
            'h_file' => [
                'required' => TRUE,
            ],
            'name' => [
                'required' => TRUE,
            ],
            'path' => [
                'required' => TRUE,
            ]
        ]
    ) {

        $this->_validate_param(['h_params' => &$h_params, 'h_args' => $h_args]);
}

        if(empty($h_params['h_file']['name']) or empty($h_params['h_file']['tmp_name'])) {
            return new \arachi\system\errors\error(['message' => "File 'name' or 'tmp_name' not set."]);
        }

        //Extract extension of the uploaded file.
        $h_pathinfo = pathinfo($h_params['h_file']['name']);
        $extension = empty($h_pathinfo['extension']) ? NULL : ".{$h_pathinfo['extension']}";

        //Create a file name.
        $file = "{$h_params['path']}/{$h_params['name']}$extension";

        //Move the uploaded file to the correct path.
        if (move_uploaded_file($h_params['h_file']['tmp_name'], $file)) {
            //$url =  __FNC_SCHEDULE_DIR_HTDOC_UPLOAD_IMG__ . "/$name";
            //return $url;
            return TRUE;
        }

        return new \arachi\system\errors\error(['message' => "Failed to upload '{$h_params['field']}'."]);
    }
     */
}