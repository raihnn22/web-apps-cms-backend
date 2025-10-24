<?php

namespace Modules\Tijaroh\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Yayasan extends Model {
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $fillable = [];

    protected $table = 'tijaroh_yayasan';

    protected $primaryKey = 'id';

    function company() {
        return $this->belongsTo('Modules\Master\Models\Company', 'company_id', 'id');
    }
}
