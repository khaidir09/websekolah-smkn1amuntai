<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\News;
use App\Models\User;
use App\Models\Banner;
use App\Models\Competency;
use App\Models\Extracurricular;
use App\Models\Information;
use App\Models\TotalStudent;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $competencies = Competency::all();
        $banners = Banner::all();
        $extracurriculars = Extracurricular::all();
        $informations = Information::all()->reverse()->take(7);
        $news = News::all()->reverse()->take(3);
        $achievements = Achievement::all()->reverse()->take(5);
        $total_students = TotalStudent::find(1);
        $total_guru = User::where('status', 'Guru')->count();
        $total_tas = User::where('status', 'TAS')->count();
        $guru_pns = User::where('status', 'Guru')->where('status_pegawai', 'PNS')->count();
        $guru_pppk = User::where('status', 'Guru')->where('status_pegawai', 'PPPK')->count();
        $guru_provinsi = User::where('status', 'Guru')->where('status_pegawai', 'Kontrak Provinsi')->count();
        $guru_sekolah = User::where('status', 'Guru')->where('status_pegawai', 'Honor Sekolah')->count();
        $tas_pns = User::where('status', 'TAS')->where('status_pegawai', 'PNS')->count();
        $tas_provinsi = User::where('status', 'TAS')->where('status_pegawai', 'Kontrak Provinsi')->count();
        $tas_sekolah = User::where('status', 'TAS')->where('status_pegawai', 'Honor Sekolah')->count();
        return view('pages.home',[
            'competencies' => $competencies,
            'informations' => $informations,
            'news' => $news,
            'banners' => $banners,
            'achievements' => $achievements,
            'total_students' => $total_students,
            'extracurriculars' => $extracurriculars,
            'total_guru' => $total_guru,
            'total_tas' => $total_tas,
            'guru_pns' => $guru_pns,
            'guru_pppk' => $guru_pppk,
            'guru_provinsi' => $guru_provinsi,
            'guru_sekolah' => $guru_sekolah,
            'tas_pns' => $tas_pns,
            'tas_provinsi' => $tas_provinsi,
            'tas_sekolah' => $tas_sekolah
        ]);
    }
}
