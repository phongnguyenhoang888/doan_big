<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\my_product;
use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\product;
class blogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index_blog()
    {
        //

    
        $getBlogListComment = product::all();
       
        //dd($getBlogListComment);
        // co dc 1 arr: 

        // frontend: reactjs
        // return view("xxx", compact('getBlogListComment'))

        // ajax
        return response()->json([
            'blog' => $getBlogListComment
        ]);
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function show()
    {
        //

      // echo 111;
    
        $product =my_product::all();
          // ajax


          return response()->json([
            'product' => $product
        ]);
        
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
    //
    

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
