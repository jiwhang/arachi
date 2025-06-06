<?php
/**
 * Default Resources Configuration for Arachi Framework
 *
 * This file defines the default resource configurations used by the Arachi framework's
 * dependency injection system. It specifies how various framework components should be
 * instantiated and what properties they should inherit.
 *
 * Resources are organized hierarchically by type and name, with each resource definition
 * specifying the class to instantiate and any properties to be inherited from the parent.
 *
 * This is the fallback configuration used when no application-specific
 * resource configuration is provided.
 *
 * @package Arachi
 * @subpackage Configuration.Resources
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
namespace local\config\resource;

return [
    // Helper resources section
    // These resources provide utility functionality to the framework
    'helpers/routers' => [
        // Default router implementation
        'default' => [
            // Class to instantiate when this resource is requested
            'cls' => '\arachi\helpers\routers\router',

            // Properties to inherit from the parent object
            // - 'input': Allows the router to access input data
            // - 'resource': Allows the router to access other resources
            'a_inherited_properties' => ['input', 'resource'],
        ],
    ],
];
