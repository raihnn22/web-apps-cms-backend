<?php
namespace App\Http\Controllers\AuditTrail;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AuditTrail;
use Auth;
use DB;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class AuditTrailController extends Controller implements HasMiddleware {

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {
        // $this->permissionKey = 'audit-trail';

        // $this->middleware('auth');
        // $this->middleware(['permission:' . $this->permissionKey . '-view'])->only(['index', 'show']);
    }

    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array {

        $permissionKey = 'audit-trail';

        return [
            'auth',
            new Middleware('permission:' . $permissionKey . '-view', only: ['index', 'show']),
            // new Middleware('permission:' . $permissionKey . '-create', only: ['create', 'store']),
            // new Middleware('permission:' . $permissionKey . '-update', only: ['edit', 'update']),
            // new Middleware('permission:' . $permissionKey . '-delete', only: ['destroy']),
        ];
    }

    public function index(Request $request) {

        $table_name = 'tbl_audit_trail_' . date('Y_m');

        $AuditTrail = DB::connection('db_log')->table($table_name);

        if ($request->sortBy == '') {
            $AuditTrail->orderBy('created_at', 'DESC');
        }

        $arr_filter = [
            'user_fullname',
            'action',
            'activity',
            'table_name',
            'primary_id',
            'primary_title',
            'url',
            'ip_address',
            'user_agent',
            'old_value',
            'new_value',
        ];

        $AuditTrail = search_table($AuditTrail, $arr_filter);

        return responsePagination($AuditTrail);
    }

}