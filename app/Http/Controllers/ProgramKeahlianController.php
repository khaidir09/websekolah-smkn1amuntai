<?php

namespace App\Http\Controllers;

use App\Models\Competency;
use Illuminate\Http\Request;

class ProgramKeahlianController extends Controller
{
    public function index()
    {
        $competencies = Competency::with('galleries')->get();
        return view('pages.program-keahlian',[
            'competencies' => $competencies,
        ]);
    }

    public function details(Request $request, $id, $slug)
    {
        $competencies = Competency::with(['galleries', 'teachers'])->findOrFail($id);
        return view('pages.program-keahlian-detail',[
            'competencies' => $competencies,
        ]);
    }
}
