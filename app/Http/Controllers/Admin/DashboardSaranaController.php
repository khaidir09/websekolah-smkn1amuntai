<?php

namespace App\Http\Controllers\Admin;

use App\Models\Facility;
use App\Models\FacilityGallery;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
        $data = $request->validate([
            'photos' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'facilities_id' => ['required', 'exists:facilities,id'],
        ]);

        $data['photos'] = $request->file('photos')->store('assets/facility', 'public');

        FacilityGallery::create($data);

        return redirect()->route('dashboard-sarana-details', $data['facilities_id']);
    }

    public function deleteGallery(Request $request, $id)
    {
        $item = FacilityGallery::findOrFail($id);

        Storage::disk('public')->delete($item->photos);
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
