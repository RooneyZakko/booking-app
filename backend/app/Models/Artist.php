<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'bio',
        'image',
        'website',
        'instagram',
    ];

    public function events()
    {
        return $this->hasMany(Event::class);
    }
}