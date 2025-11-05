<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizScore extends Model
{
    protected $fillable = [
        'exposition_id',
        'user_name',
        'score',
        'total_questions',
    ];

    public function exposition()
    {
        return $this->belongsTo(Exposition::class);
    }
}
