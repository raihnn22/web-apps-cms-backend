<?php

namespace Modules\Tijaroh\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tagihan extends Model {
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $fillable = [];

    protected $table = 'tijaroh_tagihan';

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

    function siswa() {
        return $this->belongsTo('Modules\Tijaroh\Models\Siswa', 'siswa_id', 'id');
    }
}
