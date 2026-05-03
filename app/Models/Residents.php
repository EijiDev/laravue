<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Residents extends Model
{
    protected $fillable = [
        'last_name',
        'first_name',
        'middle_name',
        'date_of_birth',
        'age',
        'gender'
    ];

    protected $casts = [
        'date_of_birth' => 'date'
    ];
}
