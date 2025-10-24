<?php
namespace Modules\UserManagement\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\MenuAdmin;
use App\Models\MasterDealer;
use Gate;
use DB;
use Auth;

class UserAccessController extends Controller {

    public function menu_all(Request $request) {

        $arr_menu = [];

        $dataMenuAdmin = MenuAdmin::where('parent_type', 'parent')->orderBy('ordering', 'asc')->get();

        foreach ($dataMenuAdmin as $MenuAdmin) {

            $menu_admin_id = $MenuAdmin->menu_admin_id;

            $dataMenuAdminChild = MenuAdmin::where('parent_id', $menu_admin_id)->orderBy('ordering', 'asc')->get();

            $arr_submenu = [];

            foreach ($dataMenuAdminChild as $MenuAdminChild) {

                $arr_menu_admin_name = explode(' > ', $MenuAdminChild->menu_admin_name);

                $arr_submenu[] = [
                    'id'   => $MenuAdminChild->menu_admin_id,
                    'name' => $arr_menu_admin_name[1] ?? null,
                    'path' => $MenuAdminChild->link,
                ];
            }

            if (count($dataMenuAdminChild) == 0) {
                $arr_menu[] = [
                    'id'   => $MenuAdmin->menu_admin_id,
                    'name' => $MenuAdmin->menu_admin_name,
                    'icon' => $MenuAdmin->parent_icon,
                    'path' => $MenuAdmin->link,
                ];
            } else {
                $arr_menu[] = [
                    'id'      => $MenuAdmin->menu_admin_id,
                    'name'    => $MenuAdmin->menu_admin_name,
                    'icon'    => $MenuAdmin->parent_icon,
                    'submenu' => $arr_submenu,
                ];
            }
        }

        return responseSuccessData($arr_menu);
    }

    public function menu_permission(Request $request) {

        $arr_menu = [];

        $dataMenuAdmin = MenuAdmin::where('parent_type', 'parent')->orderBy('ordering', 'asc')->get();

        foreach ($dataMenuAdmin as $MenuAdmin) {

            $menu_admin_id = $MenuAdmin->menu_admin_id;

            $dataMenuAdminChild = MenuAdmin::where('parent_id', $menu_admin_id)->orderBy('ordering', 'asc')->get();

            foreach ($dataMenuAdminChild as $MenuAdminChild) {

                $parent_type = $MenuAdminChild->parent_type;

                if ($parent_type == 'level2') {

                    $menu_admin_id_level2 = $MenuAdminChild->menu_admin_id;

                    $dataMenuAdminChildLevel2 = MenuAdmin::where('parent_id', $menu_admin_id_level2)->orderBy('ordering', 'asc')->get();

                    foreach ($dataMenuAdminChildLevel2 as $MenuAdminChildLevel2) {

                        $permission_key        = $MenuAdminChildLevel2->permission_key;
                        $arr_permission_option = explode(',', $MenuAdminChildLevel2->permission_option);

                        $arr_permission = [];
                        foreach ($arr_permission_option as $permission_option) {
                            $arr_permission[$permission_option] = $permission_key . '-' . $permission_option;
                        }

                        $arr_menu[] = [
                            'id'                => $MenuAdminChildLevel2->menu_admin_id,
                            'name'              => $MenuAdminChildLevel2->menu_admin_name,
                            'permission_key'    => $permission_key,
                            'permission_option' => $arr_permission_option,
                            'permission'        => $arr_permission,
                        ];
                    }

                } else {

                    $permission_key        = $MenuAdminChild->permission_key;
                    $arr_permission_option = explode(',', $MenuAdminChild->permission_option);

                    $arr_permission = [];
                    foreach ($arr_permission_option as $permission_option) {
                        $arr_permission[$permission_option] = $permission_key . '-' . $permission_option;
                    }

                    $arr_menu[] = [
                        'id'                => $MenuAdminChild->menu_admin_id,
                        'name'              => $MenuAdminChild->menu_admin_name,
                        'permission_key'    => $permission_key,
                        'permission_option' => $arr_permission_option,
                        'permission'        => $arr_permission,
                    ];
                }
            }

            if (count($dataMenuAdminChild) == 0) {

                $permission_key        = $MenuAdmin->permission_key;
                $arr_permission_option = explode(',', $MenuAdmin->permission_option);

                $arr_permission = [];
                foreach ($arr_permission_option as $permission_option) {
                    $arr_permission[$permission_option] = $permission_key . '-' . $permission_option;
                }

                $arr_menu[] = [
                    'id'                => $MenuAdmin->menu_admin_id,
                    'name'              => $MenuAdmin->menu_admin_name,
                    'permission_key'    => $permission_key,
                    'permission_option' => $arr_permission_option,
                    'permission'        => $arr_permission,
                ];

            }
        }

        return responseSuccessData($arr_menu);
    }

    public function user_access_login(Request $request) {

        $role_id = Auth::user()->role_id;

        $acl_permissions          = config('permission.table_names.permissions');
        $acl_role_has_permissions = config('permission.table_names.role_has_permissions');

        $data_user_access_login = DB::table($acl_role_has_permissions)->where($acl_role_has_permissions . '.role_id', $role_id)->select($acl_permissions . '.name');
        $data_user_access_login->join($acl_permissions, $acl_permissions . '.id', '=', $acl_role_has_permissions . '.permission_id');
        $data_user_access_login = $data_user_access_login->get();

        $arr_user_access_login = [];

        foreach ($data_user_access_login as $user_access_login) {
            $arr_user_access_login[] = $user_access_login->name;
        }

        // MENU
        $arr_menu = [];

        $dataMenuAdmin = MenuAdmin::where('parent_type', 'parent')->orderBy('ordering', 'asc')->get();

        foreach ($dataMenuAdmin as $MenuAdmin) {

            $menu_admin_id = $MenuAdmin->menu_admin_id;

            $dataMenuAdminChild = MenuAdmin::where('parent_id', $menu_admin_id)->orderBy('ordering', 'asc')->get();

            $arr_submenu = [];

            foreach ($dataMenuAdminChild as $MenuAdminChild) {

                $permission_key_child = $MenuAdminChild->permission_key;
                $parent_type          = $MenuAdminChild->parent_type;
                $menu_admin_id_level2 = $MenuAdminChild->menu_admin_id;

                if ($parent_type == 'level2') {

                    $arr_menu_admin_name = explode(' > ', $MenuAdminChild->menu_admin_name);

                    $dataMenuAdminChildLevel2 = MenuAdmin::where('parent_id', $menu_admin_id_level2)->orderBy('ordering', 'asc')->get();

                    $arr_submenu_level2 = [];

                    foreach ($dataMenuAdminChildLevel2 as $MenuAdminChildLevel2) {

                        $permission_key_child_level2 = $MenuAdminChildLevel2->permission_key;

                        if ($permission_key_child_level2 == '' || in_array($permission_key_child_level2 . '-view', $arr_user_access_login)) {

                            $arr_menu_admin_name_level2 = explode(' > ', $MenuAdminChildLevel2->menu_admin_name);

                            $arr_submenu_level2[] = [
                                'id'   => $MenuAdminChildLevel2->menu_admin_id,
                                'name' => $arr_menu_admin_name_level2[2] ?? null,
                                'path' => $MenuAdminChildLevel2->link,
                            ];
                        }
                    }

                    if (count($arr_submenu_level2) != 0) {

                        $arr_submenu[] = [
                            'id'      => $MenuAdminChild->menu_admin_id,
                            'name'    => $arr_menu_admin_name[1] ?? null,
                            'path'    => $MenuAdminChild->link,
                            'submenu' => $arr_submenu_level2,
                        ];
                    }

                } else {
                    if ($permission_key_child == '' || in_array($permission_key_child . '-view', $arr_user_access_login)) {
                        $arr_menu_admin_name = explode(' > ', $MenuAdminChild->menu_admin_name);

                        $arr_submenu[] = [
                            'id'   => $MenuAdminChild->menu_admin_id,
                            'name' => $arr_menu_admin_name[1] ?? null,
                            'path' => $MenuAdminChild->link,
                        ];
                    }
                }
            }

            if (count($dataMenuAdminChild) == 0) {

                $permission_key = $MenuAdmin->permission_key;

                if ($permission_key == '' || in_array($permission_key . '-view', $arr_user_access_login)) {
                    $arr_menu[] = [
                        'id'   => $MenuAdmin->menu_admin_id,
                        'name' => $MenuAdmin->menu_admin_name,
                        'icon' => $MenuAdmin->parent_icon,
                        'path' => $MenuAdmin->link,
                    ];
                }

            } else {

                if (!empty($arr_submenu)) {
                    $arr_menu[] = [
                        'id'      => $MenuAdmin->menu_admin_id,
                        'name'    => $MenuAdmin->menu_admin_name,
                        'icon'    => $MenuAdmin->parent_icon,
                        'submenu' => $arr_submenu,
                    ];
                }
            }
        }

        $data = [
            'user_menu'   => $arr_menu,
            'user_access' => $arr_user_access_login,
        ];

        if ($role_id == '2') {
            $master_dealer_id = Auth::user()->master_dealer_id;

            $MasterDealer = MasterDealer::find($master_dealer_id);

            $data['template_color'] = $MasterDealer->template_color ?? null;
            $data['md_logo']        = $MasterDealer->md_logo ?? null;
        }

        return responseSuccessData($data);
    }
}