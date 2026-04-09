<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->query('role', 'all');
        
        $usersQuery = User::latest();
        if ($role !== 'all') {
            $usersQuery->where('role', $role);
        }
        
        $users = $usersQuery->get();
        
        // Statistik untuk widget
        $stats = [
            'total'  => User::count(),
            'admin'  => User::where('role', 'admin')->count(),
            'guru'   => User::where('role', 'guru')->count(),
            'siswa'  => User::where('role', 'siswa')->count(),
            'unlinked_students' => Student::whereNull('user_id')->count(),
        ];

        return view('settings.users.index', compact('users', 'role', 'stats'));
    }

    /**
     * Membangkitkan akun massal untuk siswa yang belum punya akun.
     * Username & Password default menggunakan NISN.
     */
    public function generateStudentAccounts()
    {
        $students = Student::whereNull('user_id')->get();
        $count = 0;

        foreach ($students as $student) {
            if (empty($student->nisn)) {
                continue; // Jangan buat akun jika tidak ada NISN
            }

            // Buat User baru (sebagai siswa)
            $user = User::create([
                'name'     => $student->name,
                'email'    => $student->nisn . '@siswa.local', // Email dummy/unique
                'password' => Hash::make($student->nisn),      // Password default: NISN
                'role'     => 'siswa',
            ]);

            // Tautkan user_id ke siswa
            $student->update(['user_id' => $user->id]);
            $count++;
        }

        return redirect()->back()->with('success', "Berhasil membangkitkan/generate $count akun Siswa. Email & Password menggunakan NISN masing-masing.");
    }
    
    // CRUD Basic
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus akun Anda sendiri.');
        }
        $user->delete();
        return redirect()->back()->with('success', 'Akun berhasil dihapus.');
    }
}
