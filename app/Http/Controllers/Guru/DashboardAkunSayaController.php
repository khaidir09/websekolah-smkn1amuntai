<?php

namespace App\Http\Controllers\Guru;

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

        return view('pages.guru.akun-saya',[
            'user' => $user
        ]);
    }

    public function update(UpdateOwnAccountRequest $request)
    {
        Auth::user()->update($request->profileData());

        return redirect('/guru/akun-saya');
    }
}
