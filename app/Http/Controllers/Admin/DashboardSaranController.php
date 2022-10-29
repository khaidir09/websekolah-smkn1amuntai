<?php

namespace App\Http\Controllers\Admin;

use App\Models\Suggestion;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class DashboardSaranController extends Controller
{

    public function index()
    {
        if(request()->ajax())
        {
            $query = Suggestion::query();

            return DataTables::of($query)
            ->addColumn('action', function($item){
                return '
                    <div class="btn-group">
                        <div class="col-6">
                            <form action="' . route('dashboard-saran-destroy', $item->id) .'" method="POST">
                                ' . method_field('delete') . csrf_field() .'
                                    <button type="submit" class="btn btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
        }

        return view('pages.admin.dashboard-saran');
    }

    public function destroy($id)
    {
        $item = Suggestion::findOrFail($id);

        $item->delete();

        return redirect()->route('dashboard-saran-index');
    }
}
