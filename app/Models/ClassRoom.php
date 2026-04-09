<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassRoom extends Model
{
    protected $fillable = ['name', 'grade', 'department_id'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
