<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\Request;

class StrukturController extends Controller
{
    public function index()
    {
        $struktur = Organization::all();
        return view('pages.struktur',[
            'struktur' => $struktur
        ]);
    }
}
