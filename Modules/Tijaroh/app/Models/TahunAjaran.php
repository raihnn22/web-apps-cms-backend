<?php

namespace Modules\Tijaroh\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TahunAjaran extends Model {
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $fillable = [];

    protected $table = 'tijaroh_tahun_ajaran';

    protected $primaryKey = 'id';

    function yayasan() {
        return $this->belongsTo('Modules\Tijaroh\Models\Yayasan', 'yayasan_id', 'id');
    }
}
