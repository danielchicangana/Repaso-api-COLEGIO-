<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::included()->filter()->sort()->getOrPaginate();
        return response()->json($courses);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|max:255',
            'description' => 'required',
            'teacher_id'  => 'required|exists:teachers,id',
        ]);

        $course = Course::create($request->all());
        return response()->json($course);
    }

    public function show($id)
    {
        $course = Course::findOrFail($id);
        return response()->json($course);
    }

    public function update(Request $request, Course $course)
    {
        $request->validate([
            'title'       => 'required|max:255',
            'description' => 'required',
            'teacher_id'  => 'required|exists:teachers,id',
        ]);

        $course->update($request->all());
        return $course;
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return $course;
    }
}
