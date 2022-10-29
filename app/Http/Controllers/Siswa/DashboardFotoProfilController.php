<?php

namespace App\Http\Controllers\Siswa;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardFotoProfilController extends Controller
{
    public function fotoprofil()
    {
        $user = Auth::user();

        return view('pages.siswa.foto-profil',[
            'user' => $user
        ]);
    }

    public function update(Request $request, $redirect)
    {
        $data = $request->all();

        $item = Auth::user();

        if($request->hasFile('photo')){
            $data['avatar'] = $request->file('photo')->store('assets/user', 'public');    
        }

        $item->update($data);

        return redirect()->route($redirect);
    }
}
