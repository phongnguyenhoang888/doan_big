<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\support\Facades\DB;
use App\models\country;
use App\Http\Requests\CountryRequest;
class CountryController extends Controller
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

         $data = country::all();
        
        return view('Admin/Country', compact('data'));
    }


    public function add()
    {
       
        return view('Admin/addContry');
    }
    public function insert(CountryRequest $request){
       // $data = $request::all();
        $laydata =[
            'quoc_gia'=> $request->input('quoc_gia'),
        ];

        //var_dump ($laydata);
        //exit;
        if(country::insert($laydata)){
            return redirect()->back()->with('success', __('them quoc gia thanh cong '));
            // return redirect('/Admin/Country');
        }else{
            return redirect()->back()->withErrors(' that bai');

        }
        
    }
    public function xoa($id){
       
         // Tìm data_id theo ID
        $data_id = country::findOrFail($id);

       // dd($data_id);
        //exit;
         // Xóa data_id
         $data_id->delete();
         return redirect()->back()->with('success', __('xoa gia thanh cong '));
    }

    public function option(){
       // $data_country = country::all();
      //  return view('/Admin/Profile', compact('data_country'));
    }
}

