<?php

namespace App\Imports;

use App\Models\Result;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ResultImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Result([
            'student_id'    => $row['student_id'],
            'semester_name' => $row['semester_name'],
            'year'          => $row['year'],
            'course_id'     => $row['course_id'],
            'course_credit' => $row['course_credit'],
            'point'         => $row['point'],
            'grade'         => $row['grade'],
        ]);
    }

}
