<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HelloController extends Controller
{
   public function greet($name){
       // return "<h1>Hello from HelloController</h1>";
        return view ('hi', compact('name'));
    }

}
