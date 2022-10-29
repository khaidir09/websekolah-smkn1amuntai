<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Speech;
use App\Models\TotalStudent;
use App\Models\Vision;
use App\Models\Rule;

class DashboardInformasiUmumController extends Controller
{
    public function index()
    {
        $speeches = Speech::all();
        $visions = Vision::all();
        $total_students = TotalStudent::all();
        $rules = Rule::all();

        return view('pages.admin.dashboard-informasi-umum',[
            'speeches' => $speeches,
            'visions' => $visions,
            'total_students' => $total_students,
            'rules' => $rules
        ]);
    }
}
