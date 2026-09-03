<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Position extends Model
{
    protected $fillable = [
        'name', // Kepala Lab, Peniliti, Mahasiswa Tingkat Akhir, dan Mahasiswa Aktif
        'type', // dosen atau mahasiswa
        'description',
    ];

    public function members(): HasMany
    {
        return $this->hasMany(Member::class);
    }
}