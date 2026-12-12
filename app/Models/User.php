<?php

namespace App\Models;

use App\Enums\Role;
use App\Events\ContentChanged;
use App\Models\Concerns\CleansUpFiles;
use App\Notifications\Auth\QueuedResetPassword;
use App\Notifications\Auth\QueuedVerifyEmail;
use App\Support\EmployeeStats;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Spatie\Permission\Traits\HasRoles;

/**
 * Pengguna. Peran memakai spatie; `is_admin` dan `status` hanyalah data lama (lihat LegacyRoleMapper).
 * `status` dan `class_rooms_id` tidak mass-assignable.
 * Kolom wilayah (`*_provinces_id` dkk.) bertipe int, sedangkan kode wilayah bertipe char.
 *
 * @property Carbon|null $birth_date
 * @property Carbon|null $father_birth_date
 * @property Carbon|null $mother_birth_date
 */
class User extends Authenticatable implements FilamentUser, MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use CleansUpFiles, HasFactory, HasRoles, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'email', 'password', 'avatar', 'nip', 'phone_number', 'address', 'competencies_id',
        'status_pegawai', 'nisn', 'origin_provinces_id', 'origin_regencies_id', 'origin_districts_id',
        'original_address', 'original_postal_code', 'parent_address', 'parent_provinces_id', 'parent_regencies_id',
        'parent_districts_id', 'parent_postal_code', 'nik', 'religion', 'birth_place', 'birth_date', 'kip_owner',
        'father_name', 'father_nik', 'father_birth_date', 'father_education', 'father_job', 'father_income',
        'father_phone_number', 'father_email', 'mother_name', 'mother_nik', 'mother_birth_date', 'postal_code',
        'mother_education', 'mother_job', 'mother_income', 'mother_phone_number', 'mother_email',
        'now_provinces_id', 'now_regencies_id', 'now_districts_id', 'genders',
    ];

    protected $hidden = ['password', 'remember_token'];

    /** Kolom yang tampil di halaman publik (tenaga pendidik/administrasi, struktur, guru produktif, statistik). */
    public const PUBLIC_COLUMNS = ['name', 'nip', 'status_pegawai', 'avatar', 'competencies_id', 'deleted_at'];

    protected static function booted(): void
    {
        // Perubahan akun bisa mengubah halaman publik: kosongkan statistik pegawai dan cache Nuxt.
        $changed = function (self $user, string $action): void {
            EmployeeStats::forget();
            ContentChanged::dispatch($user->getTable(), (int) $user->getKey(), $action);
        };

        static::created(fn (self $user) => $changed($user, 'saved'));
        static::updated(function (self $user) use ($changed) {
            if ($user->wasChanged(self::PUBLIC_COLUMNS)) {
                $changed($user, 'saved');
            }
        });
        static::deleted(fn (self $user) => $changed($user, 'deleted'));
    }

    /** Foto profil di disk public (`assets/user/*`). */
    protected array $fileColumns = ['avatar'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'birth_date' => 'date',
            'father_birth_date' => 'date',
            'mother_birth_date' => 'date',
        ];
    }

    /** Panel `admin`: admin dan OSIS. Panel `guru`: guru (termasuk wali kelas). */
    public function canAccessPanel(Panel $panel): bool
    {
        return match ($panel->getId()) {
            'admin' => $this->hasAnyRole([Role::Admin, Role::Osis]),
            'guru' => $this->hasRole(Role::Guru),
            default => false,
        };
    }

    /** @return BelongsTo<Competency, $this> */
    public function competency(): BelongsTo
    {
        return $this->belongsTo(Competency::class, 'competencies_id');
    }

    /** @return BelongsTo<ClassRoom, $this> */
    public function classroom(): BelongsTo
    {
        return $this->belongsTo(ClassRoom::class, 'class_rooms_id');
    }

    /** @return BelongsTo<Province, $this> */
    public function originProvince(): BelongsTo
    {
        return $this->belongsTo(Province::class, 'origin_provinces_id');
    }

    /** @return BelongsTo<Regency, $this> */
    public function originRegency(): BelongsTo
    {
        return $this->belongsTo(Regency::class, 'origin_regencies_id');
    }

    /** @return BelongsTo<District, $this> */
    public function originDistrict(): BelongsTo
    {
        return $this->belongsTo(District::class, 'origin_districts_id');
    }

    /** @return BelongsTo<Province, $this> */
    public function parentProvince(): BelongsTo
    {
        return $this->belongsTo(Province::class, 'parent_provinces_id');
    }

    /** @return BelongsTo<Regency, $this> */
    public function parentRegency(): BelongsTo
    {
        return $this->belongsTo(Regency::class, 'parent_regencies_id');
    }

    /** @return BelongsTo<District, $this> */
    public function parentDistrict(): BelongsTo
    {
        return $this->belongsTo(District::class, 'parent_districts_id');
    }

    /** @return BelongsTo<Province, $this> */
    public function nowProvince(): BelongsTo
    {
        return $this->belongsTo(Province::class, 'now_provinces_id');
    }

    /** @return BelongsTo<Regency, $this> */
    public function nowRegency(): BelongsTo
    {
        return $this->belongsTo(Regency::class, 'now_regencies_id');
    }

    /** @return BelongsTo<District, $this> */
    public function nowDistrict(): BelongsTo
    {
        return $this->belongsTo(District::class, 'now_districts_id');
    }

    /** Email aktivasi/atur ulang kata sandi dikirim lewat antrean (worker `queue:work`). */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new QueuedResetPassword($token));
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new QueuedVerifyEmail);
    }
}
