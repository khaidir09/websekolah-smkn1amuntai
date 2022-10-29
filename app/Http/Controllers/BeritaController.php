<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index()
    {
        return view('pages.berita');
    }
    public function details(Request $request, $id, $slug)
    {
        $items = News::all()->reverse()->take(5);
        $news = News::findOrFail($id);
        return view('pages.berita-detail',[
            'news' => $news,
            'items' => $items
        ]);
    }
}
