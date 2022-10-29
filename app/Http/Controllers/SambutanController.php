<?php

namespace App\Http\Controllers;

use App\Models\Speech;
use Illuminate\Http\Request;

class SambutanController extends Controller
{
    public function index()
    {
        $speeches = Speech::all();
        return view('pages.sambutan',[
            'speeches' => $speeches,
        ]);
    }
}
