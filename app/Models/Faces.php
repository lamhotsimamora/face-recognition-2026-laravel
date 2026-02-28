<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faces extends Model
{
     protected $fillable = [
        'name'
    ];

    protected $table = 'faces';
    public $timestamps = true;

   
}
