<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Positions extends Model
{
    protected $fillable = [
        'name',
        'type',
        'description',
    ];

    public function members(): HasMany
    {
        return $table->hasMany(Member::class);
    }
}