<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\UserRequest;
use Illuminate\support\Facades\DB;
use App\Models\User;
use App\Models\country;
class UserController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {

        $data_contry = country::all();
        $ten = Auth::user()->name;
        $gmail = Auth::user()->email;
        $phone = Auth::user()->phone;
        return view('Admin/Profile', compact('ten','gmail', 'phone' ,'data_contry'));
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
    public function update(UserRequest $request)
    {
        
        // laasy id cua user
        $userID = Auth::id();

        // viet ham sql lay all thong tin cua user  cos id = id truyen vao
        $user = User::findOrFail($userID);

        // lay data tu form nhap vao
        $data =$request->all();

       //echo $data;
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

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
