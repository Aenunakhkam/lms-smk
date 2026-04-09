<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    if (auth()->user()->role === 'siswa') {
        return redirect()->route('student.exams.index');
    }

    $stats = [
        'students'    => \App\Models\Student::count(),
        'teachers'    => \App\Models\User::where('role', 'guru')->count(),
        'classes'     => \App\Models\ClassRoom::count(),
        'subjects'    => \App\Models\Subject::count(),
        'banks'       => \App\Models\QuestionBank::count(),
        'exams'       => \App\Models\Exam::count(),
        'active_exams'=> \App\Models\Exam::where('status', 'published')->count(),
    ];
    return view('dashboard', compact('stats'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ─── Master Data ───────────────────────────────────────────────
    Route::resource('departments',    \App\Http\Controllers\DepartmentController::class);
    Route::resource('subjects',       \App\Http\Controllers\SubjectController::class);
    Route::resource('class-rooms',    \App\Http\Controllers\ClassRoomController::class);
    Route::resource('students',       \App\Http\Controllers\StudentController::class);
    Route::resource('staff',          \App\Http\Controllers\StaffController::class);

    // ─── CBT – Bank Soal & Soal ────────────────────────────────────
    Route::resource('question-banks', \App\Http\Controllers\QuestionBankController::class);

    // Soal (nested di dalam bank)
    Route::get('/question-banks/{bank}/questions',         [\App\Http\Controllers\QuestionController::class, 'index'])->name('questions.index');
    Route::post('/question-banks/{bank}/questions',        [\App\Http\Controllers\QuestionController::class, 'store'])->name('questions.store');
    Route::put('/questions/{question}',                    [\App\Http\Controllers\QuestionController::class, 'update'])->name('questions.update');
    Route::delete('/questions/{question}',                 [\App\Http\Controllers\QuestionController::class, 'destroy'])->name('questions.destroy');

    // ─── CBT – Ujian ───────────────────────────────────────────────
    Route::resource('exams', \App\Http\Controllers\ExamController::class);
    Route::get('/exams/{exam}/preview',                    [\App\Http\Controllers\ExamController::class, 'preview'])->name('exams.preview');
    Route::patch('/exams/{exam}/status',                   [\App\Http\Controllers\ExamController::class, 'updateStatus'])->name('exams.status');
    Route::post('/exams/{exam}/regenerate-token',          [\App\Http\Controllers\ExamController::class, 'regenerateToken'])->name('exams.regenerate-token');
    
    // Sesi ujian
    Route::get('/exam-sessions/{session}/detail',          [\App\Http\Controllers\ExamController::class, 'sessionDetail'])->name('exams.session-detail');
    Route::delete('/exam-sessions/{session}',              [\App\Http\Controllers\ExamController::class, 'destroySession'])->name('exams.sessions.destroy');
    Route::post('/exam-sessions/{session}/force-finish',   [\App\Http\Controllers\ExamController::class, 'forceFinishSession'])->name('exams.sessions.force-finish');
    
    // Exporting
    Route::get('/exams/{exam}/export-excel',               [\App\Http\Controllers\ExamController::class, 'exportExcel'])->name('exams.export-excel');
    Route::get('/exams/{exam}/export-pdf',                 [\App\Http\Controllers\ExamController::class, 'exportPdf'])->name('exams.export-pdf');

    // TEMPORARY: Route to fix database column max_violations
    // Diagnostic route for upload issues
    Route::get('/check-upload', function() {
        echo "<h1>Cek Konfigurasi Upload Server</h1>";
        echo "<ul>";
        echo "<li><b>upload_max_filesize:</b> " . ini_get('upload_max_filesize') . "</li>";
        echo "<li><b>post_max_size:</b> " . ini_get('post_max_size') . "</li>";
        echo "<li><b>memory_limit:</b> " . ini_get('memory_limit') . "</li>";
        echo "</ul>";
        
        $lastQ = \App\Models\Question::latest()->first();
        if ($lastQ) {
            echo "<h3>Data Soal Terakhir:</h3>";
            echo "<ul>";
            echo "<li>ID: " . $lastQ->id . "</li>";
            echo "<li>Teks: " . strip_tags($lastQ->text) . "</li>";
            echo "<li>Path Gambar di DB: " . ($lastQ->image ?? 'Tidak Ada Gambar') . "</li>";
            if ($lastQ->image) {
                $exists = \Illuminate\Support\Facades\Storage::disk('public')->exists($lastQ->image);
                echo "<li>File Fisik Ada? : " . ($exists ? "✅ ADA" : "❌ TIDAK ADA") . "</li>";
                echo "<li>Full Path: " . \Illuminate\Support\Facades\Storage::disk('public')->path($lastQ->image) . "</li>";
            }
            echo "</ul>";
        }
    });

    // ─── Manajemen Akun (User) ─────────────────────────────────────
    Route::get('/accounts',                                [\App\Http\Controllers\UserController::class, 'index'])->name('users.index');
    Route::post('/accounts/generate-students',             [\App\Http\Controllers\UserController::class, 'generateStudentAccounts'])->name('users.generate-students');
    Route::delete('/accounts/{id}',                        [\App\Http\Controllers\UserController::class, 'destroy'])->name('users.destroy');

    // ─── Pengaturan Umum ───────────────────────────────────────────
    Route::get('/settings',  [\App\Http\Controllers\GeneralSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [\App\Http\Controllers\GeneralSettingController::class, 'update'])->name('settings.update');

    // ─── Portal Siswa CBT ──────────────────────────────────────────
    Route::get('/student/exams',                                    [\App\Http\Controllers\StudentExamController::class, 'index'])->name('student.exams.index');
    Route::get('/student/exams/{exam}/token',                       [\App\Http\Controllers\StudentExamController::class, 'show'])->name('student.exams.show');
    Route::post('/student/exams/{exam}/start',                      [\App\Http\Controllers\StudentExamController::class, 'start'])->name('student.exams.start');
    Route::get('/student/take/{session}',                           [\App\Http\Controllers\StudentExamController::class, 'take'])->name('student.exams.take');
    Route::post('/student/take/{session}/update-answer',            [\App\Http\Controllers\StudentExamController::class, 'updateAnswer'])->name('student.exams.update-answer');
    Route::post('/student/take/{session}/finish',                   [\App\Http\Controllers\StudentExamController::class, 'finish'])->name('student.exams.finish');
    Route::post('/student/take/{session}/report-violation',         [\App\Http\Controllers\StudentExamController::class, 'reportViolation'])->name('student.exams.report-violation');
});

require __DIR__.'/auth.php';
