<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exposition extends Model
{
    protected $fillable = ['title','slug','category','order','summary','content','image','year'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
