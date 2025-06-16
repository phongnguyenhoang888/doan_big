<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\models\category;
class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

        $data = category::all();
        return view('/Admin/category_and_brand/menu_category', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */

     public function add(){

        return view('/Admin/category_and_brand/add_category');
     }
    public function insert_cate(Request $request)
    {
        //
        $laydata =[
            'category'=> $request->input('category'),
        ];

        //dd($laydata);
        //exit;
        if(category::insert($laydata)){
            return redirect()->back()->with('success', __('them loai san pham thanh cong '));
          
        }else{
            return redirect()->back()->withErrors(' that bai');

        }
    }

    public function delete($id){
           // Tìm data_id theo ID
        $data_id = category::findOrFail($id);

       // dd($data_id);
        //exit;
         // Xóa data_id
         $data_id->delete();
         return redirect()->back()->with('success', __('xoa  thanh cong '));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
