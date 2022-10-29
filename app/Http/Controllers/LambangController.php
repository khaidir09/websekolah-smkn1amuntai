<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LambangController extends Controller
{
    public function index()
    {
        return view('pages.lambang');
    }
}
