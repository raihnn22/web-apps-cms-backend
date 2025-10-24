<?php
namespace Modules\UserManagement\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use DB;

class UserRoleController extends Controller implements HasMiddleware {

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct() {

    }

    /**
     * Get the middleware that should be assigned to the controller.
     */
    public static function middleware(): array {
        $permissionKey = 'user-role';

        return [
            'auth',
            new Middleware('permission:' . $permissionKey . '-view', only: ['index', 'show']),
            new Middleware('permission:' . $permissionKey . '-create', only: ['create', 'store']),
            new Middleware('permission:' . $permissionKey . '-update', only: ['edit', 'update']),
            new Middleware('permission:' . $permissionKey . '-delete', only: ['destroy']),
        ];
    }

    public function index(Request $request) {

        $Role = Role::select('*');

        $arr_filter = [
            'name',
        ];

        $Role = search_table($Role, $arr_filter);

        return responsePagination($Role);
    }

    public function show($id) {

        $Role = Role::find($id);

        $acl_permissions          = config('permission.table_names.permissions');
        $acl_role_has_permissions = config('permission.table_names.role_has_permissions');

        $data_user_access = DB::table($acl_role_has_permissions)->where($acl_role_has_permissions . '.role_id', $id)->select($acl_permissions . '.name');
        $data_user_access->join($acl_permissions, $acl_permissions . '.id', '=', $acl_role_has_permissions . '.permission_id');
        $data_user_access = $data_user_access->get();

        $arr_user_access = [];

        foreach ($data_user_access as $user_access) {
            $arr_user_access[] = $user_access->name;
        }

        $Role['permissions'] = $arr_user_access;

        return responseData($Role);
    }

    public function store(Request $request) {

        $rules = [
            'name' => 'required',
        ];

        $customMessages = [
            'name.required' => 'Nama Role Wajib Diisi!',
        ];

        $request->validate($rules, $customMessages);

        $Role = Role::firstOrCreate(['name' => $request->name]);

        if (is_array($request->permissions)) {
            foreach ($request->permissions as $permission_name) {
                $Permission = Permission::firstOrCreate(['name' => $permission_name]);
                $Permission->assignRole($Role);
            }
        }

        return responseSuccessData($Role);
    }

    public function update(Request $request, $id) {

        $rules = [
            'name' => 'required',
        ];

        $customMessages = [
            'name.required' => 'Nama Role Wajib Diisi!',
        ];

        $request->validate($rules, $customMessages);

        $Role = Role::find($id);

        if ($Role == null) {
            return responseNotFound();
        }

        $Role->name = $request->name;
        $Role->save();

        $Role->syncPermissions();

        if (is_array($request->permissions)) {
            foreach ($request->permissions as $permission_name) {
                $Permission = Permission::firstOrCreate(['name' => $permission_name]);
                $Permission->assignRole($Role);
            }
        }

        return responseSuccessData($Role);
    }

    public function destroy($id) {

        $Role = Role::find($id);

        if ($Role == null) {
            return responseNotFound();
        }

        $Role->syncPermissions();
        $Role->delete();

        $acl_model_has_roles = config('permission.table_names.model_has_roles');
        DB::table($acl_model_has_roles)->where('role_id', $id)->delete();

        return responseSuccess();
    }
}