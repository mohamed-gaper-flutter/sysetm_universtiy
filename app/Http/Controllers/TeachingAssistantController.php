<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TeachingAssistantController extends Controller
{
   public function index(){
        return view('TeachingAssistant.index');
   }
}
