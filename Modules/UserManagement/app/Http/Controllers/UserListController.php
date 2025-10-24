<?php
namespace Modules\UserManagement\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class UserListController extends Controller implements HasMiddleware {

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

        $permissionKey = 'user-list';

        return [
            'auth',
            new Middleware('permission:' . $permissionKey . '-view', only: ['index', 'show']),
            new Middleware('permission:' . $permissionKey . '-create', only: ['create', 'store']),
            new Middleware('permission:' . $permissionKey . '-update', only: ['edit', 'update']),
            new Middleware('permission:' . $permissionKey . '-delete', only: ['destroy']),
        ];
    }

    public function index(Request $request) {

        $User = User::with('role');

        $arr_filter = [
            'username',
            'name',
            'email',
            'role.name',
        ];

        $User = search_table($User, $arr_filter);

        return responsePagination($User);
    }

    public function show($id) {

        $User = User::find($id);

        return responseData($User);
    }

    public function store(Request $request) {

        $rules = [
            'name'     => 'required',
            'username' => 'required|unique:users,username,NULL,id,deleted_at,NULL',
            'email'    => 'required|email|unique:users,email,NULL,id,deleted_at,NULL',
            'password' => 'required',
            'role_id'  => 'required',
        ];

        $customMessages = [
            'name.required'     => 'Nama User Wajib Diisi!',
            'username.required' => 'Username Wajib Diisi!',
            'username.unique'   => 'Username Sudah Ada Dalam Sistem, Harap Gunakan Username Lain!',
            'email.required'    => 'Email Wajib Diisi!',
            'email.email'       => 'Format Email Tidak Valid!',
            'email.unique'      => 'Email Sudah Ada Dalam Sistem, Harap Gunakan Email Lain!',
            'password.required' => 'Password Wajib Diisi!',
            'role_id.required'  => 'User Role Wajib Diisi!',
        ];

        $request->validate($rules, $customMessages);

        $User           = new User;
        $User->name     = $request->name;
        $User->username = $request->username;
        $User->email    = $request->email;
        $User->password = Hash::make($request->password);
        $User->role_id  = $request->role_id;
        $User->save();

        $Role = Role::find($request->role_id);
        $User->syncRoles($Role);

        return responseSuccessData($User);
    }

    public function update(Request $request, $id) {

        $rules = [
            'name'     => 'required',
            'username' => 'required|unique:users,username,' . $id . ',id,deleted_at,NULL',
            'email'    => 'required|email|unique:users,email,' . $id . ',id,deleted_at,NULL',
            'role_id'  => 'required',
        ];

        $customMessages = [
            'name.required'     => 'Nama User Wajib Diisi!',
            'username.required' => 'Usermane Wajib Diisi!',
            'username.unique'   => 'Username Sudah Ada Dalam Sistem, Harap Gunakan Username Lain!',
            'email.required'    => 'Email Wajib Diisi!',
            'email.email'       => 'Format Email Tidak Valid!',
            'email.unique'      => 'Email Sudah Ada Dalam Sistem, Harap Gunakan Email Lain!',
            'password.required' => 'Password Wajib Diisi!',
            'role_id.required'  => 'User Role Wajib Diisi!',
        ];

        $request->validate($rules, $customMessages);

        $User = User::find($id);

        if ($User == null) {
            return responseNotFound();
        }

        $User->name     = $request->name;
        $User->username = $request->username;
        $User->email    = $request->email;
        $User->role_id  = $request->role_id;

        if ($request->password != '') {
            $User->password = Hash::make($request->password);
        }

        $User->save();

        $Role = Role::find($request->role_id);
        $User->syncRoles($Role);

        return responseSuccessData($User);
    }

    public function destroy($id) {

        $User = User::find($id);

        if ($User == null) {
            return responseNotFound();
        }

        $User->syncRoles();

        $User->delete();

        return responseSuccess();
    }
}