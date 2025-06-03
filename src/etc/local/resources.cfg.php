<?php
namespace local\config\resource;

return [
    //helpers
    'helpers/routers' => [
        'default' => [
            'cls' => '\arachi\helpers\routers\router',
            'a_inherited_properties' => ['input', 'resource'],
        ],
    ],
];
