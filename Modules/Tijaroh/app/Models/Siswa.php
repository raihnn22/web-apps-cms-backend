<?php

namespace Modules\Tijaroh\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Siswa extends Model {
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $fillable = [];

    protected $table = 'tijaroh_siswa';

    protected $primaryKey = 'id';

    function yayasan() {
        return $this->belongsTo('Modules\Tijaroh\Models\Yayasan', 'yayasan_id', 'id');
    }

    function sekolah() {
        return $this->belongsTo('Modules\Tijaroh\Models\Sekolah', 'sekolah_id', 'id');
    }

    function jurusan() {
        return $this->belongsTo('Modules\Tijaroh\Models\Jurusan', 'jurusan_id', 'id');
    }

    function kelas() {
        return $this->belongsTo('Modules\Tijaroh\Models\Kelas', 'kelas_id', 'id');
    }

    function kelas_sub() {
        return $this->belongsTo('Modules\Tijaroh\Models\KelasSub', 'kelas_sub_id', 'id');
    }
}
