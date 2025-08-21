<?php

namespace App\Imports;

use App\Models\Payment;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class PaymentImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Payment([
            'student_id'   => $row['student_id'],
            'course_semester'     => $row['course_semester'],
            'course_year'     => $row['course_year'],
            'total_credit' => (float) $row['total_credit'],
            'per_credit'   => (float) $row['per_credit'],
            'enrollment_fee'  => (float) $row['enrollment_fee'],    
            'waiver'       => isset($row['waiver']) ? (float) $row['waiver'] : 0,
            'total_paid'   => (float) $row['total_paid'],
            'total_amount'   => (float) $row['total_amount'],
            'total_due'   => (float) $row['total_due'],
            'payment_date' => Date::excelToDateTimeObject($row['payment_date'])->format('Y-m-d'),
        ]);
    }
}
