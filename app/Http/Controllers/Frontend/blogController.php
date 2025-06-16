<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Auth;
use Illuminate\Http\Request;
use App\Models\product;
use App\Models\Blog;
use App\Models\User;
use App\Models\cmt;
class blogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        //paginate :: phan trang
        $data = product::paginate(3);

        return view("Frontend/blog/Blog", compact('data'));
        //
    }

    /**
     * Show the form for creating a new resource.
     */
        public function show($id)
        {
            //

            $data_detail = product::where('id',$id)->first();
            //dd($data_detail);


            // nuts quay lai bai viet 
            $pre = product::where('id','<',$data_detail->id)->orderBy('id','desc')->first();

            // nhay toi bai viet khac
            $next = product::where('id','>',$data_detail->id)->orderBy('id','asc')->first();

        //  dd($pre,$next);
        // exit;
        $avg_rate = Blog::where('id_blog', $id)->avg('rate');

        $danh_gia = round($avg_rate, 1);

        // dd($danh_gia);

        // avatar user 
        // tim ten va avatar theo id 
        //$avatar_user = User::where('id',$id)->first();
       
            // dd($id);
        //$cmt_user = cmt::where('id',$id)->get();\
            

        // hien thi cmt ra  (lay tat ca cmt)
        $comment = cmt::where('id_blog',$id)->get(); 
        
        //hien thi cmt con 
        $comment_replay = cmt::where('id_blog',$id)->get(); 
           
        return view("/Frontend/blog/BlogDetail", compact('data_detail', 'pre','next', 'danh_gia', 'comment','comment_replay'));
            //return view("Frontend/blog/BlogDetail");
        }

    /**
     * Store a newly created resource in storage.
     */

     public function xuly_rate(Request $request){
        // echo 111;
        //echo "<pre>";
        //var_dump($request->all());
        // lay du lieu tu ajax
        // Ghi log kiểm tra dữ liệu nhận được
        // Log::info('Dữ liệu từ AJAX:', $request->all());

        // // Trả về phản hồi để kiểm tra AJAX
        // return response()->json([
        //     'status' => 'success',
        //     'message' => 'Dữ liệu đã được nhận',
        //     'data' => $request->all()
        // ]);
        
        Blog::create([
            'id_user' => $request->input('id_user'),
            'id_blog' => $request->input('id_blog'),
            'rate' =>$request->input('rate'),
        ]);
     }

     public function xuly_cmt(Request $request){
        // them du lieu vao sql 
       $data =  cmt::create([
            
            'cmt'=> $request->input('Comment'),
            'id_user'=>$request->input('id_user'),
            'id_blog'=>$request->input('id_blog'),
            'name_user'=>$request->input('name_user'),
            'avatar_user'=>$request->input('avatar_user'),
           
        ]);

        // tra du lieu ve ajax
        return response()->json([
            'data'=>$data
        ]);

     }

     public function cmtreplay(Request $request){
        //

        //dd($request->all()); // 
        $cmt_repplay = cmt::create([
            'level' => $request->input('id_cmt'), 
             'cmt' => $request->input('cmt_replay'),
             'cmt_con' =>$request->input('cmt_replay'),
             'id_user'=>$request->input('id_user'),
            'id_blog'=>$request->input('id_blog'),
            'name_user'=>$request->input('ten_user'),
            'avatar_user'=>$request->input('avatar_user'),
        ]);

        return response()->json([
            'data_cmtrep'=>$cmt_repplay
        ]);
     }
  

     public function show_rate($id){
       // $avg_rate = Blog::where('id_blog', $id)->avg('rate');

       // $danh_gia = round($avg_rate, 2);

       // dd($danh_gia);

       // return view("/Frontend/blog/BlogDetail", compact('danh_gia'));
     }
    /**
     * 
     * Display the specified resource.
     */
 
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
