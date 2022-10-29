<?php

namespace App\Http\Controllers\Siswa;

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
        $user = Auth::user();
        return view('pages.siswa.dashboard', [
            'user' => $user
        ]);
    }
}
