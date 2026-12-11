<?php

namespace App\Models;

use App\Models\Concerns\CleansUpFiles;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Elearning extends Model
{
    use CleansUpFiles, SoftDeletes;

    protected $fillable = ['judul_materi', 'courses_id', 'class', 'competencies_id', 'users_id', 'document'];

    protected array $fileColumns = ['document'];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class, 'courses_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function competency(): BelongsTo
    {
        return $this->belongsTo(Competency::class, 'competencies_id');
    }
}
