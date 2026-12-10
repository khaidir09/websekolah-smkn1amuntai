<?php

namespace App\Http\Controllers\Guru;

use App\Models\User;
use App\Models\ClassRoom;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\Admin\UserRequest;
use Yajra\DataTables\Facades\DataTables;

class DashboardSiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (request()->ajax()) {
            $query = User::with('classroom')->where('class_rooms_id', $this->waliKelasClassId())->where('status', 'Siswa')->get();

            return DataTables::of($query)
                ->addColumn('action', function ($item) {
                    return '
                    <div class="btn-group">
                        <a  class="btn btn-primary" href="' . route('siswa-kelas.edit', $item->id) . '">
                            Lihat Data
                        </a>
                    </div>
                ';
                })
                ->editColumn('avatar', function ($item) {
                    return $item->avatar ? '<img src="' . Storage::url($item->avatar) . '" style="height: 100px; width: 100px;" />' : '<img src="https://ui-avatars.com/api/?name={{ $item->name }}"
                                class="rounded img-user" style="height: 100px; width: 100px;">';
                })
                ->rawColumns(['avatar', 'action'])
                ->make();
        }

        return view('pages.guru.siswa.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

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
        $item = User::with('classroom')
            ->where('status', 'Siswa')
            ->where('class_rooms_id', $this->waliKelasClassId())
            ->findOrFail($id);
        $classrooms = ClassRoom::all();

        return view('pages.guru.siswa.edit', [
            'item' => $item,
            'classrooms' => $classrooms
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */

    /** Kelas yang dibina guru login; 403 bila guru bukan wali kelas. */
    private function waliKelasClassId(): int
    {
        $classId = Auth::user()->class_rooms_id;
        abort_if(! $classId, 403);

        return (int) $classId;
    }
}
