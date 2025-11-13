<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exposition extends Model
{
    protected $fillable = [
        'title',
        'category',
        'description',
        'image',
        'year',
    ];
}
