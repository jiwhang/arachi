<?php
namespace arachi\core\helper;

/*
 *
 */
interface contracts {

    /*
    public function arachi_create_slug(
        array $h_params = [],
        array $h_args = [
            'name' => [
                'required' => TRUE,
            ],
        ]
    );
    */

    /**
     * @param string $cls
     * @param array $h_params
     * @param array $a_inherited_properties
     * @return object
     */
    public function get_object(
        string $cls,
        array $h_params = [],
        array $a_inherited_properties = [],
    ): object;
}