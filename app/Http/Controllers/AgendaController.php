<?php

namespace App\Http\Controllers;

use App\Models\Agenda;

class AgendaController extends Controller
{
    public function index()
    {
        $agendas = Agenda::all();
        return view('pages.agenda',[
            'agendas' => $agendas,
        ]);
    }
}
