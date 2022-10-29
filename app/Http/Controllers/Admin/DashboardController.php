<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Elearning;
use App\Models\Extracurricular;
use App\Models\Information;
use App\Models\News;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $pengguna = User::count();
        $guru = User::where('status', 'Guru')->count();
        $tas = User::where('status', 'TAS')->count();
        $elearning = Elearning::count();
        $ekskul = Extracurricular::count();
        $informasi = Information::count();
        $berita = News::count();
        $prestasi = Achievement::count();
        $user = Auth::user();

        return view('pages.admin.dashboard',[
            'user' => $user,
            'pengguna' => $pengguna,
            'guru' => $guru,
            'tas' => $tas,
            'elearning' => $elearning,
            'ekskul' =>$ekskul,
            'informasi' =>$informasi,
            'berita' =>$berita,
            'prestasi' =>$prestasi,
        ]);
    }
}
