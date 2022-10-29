<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Requests\Admin\VideoRequest;
use App\Http\Requests\Admin\InformasiRequest;
use App\Models\VideoCategory;
use App\Models\VideoItem;

class DashboardVideoController extends Controller
{
    public function index()
    {
        if(request()->ajax())
        {
            $query = VideoItem::with('videocategory');

            return DataTables::of($query)
            ->addColumn('action', function($item){
                return '
                    <div class="btn-group">
                        <div class="dropdown">
                            <button class="btn btn-primary dropdown-toggle mr-1 mb-1"
                                type="button"
                                data-bs-toggle="dropdown">
                                Aksi
                            </button>    
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="' . route('galeri-video.edit', $item->id) . '">
                                    Sunting
                                </a>
                                <form action="' . route('galeri-video.destroy', $item->id) .'" method="POST">
                                    ' . method_field('delete') . csrf_field() .'
                                    <button type="submit" class="dropdown-item text-danger">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
        }

        return view('pages.admin.galeri-video.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $video_categories = VideoCategory::all();
        return view('pages.admin.galeri-video.create',[
            'video_categories' => $video_categories
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(VideoRequest $request)
    {
        $data = $request->validated();

        VideoItem::create($data);

        return redirect()->route('galeri-video.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $item = VideoItem::findOrFail($id);
        
        return view('pages.admin.galeri-video.edit', [
            'item' => $item
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(VideoRequest $request, $id)
    {
        $data = $request->all();

        $item = VideoItem::findOrFail($id);

        $item->update($data);

        return redirect()->route('galeri-video.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $item = VideoItem::findOrFail($id);

        $item->delete();

        return redirect()->route('galeri-video.index');
    }
}
