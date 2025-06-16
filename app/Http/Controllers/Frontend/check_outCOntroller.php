<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Auth;
use Illuminate\Http\Request;
use App\Mail\MailNotify;
use Exception;
use Mail;
class check_outCOntroller extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index_checkout()
    {
        $lay_session = session()->get('product');
        //dd($lay_session);
   
        return view('/Frontend/check_out/checkout',compact('lay_session'));
        //
    }

    /**
     * Show the form for creating a new resource.
     */


    
     public function mua_hang(Request $request)
     {
        $cart = session()->get('product');
        // dd($cart);
        $data_2 = [
            'subject' => 'Đơn hàng từ ' . Auth::user()->name,
            'body'    => 'Chi tiết đơn hàng bên dưới _mm:',
            'cart'    => $cart, // Gửi giỏ hàng theo
           
        ];

        if(empty($cart)){
            return back()->with('error', 'Không có sản phẩm trong giỏ hàng');
        }
          // Gửi mail đến người đang đăng nhập
         $userEmail = Auth::user()->email;
        //  dd($userEmail);
        try {
            Mail::to($userEmail)->send(new MailNotify($data_2));
             // Xóa giỏ hàng khỏi session sau khi gửi đơn hàng
         session()->forget('product'); // Xóa giỏ hàng khỏi session

            return redirect()->back()->with('success', __('gửi đon hàng thành công .'));
        } catch (Exception $th) {
            return response()->json(['error' => $th->getMessage()]);
        }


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
