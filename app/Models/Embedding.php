<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Embedding extends Model
{
     protected $fillable = [
        'face_id',
        'embedding'
    ];

    protected $table = 'embedding';
    public $timestamps = true;
    protected $casts = [
        'embedding' => 'array'
    ];
}
