<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $nama_mata_kuliah
 * @property string $nama_kelas
 * @property string $dosen
 */
class SubjectClass extends Model
{
    protected $table = 'subject';

    protected $fillable = [
        'nama_mata_kuliah',
        'nama_kelas',
        'dosen',
    ];
    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'subject_id');
    }

    public function meetings(): HasMany
    {
        return $this->hasMany(Meeting::class, 'subject_id');
    }
}