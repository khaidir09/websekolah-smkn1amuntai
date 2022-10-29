<?php

namespace App\Http\Controllers\Admin;

use App\Models\About;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\SambutanRequest;
use App\Models\Speech;

class DashboardSambutanController extends Controller
{
    public function detail(Request $request, $id)
    {   
        $speeches = Speech::find($id);
        
        return view('pages.admin.dashboard-sambutan-detail',[
            'speeches' => $speeches
        ]);
    }

    public function update(SambutanRequest $request, $id)
    {

        $data = $request->validated();
        $data['photo'] = $request->file('photo')->store('assets/about', 'public');

        $item = Speech::find($id);

        $item->update($data);

        return redirect('/admin/sambutan-kepsek/1');
    }
}
