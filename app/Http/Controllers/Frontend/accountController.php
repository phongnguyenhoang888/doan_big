<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class accountController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       
        $id = Auth::user()->id;
        $ten = Auth::user()->name;
        $gmail = Auth::user()->email;
        $phone = Auth::user()->phone;
        $diachi = Auth::user()->address;
        $avatar = Auth::user()->avatar;
        $level  = Auth::user()->level;
        return view("/Frontend/account/account", compact('id','ten','gmail','phone','diachi','avatar','level'));
    }

    /**
     * Show the form for creating a new resource.
     */
   public function update(Request $request){
      

    
          // laasy id cua user
          $user_ID = Auth::id();

          // viet ham sql lay all thong tin cua user  cos id = id truyen vao
          $user = User::findOrFail($user_ID);
  
          // lay data tu form nhap vao
          $data =$request->all();
  
      //  dd($data);

       //  exit;     
       // lay thong tin file cua file upload
          $file = $request ->avatar;
  
          // kiem tra file neu co file uploa thif dua vao data basse
          if(!empty($file)){
              $data['avatar'] = $file->getClientOriginalName();
          }
  
  //  var_dump($data);
  //        exit;
        
          // kiem tra pass neu co nhap pass moi
           
          if($data['password']){
              // neu nguoi dung pass moi thi ma hoa roi dua vao mang data
              $data['password'] = bcrypt($data['password']);
          }else{
              // neu ko co thi lay pass cu cua nguoi dung
              $data['password']=$user->password;
          }
          //var_dump($data);
          //        exit;var_dump($data);
          // exit;
          //xg thi update het thong tin nguoi dung vao
          if($user->update($data)){
              if(!empty($file)){
                  $file->move('upload/user/avatar', $file->getClientOriginalName());
              }
              return redirect()->back()->with('success', __('Update profile success.'));
          }else{
              return redirect()->back()->withErrors('update that bai');
  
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
    public function show( $id)
    {
        //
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
