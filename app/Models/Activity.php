<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'description',
        'event_date',
        'location',
        'banner_image',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];

    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }
}