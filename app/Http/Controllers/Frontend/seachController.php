<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\my_product;
use App\Models\category;
use App\Models\brand;
use Illuminate\Http\Request;

class seachController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index_seach(Request $request)
    {
        //
        $key = $request->keyword;
        $data_product = my_product::where('name', 'like', "%{$key}%")->get();
     

        //dd($key);
        return view('Frontend/seach/seach', compact('data_product', 'key'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function index_change_search(Request $request)
    {
        $data_category = category::all();
        $data_brand = brand::all();
        $query = my_product::query();

        //filled() là hàm của Laravel, kiểm tra xem trường "name trong request có tồn tại và không rỗng hay không.
        if($request->filled('text_search')){
            $query->where('name','like', "%{$request->text_search}%");
        }
        if($request->filled('id_brand')){
            $query->where('id_brand',$request->id_brand);
        }
        if($request->filled('id_category')){
            $query->where('id_category',$request->id_category);
        }
        if ($request->filled('price_range')) {
            [$min, $max] = explode('-', $request->price_range);
            $query->whereBetween('price', [$min, $max]);
        }
        // dd($query->toSql(), $query->getBindings());
//        @dd(request('text_search'), request('id_brand'), request('id_category'), request('price_range'));

       $products = $query->orderBy('created_at','desc')->paginate(6)->appends($request->query());

        return view('Frontend/seach/search_change', compact('data_category', 'data_brand','products'));
        
    }
     public function create()
    {
        //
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
