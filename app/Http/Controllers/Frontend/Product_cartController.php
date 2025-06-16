<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Product_cartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function show_cart()
    {
        //

        $lay_session = session()->get('product');
        // dd($lay_session);
        return view('/Frontend/cart/Cart_product', compact('lay_session'));
    }

    /**
     * Show the form for creating a new resource.
     */

     public function update_tang(Request $request){
        $id_product = $request->id_product_cart;
        $qty_tang = $request->qty_tang;
       // dd($qty_tang);
       $gio_hang = session()->get('product');
    //    dd($gio_hang);
        
    foreach ($gio_hang as &$value) { // CHÚ Ý dấu & ở đây
        if ($value['id'] == $id_product) {
            $value['qty'] = $qty_tang;
            break;
        }
    }
    session()->put('product', $gio_hang); // Đưa session ra ngoài loop để đảm bảo chắc chắn
    

        // dd($gio_hang);
        return response()->json([
            'cart' => session()->get('product')
          
        ]);

     }
     public function update_tru(Request $request){
        $id_product = $request->id_product_cart;
        $qty_tang = $request->qty_tang;
       // dd($qty_tang);
       $gio_hang = session()->get('product');
    //    dd($gio_hang);
        
    foreach ($gio_hang as &$value) { // CHÚ Ý dấu & ở đây
        if ($value['id'] == $id_product) {
            $value['qty'] = $qty_tang;
            break;
        }
    }
    session()->put('product', $gio_hang); // Đưa session ra ngoài loop để đảm bảo chắc chắn
    

        // dd($gio_hang);
        return response()->json([
            'cart' => session()->get('product')
          
        ]);

     }
     // xoa product trong sess
     public function update_delete(Request $request){
        $id_product = $request->id_product_cart;
        $gio_hang = session()->get('product');
        foreach ($gio_hang as $key => $value) {
            if ($value['id'] == $id_product) {
                unset($gio_hang[$key]);
                break;
            }
        }
        session()->put('product', $gio_hang);

	return response()->json(['success' => true]);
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
