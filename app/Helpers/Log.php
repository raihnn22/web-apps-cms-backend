<?php
use App\Models\AuditTrail;
use Illuminate\Support\Facades\Request;

if (!function_exists('setLog')) {
    function setLog($activity, $action, $primary_title, $curValues = [], $oldValues = []) {
        $table_name  = $curValues->getTable();
        $primary_key = $curValues->getKeyName();
        $primary_id  = $curValues[$primary_key] ?? null;

        unset($curValues['created_at']);
        unset($curValues['created_by']);
        unset($curValues['updated_at']);
        unset($curValues['modified_by']);
        unset($curValues['deleted_at']);

        $old_value = [];
        $new_value = [];

        if ($action == 'CREATE') {
            $new_value = $curValues->toArray();
        }

        if ($action == 'UPDATE') {
            $differentItems = $curValues->getChanges();

            unset($differentItems['created_at']);
            unset($differentItems['created_by']);
            unset($differentItems['updated_at']);
            unset($differentItems['modified_by']);
            unset($differentItems['deleted_at']);

            if (count($differentItems) != 0) {
                foreach ($differentItems as $field => $value) {
                    $oldValuesField = $oldValues[$field] ?? null;

                    if ($oldValuesField != '') {
                        $old_value[$field] = $oldValuesField;
                    }
                }
            }

            $new_value = $differentItems;
        }

        if ($action == 'DELETE') {
            $old_value = $curValues->toArray();
        }

        if ($action == 'IMPORT') {
            $old_value = $oldValues;
        }

        if (count($old_value) != 0 || count($new_value) != 0 || ($action != 'CREATE' && $action != 'UPDATE' && $action != 'DELETE')) {

            $ip_address = getHeader('ip-address');

            $AuditTrail = new AuditTrail;

            $table_name_log = 'tbl_audit_trail_' . date('Y_m');

            $check_table = Schema::connection("db_log")->hasTable($table_name_log);

            if ($check_table == false) {
                DB::connection('db_log')->statement("CREATE TABLE `" . $table_name_log . "` (
                    `log_id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
                    `user_id` bigint(20) unsigned DEFAULT NULL,
                    `user_fullname` varchar(255) DEFAULT NULL,
                    `action` varchar(255) DEFAULT NULL,
                    `activity` varchar(255) DEFAULT NULL,
                    `table_name` varchar(255) DEFAULT NULL,
                    `primary_id` bigint(20) unsigned DEFAULT NULL,
                    `primary_title` varchar(255) DEFAULT NULL,
                    `url` varchar(2000) DEFAULT NULL,
                    `ip_address` varchar(255) DEFAULT NULL,
                    `user_agent` varchar(2000) DEFAULT NULL,
                    `old_value` text,
                    `new_value` text,
                    `created_at` timestamp NULL DEFAULT NULL,
                    `updated_at` timestamp NULL DEFAULT NULL,
                    `deleted_at` timestamp NULL DEFAULT NULL,
                    PRIMARY KEY (`log_id`) USING BTREE
                    ) ENGINE=InnoDB DEFAULT CHARSET=latin1 ROW_FORMAT=COMPACT;");
            }

            $AuditTrail->setTable($table_name_log);

            $AuditTrail->activity      = $activity;
            $AuditTrail->action        = $action;
            $AuditTrail->table_name    = $table_name;
            $AuditTrail->primary_id    = $primary_id;
            $AuditTrail->primary_title = $primary_title;
            $AuditTrail->user_id       = auth()->user()->id ?? NULL;
            $AuditTrail->user_fullname = auth()->user()->name ?? NULL;
            $AuditTrail->old_value     = json_encode($old_value);
            $AuditTrail->new_value     = json_encode($new_value);
            $AuditTrail->url           = maxLength(Request::fullUrl(), 2000);
            $AuditTrail->ip_address    = $ip_address;
            // $AuditTrail->ip_address    = Request::ip();
            // $AuditTrail->user_agent    = maxLength(Request::header('user-agent'), 255);
            $AuditTrail->user_agent = Request::method();
            $AuditTrail->save();
        }
    }
}

if (!function_exists('getClientIP')) {
    function getClientIP() {
        $ipaddress = '';
        if (isset($_SERVER['HTTP_CLIENT_IP'])) {
            $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
        } else if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else if (isset($_SERVER['HTTP_X_FORWARDED'])) {
            $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
        } else if (isset($_SERVER['HTTP_FORWARDED_FOR'])) {
            $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
        } else if (isset($_SERVER['HTTP_FORWARDED'])) {
            $ipaddress = $_SERVER['HTTP_FORWARDED'];
        } else if (isset($_SERVER['REMOTE_ADDR'])) {
            $ipaddress = $_SERVER['REMOTE_ADDR'];
        } else {
            $ipaddress = 'UNKNOWN';
        }

        return $ipaddress;
    }
}

function maxLength($string, $length) {

    $string = substr($string, 0, $length);

    return trim($string);
}