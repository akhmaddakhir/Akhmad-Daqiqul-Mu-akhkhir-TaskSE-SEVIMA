<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $subject_id
 * @property int $pertemuan_ke
 * @property string $topik
 * @property string $tanggal
 */
class Meeting extends Model
{
    protected $fillable = [
        'subject_id',
        'pertemuan_ke',
        'topik',
        'tanggal',
    ];

    public function subject(): BelongsTo
    {
        return $this->belongsTo(SubjectClass::class, 'subject_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
}