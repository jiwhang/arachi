<?php
declare(strict_types=1);
namespace arachi\capabilities\persistable;

use Illuminate\Database\Capsule\Manager as capsule;
use Illuminate\Database\Eloquent\Model as model;

/**
 * Global Eloquent ORM Setup
 * --------------------------
 * This section initializes and configures the Eloquent ORM globally.
 * It sets up the database connection and boots Eloquent, making it
 * available for use throughout the application where this trait is used.
 * This ensures that any class using the `persistable` trait can interact
 * with the database without needing to re-configure Eloquent.
 */
$o_capsule = new capsule;
$o_capsule->addConnection(
    [
       'driver' => 'mysql',
       'host' => '127.0.0.1',
       'database' => 'arachi.truecoder.org',
       'username' => 'arachi.truecoder.org',
       'password' => 'arachi.truecoder.org'
    ]
);
$o_capsule->setAsGlobal(); // Make the Capsule instance globally accessible.
$o_capsule->bootEloquent(); // Boot Eloquent to enable its features.

/**
 * Persistable Capabilities Trait Implementations
 *
 * This trait provides concrete implementations for database persistence functionality
 * using the Eloquent ORM. It enables classes to dynamically create and interact
 * with Eloquent models, facilitating CRUD operations without requiring explicit
 * model definitions for every entity. It includes mechanisms for model initialization,
 * method delegation, and data synchronization between the object and its underlying model.
 *
 * @package Arachi
 * @subpackage Capabilities.Persistable
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
trait implementations {

    /**
     * @var object|null An instance of the dynamically created Eloquent model.
     *                  This object is used to perform database operations.
     */
    public ?object $o_model = NULL;

    /**
     * Constructor for the persistable object.
     *
     * This constructor is responsible for creating a dynamic Eloquent model instance
     * and initializing it with the provided table name and fillable fields. It ensures
     * that the underlying model is ready for database interactions.
     *
     * @param array{
     *     table?: string,
     *     fillable?: array<int, string>
     * } $h_params Parameters for initializing the model, typically including 'table' and 'fillable' fields.
     * @return bool Always returns TRUE on successful initialization.
     */
    public function __construct(
        array $h_params = []
    ) {

        // Create an anonymous class that extends Eloquent's Model.
        // This allows for dynamic model definition without creating separate model files.
        $this->o_model = new class extends model {

            // Flag to ensure the model is initialized only once.
            protected bool $b_initialized = FALSE;

            /**
             * Initializes the dynamic model with its table name and fillable fields.
             *
             * This method sets the essential properties for the Eloquent model to function.
             * It prevents re-initialization if already done.
             *
             * @param array{
             *     table: string,
             *     fillable: array<int, string>
             * } $h_params Parameters for model initialization, including 'table' and 'fillable' arrays.
             * @return bool TRUE on successful initialization.
             */
            public function initialize($h_params = []) {

                // Prevent re-initialization.
                if($this->b_initialized) {
                    return TRUE;
                }

                // Set the table name for the model.
                $this->table = $h_params['table'];
                // Set the fillable fields for mass assignment protection.
                $this->fillable = $h_params['fillable']; 
                // Mark the model as initialized.
                $this->b_initialized = TRUE;

                return TRUE;
            } 
        };

        // Call the parent constructor to ensure proper inheritance chain initialization.
        return parent::__construct($h_params);
    }

    /**
     * Magic method to handle calls to undefined methods, delegating them to the Eloquent model.
     *
     * This method intercepts calls to methods that are not explicitly defined in the trait.
     * If the method exists on the underlying Eloquent model, the call is delegated to it,
     * ensuring that database operations can be performed directly on the persistable object.
     *
     * @param string $method The name of the method being called.
     * @param array<int, mixed> $m_args An array of arguments passed to the method.
     * @return mixed The result of the method call on the Eloquent model or the parent class.
     */
    public function __call($method, $m_args) {

        // Check if the method exists and is callable on the dynamically created Eloquent model.
        if(method_exists($this->o_model, $method) and is_callable([$this->o_model, $method])) {
            // Initialize the model with its table and fillable fields before calling the method.
            $this->o_model->initialize(['table' => self::$store, 'fillable' => self::$a_fields]);
            // Synchronize the object's properties with the model's properties.
            $this->_sync_model();

            // Delegate the method call to the Eloquent model.
            return $this->o_model->$method($m_args);
        }

        // If the method does not exist on the model, fall back to the parent's __call implementation.
        return parent::__call($method, $m_args);
    }

    /**
     * Synchronizes the object's properties with its associated Eloquent model.
     *
     * This method copies the values of the defined `$a_fields` from the current object
     * instance to the properties of the underlying Eloquent model. This is crucial
     * before performing any database operations to ensure the model reflects the
     * latest state of the object.
     *
     * @return bool TRUE on successful synchronization.
     */
    protected function _sync_model() {

        // Iterate through each defined field and copy its value to the model.
        foreach(self::$a_fields as $field) {
             $this->o_model->$field = $this->$field;   
        }

        return TRUE;
    }
}