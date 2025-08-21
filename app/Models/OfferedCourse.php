<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfferedCourse extends Model
{
    protected $guarded = ['id'];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }


}
