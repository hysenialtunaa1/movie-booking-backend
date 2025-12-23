<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = [
        'title',
        'description',
        'duration_minutes',
        'release_date',
        'rating',
        'price',
        'poster_url',
        'poster_path',
    ];

    protected $casts = [
        'release_date' => 'date',
        'rating' => 'decimal:1',
        'price' => 'decimal:2',
    ];

    public function showtimes()
{
    return $this->hasMany(\App\Models\Showtime::class);
}

}
