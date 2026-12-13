<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    // Registration Page
    public function ViewForm()
    {
        return view('student-reg');
    }

    // Registered Students Page
    public function ViewStudents()
    {
        $students = Student::all();

        return view('students', compact('students'));
    }

    // Add Student
    public function addStudent(Request $request)
    {
        $request->merge([
            'parttime' => $request->has('parttime') ? 1 : 0
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')
            ->with('message', 'Student Registered Successfully!');
    }

    // Edit Student
    public function editStudent($id)
    {
        $student = Student::findOrFail($id);

        return view('edit-student', compact('student'));
    }

    // Update Student
    public function updateStudent(Request $request, $id)
    {
        $request->merge([
            'parttime' => $request->has('parttime') ? 1 : 0
        ]);

        $student = Student::findOrFail($id);

        $student->update($request->all());

        return redirect()->route('students.index')
            ->with('message', 'Student Updated Successfully!');
    }

    // Delete Student
    public function deleteStudent($id)
    {
        $student = Student::findOrFail($id);

        $student->delete();

        return redirect()->route('students.index')
            ->with('message', 'Student Deleted Successfully!');
    }
}