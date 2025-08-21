<?php

namespace App\Imports;

use App\Models\Course;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class CourseImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {

        return new Course([
            'instructor_id'   => $row['instructor_id'],
            'course_semester' => $row['course_semester'] ,
            'course_year'     => $row['course_year'] ,
            'course_name'     => $row['course_name'] ,
            'course_id'       => $row['course_id'] ,
            'slug'            => Str::slug($row['slug']) ,
            'credit'          => $row['credit'] ,
            'coursetype'      => $row['coursetype'] ,
            'comments'        => $row['comments'] ,
            'status'          => $row['status'] ,
        ]);
    }
}
       

