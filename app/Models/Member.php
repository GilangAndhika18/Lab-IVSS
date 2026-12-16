<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Member extends Model
{
    protected $fillable = [
        'position_id',
        'name',
        'identifier', // berupa NIP (dosen) atau NIM (mahasiswa)
        'email',
        'skills',
        'avatar',
        'google_scholar_url',
        'sinta_url',
        'is_active',
    ];

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function publications(): BelongsToMany
    {
        return $this->belongsToMany(Publication::class, 'publication_authors')
                    ->withPivot('author_order')
                    ->withTimestamps();
    }
}