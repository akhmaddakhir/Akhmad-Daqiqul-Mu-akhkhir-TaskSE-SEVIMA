<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
        return $this->belongsTo('App\\Models\\Subject', 'subject_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
}