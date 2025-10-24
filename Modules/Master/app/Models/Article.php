<?php

namespace Modules\Master\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model {
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $fillable = [];

    protected $table = 'articles';

    protected $primaryKey = 'id';

    function company() {
        return $this->belongsTo('Modules\Master\Models\Company', 'company_id', 'id');
    }
}
