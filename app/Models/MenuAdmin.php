<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuAdmin extends Model {
    protected $fillable = [];

    protected $table = 'acl_menu_admin';

    protected $primaryKey = 'menu_admin_id';

    public $timestamps = false;
}
