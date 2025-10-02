<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\eskul;  
class eskulController extends Controller
{
      public function index()   
    {
        $data = eskul::all();
        return view('eskul', compact('data'));
    }
    //
}
