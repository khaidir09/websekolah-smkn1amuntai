<?php

namespace App\Http\Controllers;

use App\Models\Information;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InformasiController extends Controller
{
    public function index()
    {
        return view('pages.informasi');
    }

    public function details(Request $request, $id, $slug)
    {
        $items = Information::all()->reverse()->take(10);
        $informations = Information::findOrFail($id);
        return view('pages.informasi-detail',[
            'informations' => $informations,
            'items' => $items
        ]);
    }
}
