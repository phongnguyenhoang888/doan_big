<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\my_product;
use App\Models\category;
use App\Models\brand;
use App\Http\Requests\ProductRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

use Intervention\Image\Laravel\Facades\Image;




class my_productController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $User_id = Auth::id();
        $data = my_product::where('id_user',$User_id)->get();
       
        //dd($data);
        return view('/Frontend/account/my_product', compact('data' ));
    }

    /**
     * Show the form for creating a new resource
     */

     public function detail(){
        $data_category = category::all();
        $data_brand = brand::all();
        $id_user = Auth::User()->id;
        return view('/Frontend/account/add_product', compact('data_category','data_brand', 'id_user'));
     }
     
    public function insert_product(ProductRequest $request)
    {
        //
     //   $data =$request->all();
        //dd($data);
        // xu ly nhiu hinh anh va nhan bang chung len 
        $data_img = [];

        if($request->hasFile('hinhanh'))
        {
            foreach($request->file('hinhanh')as $value)
            {
                $img = Image::read($value);

                $anh_goc = $value->getClientOriginalName();
                $anh_goc2 = "hinh50_".$value->getClientOriginalName();
                $anh_goc3 = "hinh200_".$value->getClientOriginalName();

                $path = public_path('upload/my_product/'.$anh_goc);
                $path2 = public_path('upload/my_product/'.$anh_goc2);
                $path3 = public_path('upload/my_product/'.$anh_goc3);

                $img ->save($path);
                $img ->resize(85, 84)->save($path2);
                $img ->resize(200, 300)->save($path3);

                $data_img[]= $anh_goc;

                // dd($data_img);


            }
       
        }


        // new my_product dai dien cho bang my_product trong DB
        $my_product = new my_product();

        $my_product->hinhanh = json_encode($data_img);
        //dd($my_product);
        $my_product->id_user = auth()->id();
        $my_product->name = $request->input('name');
        $my_product->price =$request->input('price');
        $my_product->id_category = $request->input('id_category');
        $my_product->id_brand= $request->input('id_brand');
        $my_product->status = $request->input('status', 0);
        //filled('sale') kiểm tra xem trường sale có tồn tại và không rỗng (NULL, "" hoặc false).
        //Nếu sale không có giá trị, Laravel sẽ gán 0.
        $my_product->sale = $request->filled('sale') ? $request->input('sale') : 0;
        $my_product->company =$request->input('company');
        $my_product->description =$request->input('description');
        $my_product->save();
        

       
            return redirect()->back()->with('success', __('them thanh cong '));
            // return redirect('/Admin/Country');
     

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
    public function show_product($id)
    {
        //
        $data_show = my_product::where('id',$id)->first();
       // dd($data_show);
       $data_category = category::all();
       $data_brand = brand::all();
       $id_user = Auth::User()->id;


       
        //$data_show->hinhanh
        //Đây là dữ liệu hình ảnh được lấy từ database.
        //json_decode() chuyển đổi chuỗi JSON thành mảng PHP.
        //Tham số true giúp chuyển JSON thành mảng thay vì object.
       $imagelist = json_decode($data_show->hinhanh, true);
       //dd($imagelist);
        return view('/Frontend/account/Edit_product', compact('data_show', 'data_category','data_brand','id_user', 'imagelist'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function Edit_product(Request $request, $id)
    {
        //  
        $data = $request->all();
        // dd($data);  
        $imagelist = my_product::find($id);
        $hinh_cu = json_decode($imagelist->hinhanh, true);
         // dd($hinh_cu);
        $hinh_xoa = $request->input('hinhxoa', []); // Hình cần xóa (từ checkbox)

        //xoa trong tu muc my_product
        foreach ($hinh_xoa as $hinh) {
            $duong_dan = public_path('upload/my_product/' . $hinh);
            if (File::exists($duong_dan)) {
                File::delete($duong_dan);
            }
        }
        // xoas  hinh muon xoa trong list hinh cu 
        $hinhconlai = array_values(array_diff($hinh_cu, $hinh_xoa));

      // dung foeach 
      // duyet qua cac phan tu can xoa trong list hinh xoa 
      // tim key trong list hinh cu
      // 
        // foreach ($hinh_xoa as $value) {
        //     $key = array_search($value, $hinh_cu);
        //     if ($key !== false) {
        //         unset($hinh_cu[$key]);
        //     }
        // }
        //$hinhconlai = array_values($hinh_cu); // Đánh chỉ mục lại
       // dd($hinhconlai);
        //dd($hinh_xoa);
        $hinhmoi = $request->file('hinhanh', []); // Hình mới được upload
        
       // dd($hinhmoi);
         // Kiểm tra tổng số hình sau khi cập nhật
         $data_final = []; 

         //  Kiểm tra tổng số hình ảnh (không được quá 3)
         if (count($hinhconlai) + count($hinhmoi) > 3) {
            return redirect()->back()->withErrors('vuot muc 3');

         } 
         
         // 2 Nếu có hình mới, xử lý upload & resize
         if ($request->hasFile('hinhanh')) {
             foreach ($request->file('hinhanh') as $value) {
                 $img = Image::read($value);
         
                 // Tạo tên file
                 $anh_goc  = time() . '_' . $value->getClientOriginalName();
                 $anh_goc2 = "hinh50_" . $anh_goc;
                 $anh_goc3 = "hinh200_" . $anh_goc;
         
                 // Đường dẫn lưu ảnh
                 $path  = public_path('upload/my_product/' . $anh_goc);
                 $path2 = public_path('upload/my_product/' . $anh_goc2);
                 $path3 = public_path('upload/my_product/' . $anh_goc3);
         
                 // Lưu ảnh với kích thước khác nhau
                 $img->save($path);
                 $img->resize(85, 84)->save($path2);
                 $img->resize(200, 300)->save($path3);
         
                 // Thêm vào danh sách hình mới
                 $data_final[] = $anh_goc;
             }
         }
         
         //  Gộp danh sách hình còn lại + hình mới
         $hinh_final = array_merge($hinhconlai, $data_final);
         
        // dd($hinh_final); // Kiểm tra kết quả
            // new my_product dai dien cho bang my_product trong DB
        $my_product = my_product::find($id);

        $my_product->update([
            'hinhanh' => json_encode($hinh_final),
            'id_user' => auth()->id(),
            'name' => $request->input('name'),
            'price' => $request->input('price'),
            'id_category' => $request->input('id_category'),
            'id_brand' => $request->input('id_brand'),
            'status' => $request->input('status', 0),
            'sale' => $request->filled('sale') ? $request->input('sale') : 0,
            'company' => $request->input('company'),
            'description' => $request->input('description'),
        ]);

       
            return redirect()->back()->with('success', __('them thanh cong '));
            // return redirect('/Admin/Country');
       
    }

    
    /**
     * Update the specified resource in storage.
     */
    public function delete( $id)
    {
        //
        $data_id_xoa = my_product::find($id);
        $data_id_xoa->delete();

        if($data_id_xoa){
            return redirect()->back()->with('success', __('xoa  thanh cong '));
          }else{
            return redirect()->back()->withErrors('xoa that bai');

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
