<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TataTertibRequest as AdminTataTertibRequest;
use App\Models\Rule;

class DashboardTataTertibController extends Controller
{
    public function detail(Request $request, $id)
    {   
        $rules = Rule::find($id);
        
        return view('pages.admin.dashboard-tata-tertib-detail',[
            'rules' => $rules
        ]);
    }

    public function update(AdminTataTertibRequest $request, $id)
    {

        $data = $request->validated();

        $item = Rule::find($id);

        if($request->hasFile('document')){
            $data['document'] = $request->file('document')->store('assets/informasi', 'public');    
        }

        $item->update($data);

        return redirect('/admin/tata-tertib/1');
    }
}
