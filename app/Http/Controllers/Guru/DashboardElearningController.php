<?php

namespace App\Http\Controllers\Guru;

use App\Models\Course;
use App\Models\Elearning;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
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
                return optional($item->created_at)->format('d-m-Y');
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

        $data['users_id'] = Auth::id();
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
        $item = $this->ownedOrFail($id);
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
        $item = $this->ownedOrFail($id);

        $data = $request->validate([
            'judul_materi' => ['required', 'string', 'max:255'],
            'courses_id' => ['required', 'exists:courses,id'],
            'class' => ['required', 'string', 'max:50'],
            'competencies_id' => ['required', 'exists:competencies,id'],
            'document' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx', 'max:10240'],
        ]);

        if ($request->hasFile('document')) {
            $old = $item->document;
            $data['document'] = $request->file('document')->store('assets/elearning', 'public');
            if ($old) {
                Storage::disk('public')->delete($old);
            }
        } else {
            unset($data['document']);
        }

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
        $item = $this->ownedOrFail($id);

        if ($item->document) {
            Storage::disk('public')->delete($item->document);
        }
        $item->forceDelete();

        return redirect()->route('elearning.index');
    }

    /** Materi milik guru yang sedang login; 404 bila milik orang lain. */
    private function ownedOrFail($id): Elearning
    {
        return Elearning::where('users_id', Auth::id())->findOrFail($id);
    }
}
