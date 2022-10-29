<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Requests\Admin\PrestasiRequest;
use App\Models\Achievement;

class DashboardPrestasiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if(request()->ajax())
        {
            $query = Achievement::query();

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
                                <a class="dropdown-item" href="' . route('prestasi.edit', $item->id) . '">
                                    Sunting
                                </a>
                                <form action="' . route('prestasi.destroy', $item->id) .'" method="POST">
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
            ->editColumn('photo', function($item) {
                return $item->photo ? '<img src="'. Storage::url($item->photo) .'" style="max-height: 100px;" />' : '';
            })
            ->rawColumns(['action', 'photo'])            
            ->make(true);
        }

        return view('pages.admin.prestasi.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.admin.prestasi.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PrestasiRequest $request)
    {
        $data = $request->validated();
        $data['photo'] = $request->file('photo')->store('assets/prestasi', 'public');

        Achievement::create($data);

        return redirect()->route('prestasi.index');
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
        $item = Achievement::findOrFail($id);
        
        return view('pages.admin.prestasi.edit', [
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
    public function update(PrestasiRequest $request, $id)
    {
        $data = $request->all();

        $item = Achievement::findOrFail($id);

        if($request->hasFile('photo')){
            $data['photo'] = $request->file('photo')->store('assets/prestasi', 'public');    
        }

        $item->update($data);

        return redirect()->route('prestasi.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $item = Achievement::findOrFail($id);

        $item->delete();

        return redirect()->route('prestasi.index');
    }
}
