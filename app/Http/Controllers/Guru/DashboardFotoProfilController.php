<?php

namespace App\Http\Controllers\Guru;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\Profile\UpdateOwnPhotoRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardFotoProfilController extends Controller
{
    public function fotoprofil()
    {
        $user = Auth::user();

        return view('pages.guru.foto-profil',[
            'user' => $user
        ]);
    }

    public function update(UpdateOwnPhotoRequest $request, $redirect)
    {
        Auth::user()->update([
            'avatar' => $request->file('photo')->store('assets/user', 'public'),
        ]);

        return redirect()->route($redirect);
    }
}
