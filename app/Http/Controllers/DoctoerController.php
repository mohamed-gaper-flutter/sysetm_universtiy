<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DoctoerController extends Controller
{
   public function index(){
    return view('Doctoer.index');
   }
}
