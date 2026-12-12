<?php

namespace App\Http\Controllers\Api\Account;

use App\Http\Requests\Api\Account\UpdateProfileRequest;
use App\Http\Resources\Account\PersonalInfoResource;
use App\Http\Resources\Account\ProfileResource;
use App\Support\UploadRules;
use Illuminate\Http\Request;

/** Akun milik pengguna yang sedang login (siswa, TAS, guru). */
class ProfileController
{
    /** Profil akun beserta kelas dan wali kelas (untuk siswa). */
    public function show(Request $request): ProfileResource
    {
        return new ProfileResource($request->user()->load('classroom.competency', 'classroom.user'));
    }

    /**
     * Ganti email. Wajib menyertakan password saat ini. Email baru harus diverifikasi ulang.
     * Field lain di body (nama, NISN, status, kelas, peran) diabaikan.
     */
    public function update(UpdateProfileRequest $request): ProfileResource
    {
        $user = $request->user();
        $email = $request->validated('email');

        if ($email !== $user->email) {
            $user->forceFill(['email' => $email, 'email_verified_at' => null])->save();
            $user->sendEmailVerificationNotification();
        }

        return $this->show($request);
    }

    /** Ganti foto profil (JPG/PNG/WebP, maks. 2 MB). Foto lama dihapus. */
    public function avatar(Request $request): ProfileResource
    {
        $request->validate(['photo' => ['required', ...UploadRules::image()]], [], ['photo' => 'foto']);

        $user = $request->user();
        $user->forceFill(['avatar' => $request->file('photo')->store('assets/user', 'public')])->save();

        return $this->show($request);
    }

    /** Informasi pribadi siswa (hanya baca). Khusus siswa dengan email terverifikasi. */
    public function personalInfo(Request $request): PersonalInfoResource
    {
        $user = $request->user();
        abort_unless($user->hasRole('siswa'), 403, 'Halaman ini khusus siswa.');

        return new PersonalInfoResource($user->load(
            'originProvince', 'originRegency', 'originDistrict', 'parentProvince', 'parentRegency', 'parentDistrict',
            'nowProvince', 'nowRegency', 'nowDistrict',
        ));
    }
}
