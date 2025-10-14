<?php
declare(strict_types=1);
namespace arachi\capabilities\persistable;

use Illuminate\Database\Capsule\Manager as capsule;
use Illuminate\Database\Eloquent\Model as model;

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
$o_capsule->setAsGlobal();
$o_capsule->bootEloquent();

/**
 * Persistable capabilities trait for Arachi framework
 *
 * Provides database persistence functionality using the Eloquent ORM.
 * Includes methods for model initialization, method delegation, and data synchronization.
 * 
 * This trait creates a dynamic Eloquent model instance that can be configured
 * with table name and fillable fields at runtime, allowing for flexible
 * database operations without requiring explicit model classes.
 *
 * @package Arachi
 * @subpackage Capabilities.Persistable
 * @author Jiwhang Kim <jiwhang.kim@truecoder.org>
 * @copyright Copyright (c) 2025, truecoder.org
 */
trait implementations {

    public ?object $o_model = NULL;

    /**
     * Initialize persistable object
     * 
     * Creates a dynamic Eloquent model instance and initializes it.
     * Calls the parent constructor to handle standard initialization.
     *
     * @param array{
     *     table?: string,
     *     fillable?: array<int, string>
     * } $h_params Parameters for initialization
     * @return bool Always returns TRUE on successful initialization
     */
    public function __construct(
        array $h_params = []
    ) {

        $this->o_model = new class extends model {

            protected bool $b_initialized = FALSE;

            /**
             * Initialize the model with table and fillable fields
             * 
             * @param array{
             *     table: string,
             *     fillable: array<int, string>
             * } $h_params Parameters for model initialization
             * @return bool TRUE on successful initialization
             */
            public function initialize($h_params = []) {

                if($this->b_initialized) {
                    return TRUE;
                }

                $this->table = $h_params['table'];
                $this->fillable = $h_params['fillable']; 
                $this->b_initialized = TRUE;

                return TRUE;
            } 
        };

        return parent::__construct($h_params);
    }

    /**
     * Magic method handler for model method calls
     * 
     * Delegates method calls to the Eloquent model if the method exists there.
     * Initializes the model with table and field information before delegation.
     * Falls back to parent __call implementation if the method doesn't exist on the model.
     *
     * @param string $method Name of the method being called
     * @param array<int, mixed> $m_args Arguments passed to the method
     * @return mixed Result of the method call
     */
    public function __call($method, $m_args) {

        if(method_exists($this->o_model, $method) and is_callable([$this->o_model, $method])) {
            $this->o_model->initialize(['table' => self::$store, 'fillable' => self::$a_fields]);
            $this->_sync_model();

            return $this->o_model->$method($m_args);
        }

        return parent::__call($method, $m_args);
    }

    /**
     * Synchronize object properties with model
     * 
     * Copies field values from this object to the Eloquent model.
     * This ensures that the model has the latest data before database operations.
     *
     * @return bool TRUE on successful synchronization
     */
    protected function _sync_model() {

        foreach(self::$a_fields as $field) {
             $this->o_model->$field = $this->$field;   
        }

        return TRUE;
    }
}
