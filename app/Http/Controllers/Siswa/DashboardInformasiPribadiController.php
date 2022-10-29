<?php

namespace App\Http\Controllers\Siswa;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardInformasiPribadiController extends Controller
{
    public function informasipribadi()
    {
        $user = Auth::user();

        return view('pages.siswa.informasi-pribadi', [
            'user' => $user
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->all();

        $item = Auth::user();

        $item->update($data);

        return redirect('/siswa/informasi-pribadi');
    }
}
