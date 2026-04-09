<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['nisn', 'nis', 'name', 'gender', 'place_of_birth', 'date_of_birth', 'class_room_id', 'user_id'];

    public function classRoom()
    {
        return $this->belongsTo(ClassRoom::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function examSessions()
    {
        return $this->hasMany(ExamSession::class);
    }
}
