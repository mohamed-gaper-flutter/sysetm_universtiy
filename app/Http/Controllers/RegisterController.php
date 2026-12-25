<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegisterController extends Controller
{
   public function register(){
    return view('register_main.register');
   }
  public function login(){
    return view('register_main.login');
  }
}
