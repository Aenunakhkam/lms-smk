<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassRoom;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('classRoom.department')->orderBy('name')->get();
        $classes = ClassRoom::orderBy('name')->get();
        return view('students.index', compact('students', 'classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'nisn' => 'nullable|string|unique:students,nisn',
            'nis' => 'nullable|string|unique:students,nis',
            'gender' => 'required|in:L,P',
            'class_room_id' => 'required|exists:class_rooms,id',
            'place_of_birth' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
        ]);

        Student::create($request->all());

        return redirect()->back()->with('success', 'Data Siswa berhasil ditambahkan.');
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string',
            'nisn' => 'nullable|string|unique:students,nisn,' . $student->id,
            'nis' => 'nullable|string|unique:students,nis,' . $student->id,
            'gender' => 'required|in:L,P',
            'class_room_id' => 'required|exists:class_rooms,id',
            'place_of_birth' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
        ]);

        $student->update($request->all());

        return redirect()->back()->with('success', 'Data Siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->back()->with('success', 'Data Siswa berhasil dihapus.');
    }
}
