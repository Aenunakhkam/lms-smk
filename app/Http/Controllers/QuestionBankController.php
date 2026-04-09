<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QuestionBank;
use App\Models\Subject;

class QuestionBankController extends Controller
{
    public function index()
    {
        $banks    = QuestionBank::with(['subject', 'user'])->withCount('questions')->latest()->get();
        $subjects = Subject::orderBy('name')->get();
        return view('cbt.question_banks.index', compact('banks', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'subject_id'  => 'required|exists:subjects,id',
            'class_level' => 'nullable|string',
        ]);

        QuestionBank::create([
            'title'       => $request->title,
            'subject_id'  => $request->subject_id,
            'class_level' => $request->class_level,
            'user_id'     => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Bank Soal berhasil dibuat.');
    }

    public function update(Request $request, string $id)
    {
        $bank = QuestionBank::findOrFail($id);
        $request->validate([
            'title'       => 'required|string|max:255',
            'subject_id'  => 'required|exists:subjects,id',
            'class_level' => 'nullable|string',
        ]);

        $bank->update($request->only('title', 'subject_id', 'class_level'));

        return redirect()->back()->with('success', 'Bank Soal berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $bank = QuestionBank::findOrFail($id);
        $bank->delete();
        return redirect()->back()->with('success', 'Bank Soal dan seluruh soal di dalamnya berhasil dihapus.');
    }

    public function create()  { return redirect()->route('question-banks.index'); }
    public function show(string $id) { return redirect()->route('questions.index', $id); }
    public function edit(string $id) { return redirect()->route('question-banks.index'); }
}
