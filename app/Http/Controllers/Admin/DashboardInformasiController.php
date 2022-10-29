<?php

namespace App\Http\Controllers\Admin;

use App\Models\Information;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Requests\Admin\InformasiRequest;

class DashboardInformasiController extends Controller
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
            $query = Information::query();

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
                                <a class="dropdown-item" href="' . route('informasi.edit', $item->id) . '">
                                    Sunting
                                </a>
                                <form action="' . route('informasi.destroy', $item->id) .'" method="POST">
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
            ->rawColumns(['action', 'description'])
            ->make(true);
        }

        return view('pages.admin.informasi.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('pages.admin.informasi.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(InformasiRequest $request)
    {
        $data = $request->validated();
        
        if($request->hasFile('document')){
            $data['document'] = $request->file('document')->store('assets/informasi', 'public');    
        }

        // $data['document'] = $request->file('document')->store('assets/informasi', 'public');
        $data['slug'] = Str::slug($request->title);

        Information::create($data);

        return redirect()->route('informasi.index');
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
        $item = Information::findOrFail($id);
        
        return view('pages.admin.informasi.edit', [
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
    public function update(InformasiRequest $request, $id)
    {
        $data = $request->all();

        $item = Information::findOrFail($id);

        $data['slug'] = Str::slug($request->name);
        
        if($request->hasFile('document')){
            $data['document'] = $request->file('document')->store('assets/informasi', 'public');    
        }

        $item->update($data);

        return redirect()->route('informasi.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $item = Information::findOrFail($id);

        $item->delete();

        return redirect()->route('informasi.index');
    }
}
