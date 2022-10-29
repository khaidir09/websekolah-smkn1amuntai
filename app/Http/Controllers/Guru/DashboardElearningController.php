<?php

namespace App\Http\Controllers\Guru;

use App\Models\Course;
use App\Models\Elearning;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use App\Http\Requests\Admin\ElearningRequest;
use App\Models\Competency;

class DashboardElearningController extends Controller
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
            $query = Elearning::with('course', 'competency')->where('users_id', Auth::user()->id)->get();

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
                                <a class="dropdown-item" href="' . route('elearning.edit', $item->id) . '">
                                    Sunting
                                </a>
                                <form action="' . route('elearning.destroy', $item->id) .'" method="POST">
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
            ->editColumn('created_at', function($item) {
                return $item->created_at = date('d-m-Y');
            })
            ->rawColumns(['action', 'created_at'])
            ->make(true);
        }

        return view('pages.guru.elearning.index');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $courses = Course::all();
        $competencies = Competency::all();
        return view('pages.guru.elearning.create', [
            'courses' => $courses,
            'competencies' => $competencies
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(ElearningRequest $request)
    {
        $data = $request->validated();

        $data['document'] = $request->file('document')->store('assets/elearning', 'public');

        Elearning::create($data);

        return redirect()->route('elearning.index');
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
        $item = Elearning::findOrFail($id);
        $courses = Course::all();
        $competencies = Competency::all();
        
        return view('pages.guru.elearning.edit', [
            'item' => $item,
            'courses' => $courses,
            'competencies' => $competencies
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $data = $request->all();

        $item = Elearning::find($id);

        $item->update($data);

        return redirect()->route('elearning.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
