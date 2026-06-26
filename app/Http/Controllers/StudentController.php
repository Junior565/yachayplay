<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('yachayplay.students', compact('students'));
    }

    public function show(Student $student)
    {
        $student->load(['progress.game', 'achievements']);
        return view('yachayplay.map', compact('student'));
    }

    public function create()
    {
        return view('yachayplay.teacher.students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'grade' => 'required|string|max:50',
            'community' => 'required|string|max:255',
            'preferred_language' => 'required|in:es,qu',
        ]);

        Student::create($validated);

        return redirect()->route('yachayplay.teacher.dashboard')
            ->with('success', 'Estudiante creado exitosamente');
    }

    public function edit(Student $student)
    {
        return view('yachayplay.teacher.students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'grade' => 'required|string|max:50',
            'community' => 'required|string|max:255',
            'preferred_language' => 'required|in:es,qu',
        ]);

        $student->update($validated);

        return redirect()->route('yachayplay.teacher.dashboard')
            ->with('success', 'Estudiante actualizado exitosamente');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('yachayplay.teacher.dashboard')
            ->with('success', 'Estudiante eliminado exitosamente');
    }
}
