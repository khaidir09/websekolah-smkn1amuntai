<?php

namespace App\Http\Controllers\Guru;

use App\Models\User;
use Illuminate\Http\Request;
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

    public function update(Request $request)
    {
        $data = $request->all();

        $item = Auth::user();
        
        if($request->password)
        {
            $data['password'] = bcrypt($request->password);
        }
        else
        {
            unset($data['password']);
        }

        $item->update($data);

        return redirect('/guru/akun-saya');
    }
}
