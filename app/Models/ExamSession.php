<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamSession extends Model
{
    protected $fillable = ['exam_id', 'student_id', 'start_time', 'end_time', 'status', 'score', 'violation_count', 'finish_type'];
    
    protected $casts = [
        'start_time' => 'datetime', 
        'end_time' => 'datetime'
    ];

    public function exam() 
    { 
        return $this->belongsTo(Exam::class); 
    }
    
    public function student() 
    { 
        return $this->belongsTo(Student::class); 
    }
    
    public function answers() 
    { 
        return $this->hasMany(ExamAnswer::class); 
    }
}
