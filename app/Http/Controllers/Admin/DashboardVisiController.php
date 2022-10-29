<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VisiRequest;
use App\Models\Vision;
use Illuminate\Http\Request;

class DashboardVisiController extends Controller
{
    public function detail(Request $request, $id)
    {   
        $visions = Vision::find($id);
        
        return view('pages.admin.dashboard-visi-detail',[
            'visions' => $visions
        ]);
    }

    public function update(VisiRequest $request, $id)
    {

        $data = $request->validated();

        $item = Vision::find($id);

        $item->update($data);

        return redirect('/admin/visi-misi/1');
    }
}
