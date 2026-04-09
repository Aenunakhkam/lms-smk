<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\Department;
use Illuminate\Http\Request;

class ClassRoomController extends Controller
{
    public function index()
    {
        $classes = ClassRoom::with('department')->orderBy('grade')->orderBy('name')->get();
        $departments = Department::orderBy('name')->get();
        return view('class-rooms.index', compact('classes', 'departments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'grade' => 'required|in:10,11,12',
            'department_id' => 'required|exists:departments,id',
        ]);

        ClassRoom::create($request->all());

        return redirect()->back()->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function update(Request $request, ClassRoom $classRoom)
    {
        $request->validate([
            'name' => 'required|string',
            'grade' => 'required|in:10,11,12',
            'department_id' => 'required|exists:departments,id',
        ]);

        $classRoom->update($request->all());

        return redirect()->back()->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(ClassRoom $classRoom)
    {
        $classRoom->delete();
        return redirect()->back()->with('success', 'Kelas berhasil dihapus.');
    }
}
