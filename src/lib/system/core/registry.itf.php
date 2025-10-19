<?php
declare(strict_types=1);
namespace system\core\registry;

/**
 * Registry Interface
 *
 * Defines the contract for registry components in the Arachi framework.
 *
 * @package Arachi
 * @subpackage System\Core
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
interface contracts {
    /**
     * Registers a system component with the framework.
     *
     * This method provides a generic way to register various components,
     * such as processes, handlers, or other services, into the system's
     * static registry for global access.
     *
     * @param string $type The type of component to register (e.g., 'process', 'handler').
     * @param string $name The name or key to identify the component.
     * @param mixed $value The component itself to register (e.g., an object, a callable).
     * @return void
     */
    public static function register(
        string $type,
        string $name,
        mixed $value
    ): void;

    /**
     * Unregisters a system component from the framework.
     *
     * This method provides a generic way to unregister various components,
     * such as processes or handlers, from the system's static registry.
     *
     * @param string $type The type of component to unregister (e.g., 'process', 'handler').
     * @param string $name The name or key that identifies the component.
     * @return void
     */
    public static function unregister(
        string $type,
        string $name
    ): void;

    /**
     * Retrieves a component from the system registry.
     *
     * This method provides a generic way to retrieve various components,
     * such as processes or handlers, from the system's static registry.
     *
     * @param string $type The type of component to retrieve (e.g., 'process', 'handler').
     * @param string $name The name or key that identifies the component.
     * @return mixed The component if found, or FALSE otherwise.
     */
    public static function get_registered(
        string $type,
        string $name
    ): mixed;
}