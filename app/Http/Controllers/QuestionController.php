<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\QuestionBank;

class QuestionController extends Controller
{
    public function index(string $bank)
    {
        $bank      = QuestionBank::with(['subject', 'user'])->withCount('questions')->findOrFail($bank);
        $questions = Question::where('question_bank_id', $bank->id)->latest()->get();
        return view('cbt.questions.index', compact('bank', 'questions'));
    }

    public function store(Request $request, string $bank)
    {
        \Illuminate\Support\Facades\Log::info('--- MASUK KE STORE ---');
        $bankModel = QuestionBank::findOrFail($bank);

        // Advanced Debug for uploads
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            if (!$file->isValid()) {
                return redirect()->back()
                    ->withErrors(['image' => 'Server Error: ' . $file->getErrorMessage() . ' (Error Code: ' . $file->getError() . ')'])
                    ->withInput();
            }
        }

        $request->validate([
            'text'           => 'required|string',
            'option_a'       => 'required|string',
            'option_b'       => 'required|string',
            'option_c'       => 'required|string',
            'option_d'       => 'required|string',
            'option_e'       => 'nullable|string',
            'correct_answer' => 'required|in:A,B,C,D,E',
            'image'          => 'nullable', // Temporarily relax for testing
        ]);

        // Log for debugging (check storage/logs/laravel.log)
        if ($request->hasFile('image')) {
            \Illuminate\Support\Facades\Log::info('Upload Attempt', [
                'name' => $request->file('image')->getClientOriginalName(),
                'size' => $request->file('image')->getSize(),
                'mime' => $request->file('image')->getMimeType(),
            ]);
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('gambars', 'public');
        }

        Question::create([
            'question_bank_id' => $bankModel->id,
            'text'             => $request->text,
            'option_a'         => $request->option_a,
            'option_b'         => $request->option_b,
            'option_c'         => $request->option_c,
            'option_d'         => $request->option_d,
            'option_e'         => $request->option_e,
            'correct_answer'   => $request->correct_answer,
            'image'            => $imagePath,
        ]);

        return redirect()->back()->with('success', 'Soal BERHASIL ditambahkan (DEBUG 123).');
    }

    public function update(Request $request, string $question)
    {
        $q = Question::findOrFail($question);

        // Advanced Debug for uploads
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            if (!$file->isValid()) {
                return redirect()->back()
                    ->withErrors(['image' => 'Server Error: ' . $file->getErrorMessage() . ' (Error Code: ' . $file->getError() . ')'])
                    ->withInput();
            }
        }

        $request->validate([
            'text'           => 'required|string',
            'option_a'       => 'required|string',
            'option_b'       => 'required|string',
            'option_c'       => 'required|string',
            'option_d'       => 'required|string',
            'option_e'       => 'nullable|string',
            'correct_answer' => 'required|in:A,B,C,D,E',
            'image'          => 'nullable|image|max:10240',
        ], [
            'image.uploaded' => 'Gagal mengupload gambar. Pastikan ukuran file tidak melebihi batas server.',
            'image.image'    => 'File harus berupa gambar (jpg, png, jpeg).',
        ]);

        $data = $request->except(['image', '_method', '_token']);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($q->image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($q->image);
            }
            $data['image'] = $request->file('image')->store('gambars', 'public');
        }

        $q->update($data);

        return redirect()->back()->with('success', 'Soal BERHASIL diperbarui (DEBUG 123).');
    }

    public function destroy(string $question)
    {
        $q = Question::findOrFail($question);
        $bankId = $q->question_bank_id;
        $q->delete();
        return redirect()->route('questions.index', $bankId)->with('success', 'Soal berhasil dihapus.');
    }
}
