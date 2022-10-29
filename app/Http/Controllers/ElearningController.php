<?php

namespace App\Http\Controllers;

use App\Models\Elearning;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ElearningController extends Controller
{
    public function index($id)
    {
        {
        if(request()->ajax())
        {
            $query = Elearning::with('user', 'competency')->where('courses_id', $id);

            return DataTables::of($query)
                ->addColumn('action', function($elearnings){
                    return '
                        <div class="btn-group">
                            <a class="btn btn-secondary" href="' . asset('storage/' . $elearnings->document) . '">
                                Download
                            </a>
                        </div>
                    ';
                })
                ->editColumn('created_at', function($item) {
                    return $item->created_at = date('d-m-Y');
                })
                ->rawColumns(['created_at', 'action'])            
                ->make(true);
            }

            return view('pages.elearning');
        }
    }
}