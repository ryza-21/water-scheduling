<?php

namespace App\Services;

class StudentMapper
{
    public function map(array $student): array
    {
        return [
            'student_code' => $student['student_id'],
            'name' => $student['full_name'],
            'email' => $student['email_address'],
            'year' => (int) $student['year_level'],
        ];
    }
}
