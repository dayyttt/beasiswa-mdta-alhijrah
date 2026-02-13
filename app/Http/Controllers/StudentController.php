<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::latest()->paginate(10);
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => 'required|unique:students',
            'name' => 'required',
            'gender' => 'required',
            'class' => 'required',
            'address' => 'nullable',
            'phone' => 'nullable',
            'parent_name' => 'nullable',
            'parent_phone' => 'nullable',
        ]);

        Student::create($validated);
        return redirect()->route('students.index')
            ->with('success', 'Data siswa berhasil ditambahkan');
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'nis' => 'required|unique:students,nis,' . $student->id,
            'name' => 'required',
            'gender' => 'required',
            'class' => 'required',
            'address' => 'nullable',
            'phone' => 'nullable',
            'parent_name' => 'nullable',
            'parent_phone' => 'nullable',
        ]);

        $student->update($validated);
        return redirect()->route('students.index')
            ->with('success', 'Data siswa berhasil diupdate');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')
            ->with('success', 'Data siswa berhasil dihapus');
    }
}
