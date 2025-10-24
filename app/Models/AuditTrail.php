<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditTrail extends Model {
    use HasFactory;
    use BindsDynamically;

    protected $connection = 'db_log';

    protected $table   = 'tbl_audit_trail';
    protected $guarded = ['id'];
}

trait BindsDynamically {
    protected $connection = 'db_log';
    protected $table      = 'tbl_audit_trail';

    public function bind(string $connection, string $table) {
        $this->setConnection($connection);
        $this->setTable($table);
    }

    public function newInstance($attributes = [], $exists = false) {
        // Overridden in order to allow for late table binding.

        $model = parent::newInstance($attributes, $exists);
        $model->setTable($this->table);

        return $model;
    }

}