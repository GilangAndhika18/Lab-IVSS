<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PublicationAuthor extends Pivot
{
    protected $table = 'publication_authors';

    protected $fillable = [
        'publication_id',
        'member_id',
        'author_order',
    ];

    public function publication(): BelongsTo
    {
        return $this->belongsTo(Publication::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}