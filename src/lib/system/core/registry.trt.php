<?php
declare(strict_types=1);
namespace system\core\registry;

/**
 * Registry Trait
 *
 * Provides the implementation for the registry interface.
 *
 * @package Arachi
 * @subpackage System\Core
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
trait implementations {

    /**
     * @var array<string, callable> Stores registered handlers, indexed by name.
     */
    static protected array $h_handlers = [];
    /**
     * @var array<string, object> Stores active process objects, indexed by type.
     */
    static protected array $ho_processes = [];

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
    ): void {
        switch($type) {
            case 'process':
                if (is_object($value)) {
                    self::_set_process(name: $name, process: $value);
                }
                break;
            case 'handler':
                if (is_callable($value)) {
                    self::_set_handler(name: $name, handler: $value);
                }
                break;
            // Add other component types here in the future.
        }
    }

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
    ): void {
        switch($type) {
            case 'process':
                self::_delete_process(name: $name);
                break;
            case 'handler':
                self::_delete_handler(name: $name);
                break;
        }
    }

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
    public static function get_registered(string $type, string $name): mixed {
        switch($type) {
            case 'process':
                return self::_get_process(type: $name);
            case 'handler':
                return self::_get_handler(name: $name);
        }
        return FALSE;
    }

    /**
     * Retrieves a registered process object by its type.
     *
     * This method allows access to active process instances managed by the system.
     *
     * @param string $type The type identifier of the process to retrieve.
     * @return object|bool The process object if found, or FALSE if no process of that type is registered.
     */
    static protected function _get_process(
        string $type,
    ) {

        // Check if a process of the given type is registered.
        if(!empty(self::$ho_processes[$type])) {
            return self::$ho_processes[$type];
        }

       return FALSE; // No process found for the given type.
    }

    /**
     * Retrieves a registered handler by its full name.
     *
     * This method provides access to custom error or event handlers that have been
     * registered with the system. It allows for flexible and extensible error management.
     *
     * @param string $name The full name of the handler to retrieve.
     * @return callable|bool The registered handler (a callable function) if found, otherwise FALSE.
     */
    static protected function _get_handler(
        string $name
    ) : callable|bool {
        return self::$h_handlers[$name] ?? FALSE;
    }

    /**
     * Registers a handler by its full name.
     *
     * This method allows custom functions or methods to be associated with a unique
     * name, enabling tailored responses to different types of events.
     *
     * @param string $name The full name to associate with the handler.
     * @param callable $handler The callable function or method that will handle the event.
     * @return callable|bool The previously registered handler if one existed, otherwise FALSE.
     */
    static protected function _set_handler(
        string $name,
        callable $handler
    ) : callable|bool {

        $old_handler = self::$h_handlers[$name] ?? FALSE;
        self::$h_handlers[$name] = $handler;
        return $old_handler;
    }

    /**
     * Registers a process by its name.
     *
     * @param string $name The name of the process to register.
     * @param object $process The process object to register.
     * @return void
     */
    static protected function _set_process(string $name, object $process): void {

        self::$ho_processes[$name] = $process;
    }

}