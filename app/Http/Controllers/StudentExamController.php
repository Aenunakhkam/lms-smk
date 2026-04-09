<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\ExamSession;
use App\Models\ExamAnswer;
use App\Models\Question;
use Carbon\Carbon;

class StudentExamController extends Controller
{
    public function index()
    {
        $student = auth()->user()->student;
        if (!$student) abort(403, 'Profil Siswa tidak ditemukan.');

        $classRoomId = $student->class_room_id;

        // Ambil ujian aktif yang diassign ke kelas siswa ini
        $exams = Exam::where('status', 'published')
            ->whereHas('classRooms', function($q) use ($classRoomId) {
                $q->where('class_rooms.id', $classRoomId);
            })
            ->latest()
            ->get();

        // Ambil sesi ujian untuk status
        $sessions = ExamSession::where('student_id', $student->id)->get()->keyBy('exam_id');

        return view('cbt.student.index', compact('exams', 'sessions'));
    }

    public function show(Exam $exam)
    {
        $student = auth()->user()->student;
        
        // Cari sesi yang sedang berjalan (jika terputus)
        $activeSession = ExamSession::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->where('status', 'started')
            ->first();

        if ($activeSession) {
            return redirect()->route('student.exams.take', $activeSession->id);
        }

        // Kalau tidak ada yang aktif, cek batas percobaan
        $finishedSessionsCount = ExamSession::where('exam_id', $exam->id)
            ->where('student_id', $student->id)
            ->where('status', 'finished')
            ->count();

        if ($exam->attempts > 0 && $finishedSessionsCount >= $exam->attempts) {
            return redirect()->route('student.exams.index')->with('error', 'Anda telah mencapai batas maksimal pengerjaan (' . $exam->attempts . ' kali) untuk ujian ini.');
        }

        return view('cbt.student.token', compact('exam'));
    }

    public function start(Request $request, Exam $exam)
    {
        $request->validate([
            'token' => 'required|string'
        ]);

        if (strtoupper($request->token) !== $exam->token) {
            return back()->with('error', 'Token Ujian tidak valid!');
        }

        // Cek waktu ujian
        $now = Carbon::now();
        if ($exam->start_time && $now->lt($exam->start_time)) {
             return back()->with('error', 'Waktu ujian belum dimulai.');
        }
        if ($exam->end_time && $now->gt($exam->end_time)) {
             return back()->with('error', 'Waktu ujian sudah berakhir.');
        }

        $student = auth()->user()->student;

        // Buat Session Baru
        $session = ExamSession::create([
            'exam_id' => $exam->id,
            'student_id' => $student->id,
            'start_time' => now(),
            'status' => 'started',
        ]);

        // Siapkan soal-soal (Generate ExamAnswer untuk tiap soal)
        $questionsQuery = Question::where('question_bank_id', $exam->question_bank_id);
        
        if ($exam->randomize_questions) {
            $questionsQuery->inRandomOrder();
        } else {
            $questionsQuery->orderBy('id');
        }
        
        $questions = $questionsQuery->get();

        $answersToInsert = [];
        foreach ($questions as $q) {
            $answersToInsert[] = [
                'exam_session_id' => $session->id,
                'question_id' => $q->id,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
        
        ExamAnswer::insert($answersToInsert);

        return redirect()->route('student.exams.take', $session->id);
    }

    public function take(ExamSession $session)
    {
        // Pastikan milik pribadi
        if ($session->student_id !== auth()->user()->student->id) abort(403);
        if ($session->status === 'finished') return redirect()->route('student.exams.index');

        $exam = $session->exam;

        // Cek apakah sudah pernah lewat batas pelanggaran
        if ($exam->strict_mode && $session->violation_count >= ($exam->max_violations ?? 1)) {
             if ($session->status !== 'finished') $this->finish($session);
             return redirect()->route('student.exams.index')->with('error', 'Akses diblokir: Anda telah melebihi batas pelanggaran.');
        }
        
        // Hitung sisa waktu
        $endTime = $session->start_time->copy()->addMinutes($exam->duration);
        
        // Jika ujian punya batas akhir mutlak, bandingkan mana yg lebih dulu
        if ($exam->end_time && $exam->end_time->lt($endTime)) {
            $endTime = $exam->end_time;
        }

        if (now()->gt($endTime)) {
            // Waktu habis, force finish
            return $this->finish($session);
        }

        $timeLeft = $endTime->diffInSeconds(now()); // in seconds

        $answers = ExamAnswer::with('question')
            ->where('exam_session_id', $session->id)
            ->orderBy('id')
            ->get();

        return view('cbt.student.take', compact('session', 'exam', 'answers', 'endTime'));
    }

    public function updateAnswer(Request $request, ExamSession $session)
    {
        if ($session->status === 'finished') {
            return response()->json(['success' => false, 'message' => 'Ujian telah selesai']);
        }

        $request->validate([
            'answer_id' => 'required|exists:exam_answers,id',
            'answer' => 'nullable|in:A,B,C,D,E'
        ]);

        $answer = ExamAnswer::where('id', $request->answer_id)
            ->where('exam_session_id', $session->id)
            ->firstOrFail();

        // Cek benar/salah
        $isCorrect = $answer->question->correct_answer === $request->answer;

        $answer->update([
            'answer' => $request->answer,
            'is_correct' => $isCorrect
        ]);

        return response()->json(['success' => true]);
    }

    public function finish(ExamSession $session, $type = 'student')
    {
        if ($session->status === 'finished') return redirect()->route('student.exams.index');

        // Hitung total benar & skor
        $totalQuestions = $session->answers()->count();
        $correctAnswers = $session->answers()->where('is_correct', true)->count();
        
        $score = $totalQuestions > 0 ? ($correctAnswers / $totalQuestions) * 100 : 0;

        $session->update([
            'status' => 'finished',
            'end_time' => now(),
            'score' => $score,
            'finish_type' => $type
        ]);

        return redirect()->route('student.exams.index')->with('success', 'Ujian berhasil diselesaikan! Nilai Anda diproses.');
    }

    public function reportViolation(ExamSession $session)
    {
        $session->increment('violation_count');
        
        if ($session->violation_count >= $session->exam->max_violations) {
            // Jika sudah mencapai batas, otomatis selesaikan ujian dengan tipe pelanggaran
            $this->finish($session, 'violation');
            return response()->json(['success' => true, 'finished' => true]);
        }

        return response()->json(['success' => true, 'count' => $session->violation_count]);
    }
}
