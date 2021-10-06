<?php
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

/*
 *
 */
trait implementations {

    public ?object $o_model = NULL;

    public function __construct(
        array $h_params = []
    ) {

        $this->o_model = new class extends model {

            protected bool $b_initialized = FALSE;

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

    public function __call($method, $m_args) {

        if(method_exists($this->o_model, $method) and is_callable([$this->o_model, $method])) {
            $this->o_model->initialize(['table' => self::$store, 'fillable' => self::$a_fields]);
            $this->_sync_model();
        
            return $this->o_model->$method($m_args);
        }

        return parent::__call($method, $m_args);
    }

    protected function _sync_model() {

        foreach(self::$a_fields as $field) {
             $this->o_model->$field = $this->$field;   
        }

        return TRUE;
    }
}
