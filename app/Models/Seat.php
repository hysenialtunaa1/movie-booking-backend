<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seat extends Model
{
    protected $fillable = [
        'auditorium_id',
        'row',
        'number',
        'label',
    ];

    public function auditorium() { return $this->belongsTo(\App\Models\Auditorium::class); }

}
