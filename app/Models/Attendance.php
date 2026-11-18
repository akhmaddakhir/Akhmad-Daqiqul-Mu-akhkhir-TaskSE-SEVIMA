<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $meeting_id
 * @property int $student_id
 * @property string $status
 * @property string|null $keterangan
 */
class Attendance extends Model
{
    protected $fillable = [
        'meeting_id',
        'student_id',
        'status',
        'keterangan',
    ];

    public function meeting(): BelongsTo
    {
        return $this->belongsTo(Meeting::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}