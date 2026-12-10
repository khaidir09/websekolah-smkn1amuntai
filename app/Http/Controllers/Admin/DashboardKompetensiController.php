<?php

namespace App\Http\Controllers\Admin;

use App\Models\Competency;
use App\Models\CompetencyGallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use App\Http\Requests\CompetencyRequest;

class DashboardKompetensiController extends Controller
{
    public function index()
    {
        $competencies = Competency::with('galleries')->get();

        return view('pages.admin.dashboard-kompetensi',[
            'competencies' => $competencies
        ]);
    }

    public function create()
    {
        return view('pages.admin.dashboard-kompetensi-create');
    }

    public function details(Request $request, $id)
    {   
        $competencies = Competency::with('galleries')->findOrFail($id);
        // $this->competencies_id = $id;
        return view('pages.admin.dashboard-kompetensi-detail',[
            'competencies' => $competencies
        ]);
    }

    public function uploadGambar(Request $request)
    {
        $data = $request->validate([
            'photos' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'competencies_id' => ['required', 'exists:competencies,id'],
        ]);

        $data['photos'] = $request->file('photos')->store('assets/competency', 'public');

        CompetencyGallery::create($data);

        return redirect()->route('dashboard-kompetensi-details', $data['competencies_id']);
    }

    public function deleteGambar(Request $request, $id)
    {
        $item = CompetencyGallery::findOrFail($id);

        Storage::disk('public')->delete($item->photos);
        $item->delete();

        return redirect()->route('dashboard-kompetensi-details', $item->competencies_id);
    }    

    public function store(CompetencyRequest $request)
    {

        $data = $request->validated();
        
        $competency = Competency::create($data);

        $gallery = [
            'competencies_id' => $competency->id,
            'photos' => $request->file('photo')->store('assets/competency', 'public')
        ];

        CompetencyGallery::create($gallery);

        return redirect('/admin/kompetensi')->with('message','Kompetensi sukses ditambahkan');
    }

    public function update(CompetencyRequest $request, $id)
    {

        $data = $request->all();

        $item = Competency::findOrFail($id);

        $item->update($data);

        return redirect()->route('dashboard-kompetensi');
    }

    public function destroy($id)
    {
        $item = Competency::findOrFail($id);

        $item->delete();

        return redirect()->route('dashboard-kompetensi');
    }
}
