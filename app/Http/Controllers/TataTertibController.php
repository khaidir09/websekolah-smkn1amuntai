<?php

namespace App\Http\Controllers;

use App\Models\Rule;
use Illuminate\Http\Request;

class TataTertibController extends Controller
{
    public function index()
    {
        $rules = Rule::all();
        return view('pages.tata-tertib',[
            'rules' => $rules,
        ]);
    }
}
