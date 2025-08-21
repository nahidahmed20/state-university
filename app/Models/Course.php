<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $guarded = ['id'];

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'instructor_id','id');
    }
    
    public function results()
    {
        return $this->hasMany(Result::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
}
