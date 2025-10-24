<?php
function search_table($Collection, $arr_filter) {

    $request = request();

    foreach ($arr_filter as $filter) {

        $arr_filters = explode(':', $filter);
        $filter      = $arr_filters[0] ?? null;
        $type        = $arr_filters[1] ?? null;

        $arr_relationship = explode('.', $filter);

        if (count($arr_relationship) == 1) {
            $rel_type = 'single';
        } else {
            $rel_type  = 'rel';
            $rel_with  = $arr_relationship[0];
            $rel_field = $arr_relationship[1];
        }

        $field_filter = 'filter_' . str_replace('.', '_', $filter);
        $search_value = $request->$field_filter;

        if ($search_value != '') {

            if ($rel_type == 'single') {

                if ($type == 'eq') {
                    $Collection->where($filter, $search_value);
                } else {
                    $Collection->where($filter, 'LIKE', '%' . $search_value . '%');
                }

            } else {
                $Collection->whereRelation($rel_with, $rel_field, 'LIKE', '%' . $search_value . '%');
            }
        }
    }

    if ($request->sortBy != '') {
        $arr_sortBy = explode(':', $request->sortBy);

        $field = $arr_sortBy[0];
        $sort  = $arr_sortBy[1];

        $arr_relationship = explode('.', $field);

        if (count($arr_relationship) == 1) {
            $rel_type = 'single';
        } else {
            $rel_type  = 'rel';
            $rel_with  = $arr_relationship[0];
            $rel_field = $arr_relationship[1];
        }

        if ($rel_type == 'single') {
            $Collection->orderBy($field, $sort);
        } else {

            $Model    = $Collection->getModel();
            $Relation = $Model->$rel_with();

            $table_name     = $Model->getTable();
            $foreign_key    = $Relation->getForeignKeyName();
            $table_relation = $Relation->getRelated()->getTable();
            $table_key      = $Relation->getRelated()->getKeyName();

            $Collection->join($table_relation, $table_name . '.' . $foreign_key, '=', $table_relation . '.' . $table_key);
            $Collection->orderBy($table_relation . '.' . $rel_field, $sort);

        }
    }

    return $Collection;
}