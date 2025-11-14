<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiChat extends Model
{
    use HasFactory;

    protected $fillable = [
        'exposition_id',
        'question',
        'answer',
    ];

    public function exposition()
    {
        return $this->belongsTo(Exposition::class);
    }
}

