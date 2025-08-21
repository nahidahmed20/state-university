<?php

namespace App\Imports;

use App\Models\Enrollment;
use Maatwebsite\Excel\Concerns\ToModel;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class EnrollmentImport implements ToModel, WithHeadingRow
{
    
    public function model(array $row)
    {
        return new Enrollment([
            'student_name'     => $row['student_name'],
            'student_id'       => $row['student_id'],
            'batch'            => $row['batch'],
             'course_semester' => $row['course_semester'],
            'course_year'      => $row['course_year'],
            'course_name'      => $row['course_name'],
            'course_credit'    => $row['course_credit'],
            'date'             => Date::excelToDateTimeObject($row['date'])->format('Y-m-d'),
        ]);
    }

}
