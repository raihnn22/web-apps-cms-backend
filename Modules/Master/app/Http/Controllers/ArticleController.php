<?php

namespace Modules\Master\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Master\Models\Article;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ArticleController extends Controller implements HasMiddleware {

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

        $permissionKey = 'master-article';

        return [
            'auth',
            new Middleware('permission:' . $permissionKey . '-view', only: ['index', 'show']),
            new Middleware('permission:' . $permissionKey . '-create', only: ['create', 'store']),
            new Middleware('permission:' . $permissionKey . '-update', only: ['edit', 'update']),
            new Middleware('permission:' . $permissionKey . '-delete', only: ['destroy']),
        ];
    }

    /**
     * Display a listing of the resource.
     */
    public function index() {
        $Article = Article::with('company');

        $arr_filter = [
            'company.company_name',
            'title',
            'content',
            'status:eq',
        ];

        $Article = search_table($Article, $arr_filter);

        return responsePagination($Article);
    }

    /**
     * Show the specified resource.
     */
    public function show($id) {
        $Article = Article::find($id);

        return responseData($Article);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {

        $rules = [
            'company_id' => 'required',
            'title'      => 'required',
            'content'    => 'required',
        ];

        $customMessages = [
            'company_id.required' => 'Company Wajib Diisi!',
            'title.required'      => 'Judul Article Wajib Diisi!',
            'content.required'    => 'Isi Article Wajib Diisi!',
        ];

        $request->validate($rules, $customMessages);

        $arrInput = [
            'title'      => $request->title,
            'content'    => $request->content,
            'status'     => $request->status,
            'image'      => $request->image,
            'company_id' => $request->company_id,
        ];

        $Article = new Article;

        $Article = checkField($Article, $arrInput);

        $Article->save();

        setLog('Create Article', 'CREATE', $Article->title, $Article);

        return responseSuccessData($Article);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) {

        $rules = [
            'company_id' => 'required',
            'title'      => 'required',
            'content'    => 'required',
        ];

        $customMessages = [
            'company_id.required' => 'Company Wajib Diisi!',
            'title.required'      => 'Judul Article Wajib Diisi!',
            'content.required'    => 'Isi Article Wajib Diisi!',
        ];

        $request->validate($rules, $customMessages);

        $arrInput = [
            'title'      => $request->title,
            'content'    => $request->content,
            'status'     => $request->status,
            'image'      => $request->image,
            'company_id' => $request->company_id,
        ];

        $Article = Article::find($id);

        if ($Article == null) {
            return responseNotFound();
        }

        $oldValues = $Article->replicate();

        $Article = checkField($Article, $arrInput);

        $Article->save();

        setLog('Update Article', 'UPDATE', $Article->title, $Article, $oldValues);

        return responseSuccessData($Article);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id) {
        $Article = Article::find($id);

        if ($Article == null) {
            return responseNotFound();
        }

        $oldValues = $Article->replicate();

        $Article->delete();

        setLog('Delete Article', 'DELETE', $oldValues->title, $Article);

        return responseSuccess();
    }
}
