<?php

namespace App\Http\Controllers\Admin;

use App\Models\Facility;
use App\Models\FacilityGallery;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\FacilityRequest;

class DashboardSaranaController extends Controller
{
    public function index()
    {
        $facilities = Facility::with('galleries')->get();

        return view('pages.admin.dashboard-sarana',[
            'facilities' => $facilities
        ]);
    }

    public function create()
    {
        return view('pages.admin.dashboard-sarana-create');
    }

    public function details(Request $request, $id)
    {
        $facilities = Facility::with('galleries')->findOrFail($id);
        return view('pages.admin.dashboard-sarana-detail',[
            'facilities' => $facilities
        ]);
    }

    public function uploadGallery(Request $request)
    {
        $data = $request->all();

        $data['photos'] = $request->file('photos')->store('assets/facility', 'public');

        FacilityGallery::create($data);

        return redirect()->route('dashboard-sarana-details', $request->facilities_id);
    }

    public function deleteGallery(Request $request, $id)
    {
        $item = FacilityGallery::findOrFail($id);

        $item->delete();

        return redirect()->route('dashboard-sarana-details', $item->facilities_id);
    }

    public function store(FacilityRequest $request)
    {

        $data = $request->validated();
        $data['slug'] = Str::slug($request->name);

        $facility = Facility::create($data);

        $gallery = [
            'facilities_id' => $facility->id,
            'photos' => $request->file('photo')->store('assets/facility', 'public')
        ];

        FacilityGallery::create($gallery);

        return redirect('/admin/sarana')->with('message','Fasilitas sukses ditambahkan');
    }

    public function update(FacilityRequest $request, $id)
    {
        $data = $request->all();

        $item = Facility::findOrFail($id);

        $data['slug'] = Str::slug($request->name);

        $item->update($data);

        return redirect()->route('dashboard-sarana');
    }

    public function destroy($id)
    {
        $item = Facility::findOrFail($id);

        $item->delete();

        return redirect()->route('dashboard-sarana');
    }
}
