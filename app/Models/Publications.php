<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Publications extends Model
{
    protected $fillable = [
        'title',
        'journal_name',
        'publication_year',
        'doi',
        'paper_url',
        'abstract',
    ];

    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(Member::class, 'publication_authors')
                    ->withPivot('author_order')
                    ->withTimestamps()
                    ->orderBy('publication_authors.author_order', 'asc');
    }
}