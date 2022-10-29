<?php

namespace App\Http\Controllers;

use App\Models\History;
use Illuminate\Http\Request;

class SejarahController extends Controller
{
    public function index()
    {
        $histories = History::all();
        return view('pages.sejarah',[
            'histories' => $histories
        ]);
    }
}
