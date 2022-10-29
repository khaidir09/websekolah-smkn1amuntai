<?php

namespace App\Http\Controllers;

use App\Models\Vision;
use Illuminate\Http\Request;

class VisiController extends Controller
{
    public function index()
    {
        $visions = Vision::all();
        return view('pages.visi',[
            'visions' => $visions
        ]);
    }
}
