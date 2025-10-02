<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\eskul;  
class galeriController extends Controller
{
      public function index()   
    {
        $data = galeri::all();
        return view('galeri', compact('data'));
    }
    //
}
