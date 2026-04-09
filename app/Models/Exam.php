<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    protected $fillable = [
        'title', 'question_bank_id', 'user_id', 'status', 
        'start_time', 'end_time', 'duration', 'attempts', 
        'randomize_questions', 'strict_mode', 'max_violations', 'token'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'randomize_questions' => 'boolean',
        'strict_mode' => 'boolean',
        'attempts' => 'integer',
        'max_violations' => 'integer',
    ];

    public function questionBank()
    {
        return $this->belongsTo(QuestionBank::class);
    }

    public function classRooms()
    {
        return $this->belongsToMany(ClassRoom::class, 'exam_class_room');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sessions()
    {
        return $this->hasMany(ExamSession::class);
    }
}
