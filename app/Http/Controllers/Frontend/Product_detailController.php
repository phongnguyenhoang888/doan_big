<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\my_product;
use DB;
use Illuminate\Http\Request;

class Product_detailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function show_product()
    {
        //
      //  return view('/Frontend/product_detal/product-details');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function id_product($id)
    {
        //
        $data_brand = DB::table('my_product')
        // join toi bang myproduct co id_brand trong my product = vs id trong bang brand
        ->join('brand', 'my_product.id_brand', '=', 'brand.id')
        ->select('my_product.*', 'brand.brand as brand_name')
        ->where('my_product.id', $id)
        ->first();

        $data_id_category = DB::table('my_product')
        ->join('category', 'my_product.id_category', '=', 'category.id') 
        ->select('my_product.*', 'category.category as category_name')
        ->where('my_product.id', $id)
        ->first();

       
    
        $data_id = my_product::where('id',$id)->first();
        $imagelist = json_decode($data_id->hinhanh, true);
        // dd($imagelist);
        return view('/Frontend/product_detal/product-details', compact('data_id', 'data_brand','data_id_category','imagelist'));
        //dd($data_id);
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
