<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = [
        'question_bank_id', 'text', 'image', 
        'option_a', 'option_b', 'option_c', 'option_d', 'option_e', 'correct_answer'
    ];

    public function questionBank()
    {
        return $this->belongsTo(QuestionBank::class);
    }
}
