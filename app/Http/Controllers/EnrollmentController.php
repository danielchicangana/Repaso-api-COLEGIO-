<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::included()->filter()->sort()->getOrPaginate();
        return response()->json($enrollments);
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id'    => 'required|exists:students,id',
            'course_id'     => 'required|exists:courses,id',
            'date_enrolled' => 'required|date',
        ]);

        $enrollment = Enrollment::create($request->all());
        return response()->json($enrollment);
    }

    public function show($id)
    {
        $enrollment = Enrollment::findOrFail($id);
        return response()->json($enrollment);
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $request->validate([
            'student_id'    => 'required|exists:students,id',
            'course_id'     => 'required|exists:courses,id',
            'date_enrolled' => 'required|date',
        ]);

        $enrollment->update($request->all());
        return $enrollment;
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();
        return $enrollment;
    }
}
