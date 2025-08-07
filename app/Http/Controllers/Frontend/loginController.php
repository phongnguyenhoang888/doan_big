<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\UserRequest;
use App\Http\Requests\memberRequest;
use Illuminate\Support\Facades\Auth;
class loginController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return view('/Frontend/home/index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }


    public function register()
    {
        //
        return view("/Frontend/member/Register");
    }
    public function inset_register(UserRequest $request) 
    {
        $laydata = [
            "name"=>$request->input("name"),
            "email"=>$request->input("email"),
            "phone"=>$request->input("phone"),
            "password" => bcrypt($request->input("password")), // ma hoa mật khẩu
            "level" => 0 // Mặc định level member là 0
        ];

         // kiem tra file neu co file uploa thif dua vao data basse
         $file = $request->file('avatar');
         $laydata['avatar'] = $file->getClientOriginalName();
         //var_dump($laydata);
         //exit;
        if(User::insert($laydata)){
            if(!empty($file)){
                $file->move('upload/user/avatar', $file->getClientOriginalName());
            }
            return redirect('/Frontend/member/Login')->with('success', __('Thêm thành công, vui lòng đăng nhập!'));
            
        }else{
            return redirect()->back()->withErrors(' that bai');
        }
        
    }
    /**
     * Store a newly created resource in storage.
     */
    public function get_login()
    {
        return view('/Frontend/member/Login');
        //
    }

    public function post_login(memberRequest $request)
    {   
        
        $login =[
            'email'=>$request->email,
            'password'=>$request->password,
            'level'=>0
        ];

        // var_dump($login);
        // exit;
        $remember = false;

        if($request->remember_me){
            $remember = true;
        }
        if(Auth::attempt($login, $remember)){
            
             // Đăng nhập thành công va veef trang home
            return redirect('/Frontend/home/index');
        }else{
            // return redirect('/Frontend/member/Register');
         // thông báo lỗilỗi
            return redirect()->back()->withErrors(['err' => 'Lỗi email hoặc mật khẩu không đúng!']);

        }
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
