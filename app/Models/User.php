<?php

namespace App\Models;

use App\Models\Regency;
use App\Models\District;
use App\Models\Province;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name', 'email', 'password', 'status', 'avatar', 'nip', 'phone_number', 'address', 'competencies_id',
        'status_pegawai', 'nisn', 'origin_provinces_id', 'origin_regencies_id', 'origin_districts_id',
        'original_address', 'original_postal_code', 'parent_address', 'parent_provinces_id', 'parent_regencies_id',
        'parent_districts_id', 'parent_postal_code', 'nik', 'religion', 'birth_place', 'birth_date', 'kip_owner',
        'father_name', 'father_nik', 'father_birth_date', 'father_education', 'father_job', 'father_income',
        'father_phone_number', 'father_email', 'mother_name', 'mother_nik', 'mother_birth_date', 'postal_code',
        'mother_education', 'mother_job', 'mother_income', 'mother_phone_number', 'mother_email', 'original_postal_code',
        'now_provinces_id', 'now_regencies_id', 'now_districts_id', 'class_rooms_id', 'genders'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function competency()
    {
        return $this->belongsTo(Competency::class, 'competencies_id', 'id');
    }

    public function classroom()
    {
        return $this->belongsTo(ClassRoom::class, 'class_rooms_id', 'id');
    }

    public function province()
    {
        return $this->belongsTo(Province::class, 'provinces_id', 'id');
    }

    public function regency()
    {
        return $this->belongsTo(Regency::class, 'regencies_id', 'id');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'districts_id', 'id');
    }

    public function parentprovince()
    {
        return $this->belongsTo(Province::class, 'parent_provinces_id', 'id');
    }

    public function parentregency()
    {
        return $this->belongsTo(Regency::class, 'parent_regencies_id', 'id');
    }

    public function parentdistrict()
    {
        return $this->belongsTo(District::class, 'parent_districts_id', 'id');
    }

    public function nowprovince()
    {
        return $this->belongsTo(Province::class, 'now_provinces_id', 'id');
    }

    public function nowregency()
    {
        return $this->belongsTo(Regency::class, 'now_regencies_id', 'id');
    }

    public function nowdistrict()
    {
        return $this->belongsTo(District::class, 'now_districts_id', 'id');
    }
}
