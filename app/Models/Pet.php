<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    protected $fillable = [
        'pet_name',
        'species',
        'breed',
        'gender',
        'birthdate',
    ];
}
