<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use PhpParser\Builder\Function_;
use PhpParser\Node\Expr\FuncCall;

use App\Models\my_product;
use App\Models\category;
use App\Models\brand;
use App\Http\Requests\ProductRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

use Intervention\Image\Laravel\Facades\Image;
use View;


class homeController extends Controller
{
    /**
    //  * Display a listing of the resource.
    //  */
    // public function __construct()
    // {
    //     // Bảo vệ tất cả các phương thức trong controller
    //     $this->middleware('auth');
    // }

    /**
     * Display a listing of the resource.
     */
  
    public function index()
    {
        return view("/Frontend/home/index");
        //
    }
    public Function show_product(){
       
        $data_show_product = my_product::orderBy('created_at','desc')->take(6)->get();
        return view("/Frontend/home/index", compact('data_show_product'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function register()
    {
        //
        return view("/Frontend/member/Register");
    }


  
    /**
     * Store a newly created resource in storage.
     */

     public function add_to_cart_id(Request $request){
        $id_product = $request->id_product;
        // dd($id_product);
        $data_product = my_product::where('id',$id_product)->first();

       // dd($data_product);
        // $mang_product = [];
        
       
        $mang_product= [
            'id' => $data_product->id,
            'name'=> $data_product->name,
            'price'=>$data_product->price,
            'hinhanh'=>$data_product->hinhanh,
            'qty'=> 1   

        ];

       // dd($mang_product);

        
        if(session()->has(key: 'product')){
            $lay_session = session()->get('product');
            $kiem_tra =1;
            foreach($lay_session as $key =>$value){
                if($id_product == $value['id']){
                    $lay_session[$key]['qty'] +=1;
                    session()->put('product',$lay_session);
                    $kiem_tra =0;
                    break;
                }

            }if($kiem_tra == 1){
                session()->push('product',$mang_product); 
            }
        }else{
            session()->push('product',$mang_product); 
        }

        // Đếm tổng số lượng sản phẩm trong giỏ hàng để gửi về client
        // Đếm tổng số lượng sản phẩm trong giỏ hàng để gửi về client
     

        return response()->json([
            'cart' => session()->get('product')
          
        ]);
     }
   
    public function range_price(Request $request)
    {
        //
        $min = $request->input('min');
        $max = $request->input('max');
        $products = my_product::whereBetween('price', [$min, $max])->get();
        //dd($products);
         // tra du lieu ve ajax

        // dd($min, $max, $products); // 🔍 debug thử
         return response()->json([
            
            'data_price' => $products
        ]);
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
