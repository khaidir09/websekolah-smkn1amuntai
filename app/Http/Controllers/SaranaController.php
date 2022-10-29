<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use Illuminate\Http\Request;

class SaranaController extends Controller
{
    public function index()
    {
        $facilities = Facility::with('galleries')->get();
        return view('pages.sarana',[
            'facilities' => $facilities
        ]);
    }
}
