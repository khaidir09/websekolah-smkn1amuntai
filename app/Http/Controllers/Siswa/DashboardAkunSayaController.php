<?php

namespace App\Http\Controllers\Siswa;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\Profile\UpdateOwnAccountRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardAkunSayaController extends Controller
{
    public function akunsaya()
    {
        $user = Auth::user();

        return view('pages.siswa.akun-saya',[
            'user' => $user
        ]);
    }

    public function update(UpdateOwnAccountRequest $request)
    {
        Auth::user()->update($request->profileData());

        return redirect('/siswa/akun-saya');
    }
}
