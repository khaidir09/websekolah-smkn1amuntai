<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaranRequest;
use App\Models\History;
use App\Models\Saran;
use App\Models\Suggestion;
use Illuminate\Http\Request;

class SaranController extends Controller
{
    public function index()
    {
        return view('pages.saran');
    }

    public function store(SaranRequest $request)
    {

        $data = $request->validated();

        Suggestion::create($data);

        return redirect('/saran')->with('message','Fasilitas sukses ditambahkan');
    }
}
