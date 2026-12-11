<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\StudentMapper;

class StudentIntegrationController extends Controller
{
    protected StudentMapper $studentMapper;

    public function __construct(StudentMapper $studentMapper)
    {
        $this->studentMapper = $studentMapper;
    }

    public function store(Request $request)
    {
        // Validate incoming student information
        $validated = $request->validate([
            'student_id' => ['required', 'string', 'max:50'],
            'full_name' => ['required', 'string', 'max:255'],
            'email_address' => ['required', 'email', 'max:255'],
            'year_level' => ['required', 'integer', 'between:1,4'],
        ]);

        // Convert external fields into application fields
        $mappedStudent = $this->studentMapper->map($validated);

        // Return the mapped student as JSON
        return response()->json([
            'message' => 'Student data successfully received and mapped.',
            'data' => $mappedStudent,
        ], 200);
    }
}
