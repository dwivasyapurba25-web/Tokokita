<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TentangContoller extends Controller
{
    public function index()
    {
        return view('tentang');
    }
}
