<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(){
        return view('Student.index');
    }
     public function courses(){
        return view('Student.courses');
    }
     public function community(){
        return view('Student.community');
    }
     public function lectures(){
        return view('Student.lectures');
    }
     public function materials(){
        return view('Student.materials');
    }
     public function schedu(){
        return view('Student.schedu');
    }
}
