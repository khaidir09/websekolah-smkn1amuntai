<?php

namespace App\Http\Controllers;

use App\Models\VideoCategory;
use App\Models\VideoItem;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index()
    {
        $video_kegiatan = VideoCategory::where('id', '1')->get();
        $video_pembelajaran = VideoCategory::where('id', '2')->get();
        $video_siswa = VideoCategory::where('id', '3')->get();
        $video_informasi = VideoCategory::where('id', '4')->get();
        $total_video_kegiatan = VideoItem::with('videocategory')->where('video_categories_id', '1')->count();
        $total_video_pembelajaran = VideoItem::with('videocategory')->where('video_categories_id', '2')->count();
        $total_video_siswa = VideoItem::with('videocategory')->where('video_categories_id', '3')->count();
        $total_video_informasi = VideoItem::with('videocategory')->where('video_categories_id', '4')->count();
        return view('pages.galeri-video',[
            'video_kegiatan' => $video_kegiatan,
            'video_pembelajaran' => $video_pembelajaran,
            'video_siswa' => $video_siswa,
            'video_informasi' => $video_informasi,
            'total_video_kegiatan' => $total_video_kegiatan,
            'total_video_pembelajaran' => $total_video_pembelajaran,
            'total_video_siswa' => $total_video_siswa,
            'total_video_informasi' => $total_video_informasi,
        ]);
    }

    public function details(Request $request, $id, $slug)
    {
        $video_items = VideoItem::with(['videocategory'])->where('video_categories_id', $id)->get()->reverse();
        return view('pages.galeri-video-detail',[
            'video_items' => $video_items,
        ]);
    }
}
