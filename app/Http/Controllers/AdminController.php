<?php

namespace App\Http\Controllers;

use App\Http\Requests\AdminRequest;
use App\Models\departments;
use Illuminate\Http\Request;

class AdminController extends Controller
{
   public function index(){
        return view('Admin.index');
   }

   // function create(){
   //    $dataCreate = departments::all();
   //    return view('Admin.index',['dataCreate' => $dataCreate]);
   // }
   // public function store(AdminRequest $request){
   //    $dataDepartment = new departments();
   //    $dataDepartment->nameDepartment = $request->nameDepartment;
   //    $dataDepartment->save();
     
   //    return redirect()->route('AdminController.index');
   // }
}
