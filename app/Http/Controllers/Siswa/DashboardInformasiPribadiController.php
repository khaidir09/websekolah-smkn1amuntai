<?php

namespace App\Http\Controllers\Siswa;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\Profile\UpdateStudentPersonalInfoRequest;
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

    public function update(UpdateStudentPersonalInfoRequest $request)
    {
        Auth::user()->update($request->validated());

        return redirect('/siswa/informasi-pribadi');
    }
}
