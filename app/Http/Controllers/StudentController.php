<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::included()->filter()->sort()->getOrPaginate();
        return response()->json($students);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|max:255',
            'email' => 'required|max:255',
        ]);

        $student = Student::create($request->all());
        return response()->json($student);
    }

    public function show($id)
    {
        $student = Student::findOrFail($id);
        return response()->json($student);
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name'  => 'required|max:255',
            'email' => 'required|max:255',
        ]);

        $student->update($request->all());
        return $student;
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return $student;
    }
}
