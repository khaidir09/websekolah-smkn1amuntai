<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Elearning;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $data = Course::where('category', 'Muatan Nasional')->get();
        $item = Course::where('category', 'Muatan Kewilayahan')->get();
        $materi = Course::where('category', 'Muatan Peminatan Kejuruan')->get();
        $mapel = Course::where('category', 'Kompetensi Keahlian')->get();
        return view('pages.course',[
            'data' => $data,
            'item' => $item,
            'materi' => $materi,
            'mapel' => $mapel
        ]);
    }
}
