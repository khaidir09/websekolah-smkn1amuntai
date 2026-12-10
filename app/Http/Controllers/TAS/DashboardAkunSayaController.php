<?php

namespace App\Http\Controllers\TAS;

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

        return view('pages.tas.akun-saya',[
            'user' => $user
        ]);
    }

    public function update(UpdateOwnAccountRequest $request)
    {
        Auth::user()->update($request->profileData());

        return redirect('/TAS/akun-saya');
    }
}
