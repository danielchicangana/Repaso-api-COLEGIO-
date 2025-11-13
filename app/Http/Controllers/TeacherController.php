<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::included()->filter()->sort()->getOrPaginate();
        return response()->json($teachers);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|max:255',
            'email' => 'required|max:255',
        ]);

        $teacher = Teacher::create($request->all());
        return response()->json($teacher);
    }

    public function show($id)
    {
        $teacher = Teacher::findOrFail($id);
        return response()->json($teacher);
    }

    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'name'  => 'required|max:255',
            'email' => 'required|max:255',
        ]);

        $teacher->update($request->all());
        return $teacher;
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        return $teacher;
    }
}
