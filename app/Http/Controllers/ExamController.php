<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\QuestionBank;
use App\Models\ClassRoom;
use App\Models\ExamSession;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ExamController extends Controller
{
    public function index()
    {
        $exams = Exam::with(['questionBank.subject', 'user', 'classRooms'])
            ->withCount('sessions')
            ->latest()
            ->get();
        return view('cbt.exams.index', compact('exams'));
    }

    public function preview($id)
    {
        $exam = Exam::with('questionBank.questions')->findOrFail($id);
        return view('cbt.exams.preview', compact('exam'));
    }

    public function create()
    {
        $banks      = QuestionBank::with('subject')->withCount('questions')->get();
        $classRooms = ClassRoom::orderBy('name')->get();
        return view('cbt.exams.create', compact('banks', 'classRooms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'question_bank_id' => 'required|exists:question_banks,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'duration' => 'required|integer|min:5',
            'attempts' => 'required|integer|min:0',
            'class_rooms' => 'nullable|array',
            'class_rooms.*' => 'exists:class_rooms,id',
            'randomize_questions' => 'nullable|boolean',
            'strict_mode' => 'nullable|boolean',
            'max_violations' => 'nullable|integer|min:1|max:10'
        ]);

        $exam = DB::transaction(function () use ($validated, $request) {
            $exam = Exam::create([
                'title' => $validated['title'],
                'question_bank_id' => $validated['question_bank_id'],
                'user_id' => auth()->id(),
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'duration' => $validated['duration'],
                'attempts' => $validated['attempts'] ?? 1,
                'randomize_questions' => $request->has('randomize_questions'),
                'strict_mode' => $request->has('strict_mode'),
                'max_violations' => $validated['max_violations'] ?? 1,
                'status' => 'draft',
                'token' => Str::upper(Str::random(6)),
            ]);

            if ($request->filled('class_rooms')) {
                $exam->classRooms()->sync($request->class_rooms);
            }

            return $exam;
        });

        return redirect()->route('exams.show', $exam)->with('success', 'Ujian berhasil dibuat.');
    }

    public function show(string $id)
    {
        $exam = Exam::with(['questionBank' => function($q) {
                $q->withCount('questions');
            }, 'user', 'classRooms'])
            ->withCount('sessions')
            ->findOrFail($id);

        $sessions = ExamSession::with(['student.classRoom'])
            ->where('exam_id', $id)
            ->latest()
            ->get();

        return view('cbt.exams.show', compact('exam', 'sessions'));
    }

    public function edit(Exam $exam)
    {
        $banks = QuestionBank::with('subject')->withCount('questions')->get();
        $classRooms = ClassRoom::all();
        return view('cbt.exams.edit', compact('exam', 'banks', 'classRooms'));
    }

    public function update(Request $request, Exam $exam)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'question_bank_id' => 'required|exists:question_banks,id',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'duration' => 'required|integer|min:5',
            'attempts' => 'required|integer|min:0',
            'class_rooms' => 'nullable|array',
            'class_rooms.*' => 'exists:class_rooms,id',
            'randomize_questions' => 'nullable|boolean',
            'strict_mode' => 'nullable|boolean',
            'max_violations' => 'nullable|integer|min:1|max:10'
        ]);

        DB::transaction(function () use ($validated, $request, $exam) {
            $exam->update([
                'title' => $validated['title'],
                'question_bank_id' => $validated['question_bank_id'],
                'start_time' => $validated['start_time'],
                'end_time' => $validated['end_time'],
                'duration' => $validated['duration'],
                'attempts' => $validated['attempts'] ?? 1,
                'randomize_questions' => $request->has('randomize_questions'),
                'strict_mode' => $request->has('strict_mode'),
                'max_violations' => $validated['max_violations'] ?? 1,
            ]);

            if ($request->filled('class_rooms')) {
                $exam->classRooms()->sync($request->class_rooms);
            } else {
                $exam->classRooms()->detach();
            }
        });

        return redirect()->route('exams.show', $exam)->with('success', 'Ujian berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $exam = Exam::findOrFail($id);
        $exam->delete();
        return redirect()->route('exams.index')->with('success', 'Ujian berhasil dihapus.');
    }

    /**
     * Publish / Unpublish ujian
     */
    public function updateStatus(Request $request, string $id)
    {
        $exam = Exam::findOrFail($id);
        $request->validate(['status' => 'required|in:draft,published,completed']);
        $exam->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Status ujian berhasil diubah.');
    }

    /**
     * Regenerate token ujian
     */
    public function regenerateToken(string $id)
    {
        $exam = Exam::findOrFail($id);
        $exam->update(['token' => strtoupper(Str::random(6))]);
        return redirect()->back()->with('success', 'Token ujian berhasil diperbarui.');
    }

    /**
     * Detail hasil jawaban per sesi siswa
     */
    public function sessionDetail(string $sessionId)
    {
        $session = ExamSession::with([
            'student',
            'exam',
            'answers.question',
        ])->findOrFail($sessionId);

        return view('cbt.exams.session_detail', compact('session'));
    }

    public function destroySession($id)
    {
        $session = \App\Models\ExamSession::findOrFail($id);
        $session->delete();
        return redirect()->back()->with('success', 'Sesi ujian peserta berhasil dihapus (Reset). Peserta dapat memulai ulang ujian.');
    }

    public function forceFinishSession($id)
    {
        $session = \App\Models\ExamSession::findOrFail($id);
        
        if ($session->status === 'finished') {
            return redirect()->back()->with('error', 'Sesi ujian sudah berstatus selesai.');
        }

        // Kalkulasi skor seadanya sebelum diblokir/diselesaikan
        $exam = $session->exam;
        $totalQuestions = $exam->questionBank->questions()->count();
        $correctAnswers = 0;

        $answers = $session->answers()->with('question')->get();
        foreach ($answers as $ans) {
            if ($ans->answer === $ans->question->correct_answer) {
                $correctAnswers++;
            }
        }

        $score = $totalQuestions > 0 ? ($correctAnswers / $totalQuestions) * 100 : 0;

        $session->update([
            'status' => 'finished',
            'score' => $score,
            'end_time' => now(),
            'finish_type' => 'admin'
        ]);

        return redirect()->back()->with('success', 'Ujian peserta berhasil dihentikan/diblokir secara paksa.');
    }

    public function exportExcel(Exam $exam)
    {
        $sessions = ExamSession::with(['student.classRoom'])
            ->where('exam_id', $exam->id)
            ->get();

        $filename = 'Hasil_Ujian_' . Str::slug($exam->title) . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($sessions) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Nama Siswa', 'NISN', 'Kelas', 'Status', 'Skor', 'Waktu Selesai']);

            foreach ($sessions as $i => $session) {
                fputcsv($file, [
                    $i + 1,
                    $session->student->name ?? '-',
                    $session->student->nisn ?? '-',
                    $session->student->classRoom->name ?? '-',
                    $session->status === 'finished' ? 'Selesai' : 'Sedang Ujian',
                    $session->score !== null ? number_format($session->score, 2) : '-',
                    $session->end_time ? $session->end_time->format('d/m/Y H:i') : '-',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf(Exam $exam)
    {
        $sessions = ExamSession::with(['student.classRoom'])
            ->where('exam_id', $exam->id)
            ->get();

        return view('cbt.exams.export_pdf', compact('exam', 'sessions'));
    }
}
