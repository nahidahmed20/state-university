<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Skip if student already exists by email
        if (Student::where('email', $row['email'])->exists()) {
            return null;
        }

        // Validate login_status
        $login_status = in_array(strtolower($row['login_status']), ['online', 'offline'])
            ? strtolower($row['login_status'])
            : 'offline';

        // Validate studentship_status
        $studentship_status = in_array(strtolower($row['studentship_status']), ['regular', 'irregular', 'dropout'])
            ? strtolower($row['studentship_status'])
            : 'regular';

        // Create student
        $student = Student::create([
            'name'               => $row['name'],
            'slug'               => Str::slug($row['slug']),
            'student_id'         => $row['student_id'],
            'email'              => $row['email'],
            'phone'              => $row['phone'],
            'syllabus'           => $row['syllabus'],
            'batch'              => $row['batch'],
            'address'            => $row['address'],
            'comment'            => $row['comment'],
            'status'             => $row['status'],
            'login_status'       => $login_status,
            'studentship_status' => $studentship_status,
        ]);

        // Create user for login
        User::create([
            'name'     => $row['name'],
            'user_id'  => $row['student_id'],
            'email'    => $row['email'],
            'password' => Hash::make($row['phone']), // Use phone number as password
            'type'     => 3,
        ]);

        return $student;
    }
}

