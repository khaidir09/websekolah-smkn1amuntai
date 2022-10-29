<?php

namespace App\Http\Controllers\Admin;

use App\Models\TotalStudent;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TotalStudentRequest;

class DashboardTotalStudentController extends Controller
{
    public function detail(Request $request, $id)
    {   
        $total_students = TotalStudent::find($id);
        
        return view('pages.admin.dashboard-statistik-detail',[
            'total_students' => $total_students
        ]);
    }

    public function update(TotalStudentRequest $request, $id)
    {

        $data = $request->validated();

        $item = TotalStudent::find($id);

        $item->update($data);

        return redirect('/admin/statistik-siswa/1');
    }
}
