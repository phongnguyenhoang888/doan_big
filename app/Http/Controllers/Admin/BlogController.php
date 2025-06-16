<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\models\product;
use App\Http\Requests\BlogRequest;
class BlogController extends Controller
{
     /**
     * Create a new controller instance.
     *
     * @return void
     */
    // dang nhap tam thoithoi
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
        $data = product::all();
        return view('Admin/Blog', compact('data'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function add(){
        return view('Admin/addBlog');
    }
    public function insert(BlogRequest $request)
    {
        //
        $laydata =[
            'ten_san_pham'=> $request->input('ten_san_pham'),
            'price'=>$request->input('price'),
            'mo_ta'=>$request->input('mo_ta'),
           // 'avatar'=>$request->file('avatar'),
        ];
         // lay thong tin file cua file upload
         //$file = $request ->avatar;

         // kiem tra file neu co file uploa thif dua vao data basse
         $file = $request->file('avatar');
         $laydata['avatar'] = $file->getClientOriginalName();

        //var_dump ($laydata);
        //var_dump($data);
        //exit;
        if(product::insert($laydata)){
            if(!empty($file)){
                $file->move('upload/product/avatar', $file->getClientOriginalName());
            }
            return redirect()->back()->with('success', __('them san pham thanh cong '));
            // return redirect('/Admin/Country');
        }else{
            return redirect()->back()->withErrors(' that bai');

        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function Edit($id){
        $data_edit = product::where('id', $id)->first();
        return view('/Admin/EditBlog', compact('data_edit'));
    }
   
   
    public function update(BlogRequest $request,$id)
    {
        $data_up = product::findOrFail($id);

        $data_update = $request->all();
        // lay file
        $file = $request->avatar;
        if (!empty($file)) {
            $data_update['avatar'] = $file->getClientOriginalName();
        }

        if($data_up->update($data_update)){
            if(!empty($file)){
                $file->move('upload/product/avatar', $file->getClientOriginalName());
            }
            return redirect()->back()->with('success', __('Update profile success.'));
        }else{
            return redirect()->back()->withErrors('update that bai');

        }
        
        //
         //xg thi update het thong tin nguoi dung vao
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function Delete($id)
    {
        //
           // Tìm data_id theo ID
           $data_id = product::findOrFail($id);

           // dd($data_id);
            //exit;
             // Xóa data_id
             $data_id->delete();
             return redirect()->back()->with('success', __('xoa gia thanh cong '));
    }
}
 