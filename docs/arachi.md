## Overview

The Arachi framework's core logic resides within `/srv/www/arachi.truecoder.org/vendor/arachi/arachi/src/lib/`. This directory contains the main framework files and subdirectories.
A key component of the framework is the `system` module, located at `/srv/www/arachi.truecoder.org/vendor/arachi/arachi/src/lib/arachi/system`, which provides essential services like error handling and process management that the rest of the framework runs on.

# Arachi PHP Framework

## Introduction

Arachi is a modular, capability-driven PHP framework designed for building high-performance web applications and command-line tasks. Its architecture emphasizes a clear separation of concerns, a structured request lifecycle, and component-based design, making it both flexible and extensible.

The framework is built on modern PHP principles (requiring PHP 8.4+) and leverages powerful components like Laravel's `illuminate/database` for robust database operations.

## Core Philosophy

The core philosophy of Arachi revolves around a few key concepts. The framework doesn't follow a single, textbook design pattern but is a sophisticated hybrid that creatively combines several established patterns to create its unique architecture.

*   **Capabilities & Composition over Inheritance**: Functionalities are encapsulated in reusable traits known as "capabilities" (e.g., `HTTP`, `executable`, `persistable`). This is a strong example of favoring composition over deep inheritance. Classes are built by composing the functionalities they need, making the design highly modular and less rigid than a traditional inheritance hierarchy.

*   **Separation of Concerns**: The framework strictly separates high-level application flow (`Apps`), business logic (`Tasks`), and reusable utilities (`Services`). This makes the codebase clean, maintainable, and easy to test.

*   **Structured Lifecycle (Chain of Responsibility)**: Core components follow a well-defined, ten-phase `Executable Lifecycle` (e.g., `_initialize`, `_authenticate`, `_implement`, `_complete`). This is a clear implementation of the Chain of Responsibility or Pipeline pattern, ensuring that execution is predictable and consistent.

*   **Front Controller**: The entire web request flow is a classic example of the Front Controller pattern. All requests are funneled through a single entry point (`htdocs/index.php`), which handles initialization and then delegates responsibility to the `Dispatcher`.

*   **Service Locator**: The `arachi\system\processes\process` manager is a simple implementation of the Service Locator pattern. The `Dispatcher` registers the main `App` object, and other components can then "locate" this central service without being directly coupled to the `Dispatcher`.

*   **Strategy Pattern**: The relationship between an `App` and a `Task` resembles the Strategy pattern. The `App` acts as the "Context," and based on the routing, it chooses a specific `Task` (the "Strategy") to execute the core business logic.

*   **Error Handling**: Arachi uses a non-exception-based error handling system. Methods return `error` objects on failure, promoting a clear and explicit error-checking workflow.

## Naming Conventions

Arachi follows a strict set of naming conventions to ensure consistency and enable the custom autoloader to function correctly.

### Classes, Interfaces, and Methods

Class names and methods must always use `snake_case`.

The framework uses a specific pattern to link a class to its interface (contract).

*   **Implementation Class:** A class named `my_class_name` must be defined in a file named `my_class_name.cls.php`.
*   **Interface (Contract):** If `my_class_name` has an interface, it must be defined in a file named `my_class_name.itf.php`.
*   **Interface Naming:** Inside the `my_class_name.itf.php` file, the interface itself must always be named `contracts`.

**Example:**

The `errors` class is defined in `errors.cls.php`. Its contract is defined in `errors.itf.php`, and the interface inside that file is declared as `interface contracts`. The `errors` class then implements this interface: `class errors implements contracts`.

### Implementation Traits

The framework uses a similar convention for traits that provide the implementation for an interface.

*   **Trait File:** A trait providing a specific capability (e.g., `my_capability`) is defined in a file named `my_capability.trt.php`.
*   **Trait Naming:** The trait itself should be named `my_capability`.
*   **Namespace:** To be autoloaded correctly, the namespace for the trait must end with `\implementations`.

**Example:**

The `executable` trait is defined in `.../capabilities/executable.trt.php`. Its namespace is `arachi\capabilities\executable\implementations`, and the trait is declared as `trait executable`.

## Key Architectural Components

*   **Apps (`arachi\apps`)**: These are the high-level controllers responsible for managing the request lifecycle. For web requests, `arachi\apps\WWW` serves as the base class.
*   **Tasks (`arachi\tasks`)**: Tasks contain the core business logic. An `App` determines which `Task` to execute based on the incoming request.
*   **Core Traits (`arachi\core`)**: These provide fundamental functionalities for handling data and services:
    *   `input`: A unified interface for accessing request data (e.g., `$_GET`, `$_POST`, CLI arguments).
    *   `output`: A structured way to collect data that will be sent in the final response.
*   **Services (`arachi\services`)**: Utility classes that perform common framework operations.
    *   `routers`: Match incoming URLs to predefined routes.
    *   `dispatchers`: Instantiate and execute the appropriate `App` based on the router's result.
*   **System (`arachi\system`)**: Contains essential framework services, including the error handling mechanism and process management.

## The System Component

The `system` component, located at `/srv/www/arachi.truecoder.org/vendor/arachi/arachi/src/lib/arachi/system`, is the foundational layer of the Arachi framework. It provides the essential, low-level services that the rest of the framework relies on to function correctly. It is not part of the application's business logic, but rather the runtime environment that the application executes within.

### System Services

The `/src/lib/arachi/system` directory contains the core services that provide the framework's foundational features, such as error handling, process management, and logging.

#### Error and Exception Handling

Arachi provides two parallel systems for handling issues: `errors` and `exceptions`. This gives developers the flexibility to choose between a return-based error-checking style and a traditional `try/catch` exception style.

*   **`arachi\system\errors`**: This is the non-exception-based system.
    *   When a method needs to signal a failure, it returns an object that extends `arachi\system\errors` (e.g., `new \arachi\system\errors\error('Something failed')`).
    *   The calling code can then check for this using `arachi\system::is_error($result)`.
    *   The system provides multiple error levels, each with its own class: `crit`, `error`, `warn`, `notice`, `info`, and `debug`.
    *   `crit` (critical) errors are fatal and will terminate the script.

*   **`arachi\system\exceptions`**: This system mirrors the `errors` system but all its classes extend PHP's native `Exception` class, making them throwable and catchable.

#### Handlers

The `arachi\system\handlers` service provides a powerful mechanism for intercepting errors and exceptions, allowing you to implement custom logic for logging, reporting, or displaying user-friendly error pages. It acts as a centralized registry for callback functions that are triggered when a specific type of error or exception occurs.

When an `error` or `exception` object is instantiated, it automatically checks if a handler has been registered that matches its specific `level` (e.g., `crit`, `error`, `warn`) and `code`. If a matching handler is found, the framework executes the registered callback, passing the error/exception object to it.

This is most powerfully used in the framework's entry point (`htdocs/index.php`), where a global handler is registered for critical errors. This registration ensures that even fatal issues, which would normally terminate the script and result in a blank page, are gracefully caught. The handler can then display a user-friendly "503 Service Unavailable" page, providing a much better user experience than a generic server error.

#### Process Manager

The process manager (`arachi\system\processes\process`) is a simple service locator that acts as a global registry for key objects during a request.

When the `Dispatcher` finds and creates the main `App` object for a request, it registers this single object with the process manager under three different roles:
*   `controller`: The primary object responsible for handling the request's business logic.
*   `resource_provider`: The designated source for shared resources like database connections.
*   `input_provider`: The designated source for request data.
This registration makes the `App` a central, globally accessible component for the duration of the request.

#### Summaries (Logging)

The `arachi\system\summaries` system provides a simple but effective way to log and profile a request.
*   Any object can create a `new arachi\system\summaries\summary($this, 'My log message')`.
*   The framework collects all these summary messages throughout the request.
*   At the very end of the script, the `shutdown()` function in `arachi.lib.php` can be configured to display all collected summaries. This creates a detailed execution profile, showing the messages logged by each object, which is invaluable for debugging.

## Core Capabilities (Traits)

The `arachi` base class is equipped with a set of powerful traits that provide its core functionality. These capabilities are fundamental to how objects in the framework manage their state and interact with each other. At the heart of this system is the `properties` trait, which the other data-handling traits are built upon.

### `properties`

This is the most fundamental trait, providing a robust system for managing class properties. It goes far beyond PHP's native property handling, offering features like:
*   **Fine-grained Control**: Methods to `get`, `set`, `create`, `replace`, and `append` to properties.
*   **Array Manipulation**: The ability to update or append to specific keys within an array property, not just overwrite the whole array.
*   **Static and Instance Properties**: The same set of methods can operate on both static and instance properties.
*   **Error Handling**: The trait returns `error` objects if a property doesn't exist or an operation fails, preventing common bugs.

### `input`

This trait provides a structured way for an object to manage its input data. **It is a specialized layer on top of the `properties` trait**, using it to manage a dedicated `$h_arachi_input` array. Key features include:
*   **`set_input()`**: Sets or replaces the input data by calling `set_property()`.
*   **`get_input()`**: Retrieves input data by calling `get_property()`.
*   **Providers**: An object can be configured to retrieve input from another "provider" object. This is how an `App` passes request data down to a `Task`.

### `output`

The counterpart to the `input` trait, this provides a structured way to store the results of an object's operations. **It is also built on the `properties` trait**, managing a dedicated `$h_arachi_output` array.
*   **`set_output()`**: Stores a piece of data in the output array via `set_property()`.
*   **`get_output()`**: Retrieves data from the output array via `set_property()`.
*   This is the primary mechanism for a `Task` to communicate its results (e.g., a database record, a calculated value) back to the `App` that executed it.

### `resources`

This trait implements a dependency management system. It allows an object to register and retrieve "resource" objects, such as database connections, API clients, or other services. **Like the other data traits, it uses the `properties` system** to manage a protected `$h_arachi_resources` array.
*   **`set_resource()`**: Registers a resource, typically defined in a configuration file.
*   **`get_resource_object()`**: Retrieves a resource. Resources are organized by a `type` and `name`, allowing for a clean and organized way to manage dependencies.

### `meta`

This trait provides a simple key-value store for holding metadata about an object. **It is another layer on top of the `properties` trait**, managing a `$h_arachi_meta` array. It is primarily used by the framework itself. For example, the `executable` trait uses it to store the start and end times of its execution.

### `helper`

This trait provides various utility methods. The most significant is `get_object()`, which acts as a factory for creating new objects. Its key feature is the ability to automatically inject dependencies by "inheriting" properties from the object that is creating it. This is a simple but powerful form of dependency injection used throughout the framework.

## Understanding Arachi's Property System

A key feature of the Arachi framework is its managed property system, provided by the `properties` trait. It's important to understand the difference between a standard PHP class property and a property managed by this system.

In short, **Arachi properties are a superset of standard PHP properties**. The `properties` trait creates a powerful abstraction layer on top of native properties to provide enhanced functionality, safety, and control.

The following table breaks down the key differences:

| Feature | Standard PHP Properties | Arachi `properties` Trait |
| :--- | :--- | :--- |
| **Declaration** | Declared directly in the class definition using `public`, `protected`, or `private`. | Not declared directly. They are managed within a protected array that the trait provides. |
| **Access** | Direct access using the native `$this->propertyName` syntax. | Accessed via getter/setter methods (`get_property()`, `set_property()`). The `arachi` base class uses magic methods (`__get`, `__set`) to intercept direct access and route it through this managed system, providing a seamless developer experience. |
| **Functionality**| Provides basic key-value storage. Operations on arrays require getting the array, modifying it, and setting it back. | Provides a rich API for advanced operations like `append_property()`, `replace_property()`, and updating a single key within an array property without replacing the entire array. |
| **Error Handling**| Accessing an undeclared property results in a native PHP warning or error, which can be unpredictable. | Accessing a non-existent property returns a custom `error` object by default, allowing for explicit and controlled error handling in your application. |

By using this managed system, the Arachi framework ensures that all state management is consistent, robust, and less prone to common errors.

## Execution Lifecycles

The Arachi framework features two primary lifecycles that work together to handle a request from start to finish: the high-level **Web Request Lifecycle** and the granular **Executable Lifecycle**.

### 1. Web Request Lifecycle

This is the end-to-end process orchestrated by the `arachi\apps` class for handling a single HTTP request. It is a six-stage process that prepares the application environment and delegates the core business logic to a `Task`.

1.  **Environment Detection (`_get_environment`)**: The lifecycle begins by determining the current operational environment (e.g., `development`, `production`) by matching request attributes (like the hostname) to predefined routing rules.

2.  **Configuration Management (`_get_config` & `_merge_config`)**: The application loads its base configuration and merges it with the environment-specific configuration. Environment settings override base settings.

3.  **Application Initialization**: The `App` object begins its own **Executable Lifecycle** (see below), starting with the `_initialize` phase. Here, it sets up its resources based on the merged configuration.

4.  **Task Resolution**: The router identifies the appropriate `Task` to handle the request based on the URL and other request parameters.

5.  **Task Execution**: The `App` calls the `execute()` method on the resolved `Task` object. This triggers the `Task`'s own **Executable Lifecycle**, running it through all ten phases to perform the main business logic.

6.  **Response Completion**: After the `Task` has finished, the `App`'s `_complete` phase is called. It gathers the results from the `Task` (HTML, JSON, headers, etc.) and sends the final HTTP response to the client.

### 2. The Executable Lifecycle

This is a granular, ten-phase cycle provided by the `arachi\capabilities\executable` trait. Any class that uses this trait (including both `App` and `Task` objects) follows this lifecycle when its `execute()` method is called. This ensures a consistent and predictable execution flow for all core components.

The ten phases are executed in the following order. While all are available, many are optional and can be implemented only when needed.

1.  **`_initialize()`**: Sets up the initial state, processes inputs, and acquires necessary resources (e.g., a database connection).

2.  **`_authenticate()`**: Verifies the identity of the user or system making the request.

3.  **`_validate()`**: Validates input data to ensure it meets the required format and constraints.

4.  **`_translate()`**: Transforms or translates input data into a different format that the business logic requires.

5.  **`_authorize()`**: Checks if the authenticated user has the necessary permissions to perform the requested action.

6.  **`_prepare()`**: Makes any final preparations before the main business logic is executed.

7.  **`_implement()`**: This is the heart of the execution, where the core business logic is performed. The results are stored in the object's `output` property.

8.  **`_build()`**: Constructs the final output from the results of the `_implement` phase. For example, it might build a complex view or a structured JSON response.

9.  **`_complete()`**: Finalizes the entire process. In a `WWW` context, this is typically where the final HTTP response code, headers, and content are set.

10. **`_cleanup()`**: Releases resources, closes database connections, and performs any other necessary cleanup operations.

## Autoloading System

The Arachi framework does not use Composer's autoloader for its internal files. Instead, it uses a custom autoloader defined in `arachi.lib.php`. This autoloader maps namespaces directly to file paths using a specific set of conventions, including how it determines the file extension.

The core logic relies on the structure of the namespace itself to decide whether it's loading a class, a trait, or an interface.

### Namespace-to-Extension Mapping

The autoloader inspects the **last part** of the namespace to determine the correct file extension:

| Namespace Suffix | File Type | File Extension | Description |
| :--- | :--- | :--- | :--- |
| (none) | Class | `.cls.php` | If the namespace does not end in a special suffix, it is treated as a standard class. |
| `\implementations` | Trait | `.trt.php` | This suffix is used to load the trait that provides the functionality for a corresponding interface. |
| `\contracts` | Interface | `.itf.php` | This suffix is used to load the interface definition (the "contract"). |

After determining the extension, the autoloader removes the special suffix (if any) from the namespace, converts the rest of the namespace into a directory path, and includes the corresponding file.

### Examples

Here is how the autoloader would resolve different types of namespaces:

**1. Loading a Class:**
*   **Namespace:** `arachi\system\errors\crit`
*   **Suffix:** (none)
*   **Extension:** `.cls.php`
*   **Resulting Path:** `.../arachi/system/errors/crit.cls.php`

**2. Loading a Trait:**
*   **Namespace:** `arachi\capabilities\executable\implementations`
*   **Suffix:** `\implementations`
*   **Extension:** `.trt.php`
*   **Resulting Path:** `.../arachi/capabilities/executable.trt.php`

**3. Loading an Interface:**
*   **Namespace:** `arachi\capabilities\executable\contracts`
*   **Suffix:** `\contracts`
*   **Extension:** `.itf.php`
*   **Resulting Path:** `.../arachi/capabilities/executable.itf.php`

This convention-based approach allows the framework to maintain a clean and organized file structure while automatically loading the correct type of file based on the namespace used in the code.

## Routing System

The Arachi framework uses a flexible, regular-expression-based routing system, implemented in the `arachi\services\routers\router` class. The router is responsible for mapping an incoming HTTP request to a specific `App` or `Task`, or for determining the correct environment.

The `route()` method is the heart of the system. It takes an array of route definitions and iterates through them, trying to find a match against the current request.

### Route Definition

A route is defined as an associative array within the `h_routes` configuration array. Each route definition must contain three key-value pairs:

*   `source`: A string that specifies which part of the HTTP request to match against. The possible values are:
    *   `HTTP_host`: The host name (e.g., `www.example.com`).
    *   `HTTP_path`: The path part of the URL (e.g., `/users/profile`).
    *   `HTTP_query`: The query string (e.g., `id=123&action=view`).
    *   `HTTP_url`: The full URL.
*   `rule`: A PCRE (Perl-Compatible Regular Expression) pattern that will be matched against the `source`.
*   `target`: The "destination" of the route. This is typically the fully qualified class name of an `App` or `Task` to be instantiated.

An optional fourth key, `target_type`, can be used to modify the router's behavior. If `target_type` is set to any value other than `'object'`, the router will return the `target` string directly, instead of treating it as a class name to be instantiated.

### Matching Process

For each route in the configuration, the router performs the following steps:
1.  It retrieves the correct part of the URL (e.g., the `HTTP_path`) based on the `source` key.
2.  It uses `preg_match()` to test the `rule` (the regular expression) against the value from the source.
3.  If the pattern matches, the router stops processing and handles the `target`.
4.  If the pattern does not match, it moves to the next route definition.
5.  If no routes match after checking all definitions, the `route()` method returns an `error` object.

### Example: Task Routing

Here is an example of a `h_routes` array that defines routes for a simple API:

```php
'h_routes' => [
    'get_user' => [
        'source' => 'HTTP_path',
        'rule' => '/^\\/users\\/(\\d+)$/',
        'target' => 'tasks\\users\\View',
        // In a real app, you would also add conditions for the HTTP method (GET)
    ],
    'create_user' => [
        'source' => 'HTTP_path',
        'rule' => '/^\\/users$/',
        'target' => 'tasks\\users\\Create',
        // In a real app, you would also add conditions for the HTTP method (POST)
    ],
]
```

In this example:
*   A request to `/users/123` would match the `get_user` route, and the router would instantiate a `tasks\users\View` object.
*   A request to `/users` would match the `create_user` route, leading to the instantiation of a `tasks\users\Create` object.

## Dispatching System

The Dispatcher is the component that glues the routing system to the execution lifecycle. After the router identifies and instantiates the correct `App` for a request, the dispatcher takes over to manage its execution. The concrete implementation is found in `arachi\services\dispatchers\apps\dispatcher`.

The `dispatch()` method orchestrates a four-step process:

1.  **Configuration Loading**: The dispatcher begins by loading essential configuration files from the `/etc` directory:
    *   `routes.cfg.php`: Contains all the application route definitions that the router will use.
    *   `resources.cfg.php`: Defines all available services, like database connections. It checks for a project-specific version first and falls back to the framework's default if one isn't found.

2.  **Routing**: It instantiates the `router` and calls its `route()` method, passing in the loaded route definitions. The router determines the correct `App` to handle the request and returns an instantiated object.

3.  **Process Registration**: Before execution, the dispatcher registers the returned `App` object with the framework's `Process` manager (`arachi\system\processes\process`). The `App` is registered under three distinct roles:
    *   `controller`: The primary object responsible for handling the request's business logic.
    *   `resource_provider`: The object that other components can query to get shared resources (like a database connection).
    *   `input_provider`: The object that other components can query to get input data.
    This registration makes the `App` a central, globally accessible component for the duration of the request.

4.  **Execution**: Finally, the dispatcher calls the `execute()` method on the `App` object. This single call initiates the `App`'s entire ten-phase **Executable Lifecycle**, which in turn finds and executes the correct `Task`, ultimately handling the request from start to finish.

## Configuration Loading

The Arachi framework bootstrap process loads a series of configuration files in a specific order. It's designed to be project-agnostic, allowing a project to override the framework's default settings.

Here is a visual representation of the inclusion hierarchy:

```
htdocs/index.php (Project Entry Point)
    |
    `-- includes ==> vendor/arachi/arachi/src/htdocs/index.php (Framework Entry Point)
                       |
                       `-- includes ==> vendor/arachi/arachi/src/etc/local.cfg.php
                                          |
                                          |-- includes (optional) ==> etc/env.cfg.php (Project Env)
                                          |
                                          |-- includes (optional) ==> etc/paths.cfg.php (Project Paths)
                                          |
                                          `-- includes ==> vendor/arachi/arachi/src/lib/arachi.cfg.php (Core Config)
                                                             |
                                                             |-- includes ==> vendor/arachi/arachi/src/etc/paths.cfg.php (Framework Paths)
                                                             |  (skipped if project's paths.cfg.php was loaded)
                                                             |
                                                             `-- includes ==> vendor/arachi/arachi/src/lib/arachi.lib.php (Core Library)
```

The inclusion chain is as follows:

1.  **/htdocs/index.php** (Project's public entry point)
    -   This is the project's public entry point.
    -   It includes the framework's entry point to start the bootstrap.

2.  **/vendor/arachi/arachi/src/htdocs/index.php** (Framework's main entry point)
    -   This is the framework's main entry point.
    -   It defines a global error handler for fatal errors.
    -   It includes the local configuration file.

3.  **/vendor/arachi/arachi/src/etc/local.cfg.php**
    -   This file acts as a loader for project-specific and framework-specific configurations. It checks for project-level files first and falls back to the framework's defaults if they don't exist.
    -   Includes Project's Environment Config (if it exists): `=> /etc/env.cfg.php`
    -   Includes Project's Path Definitions (if it exists): `=> /etc/paths.cfg.php`
    -   Includes the Core Framework Configuration: `=> /vendor/arachi/arachi/src/lib/arachi.cfg.php`

4.  **/vendor/arachi/arachi/src/lib/arachi.cfg.php** (Core bootstrap file)
    -   This is the core bootstrap file for the framework itself.
    -   Includes the Framework's Path Definitions: `=> /vendor/arachi/arachi/src/etc/paths.cfg.php` (Note: This is skipped if a project-specific `paths.cfg.php` was already loaded by `local.cfg.php`)
    -   Includes the Core Library: `=> /vendor/arachi/arachi/src/lib/arachi.lib.php` (This file contains the autoloader, error handlers, and other essential functions.)