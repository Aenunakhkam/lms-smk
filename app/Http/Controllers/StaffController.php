<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index()
    {
        $staff = User::orderBy('name')->get();
        return view('staff.index', compact('staff'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,guru',
            'nip' => 'nullable|string|unique:users,nip',
            'nuptk' => 'nullable|string|unique:users,nuptk',
            'gender' => 'required|in:L,P',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make('password123'),
            'nip' => $request->nip,
            'nuptk' => $request->nuptk,
            'role' => $request->role,
            'gender' => $request->gender,
            'phone' => $request->phone,
        ]);

        return redirect()->back()->with('success', 'Staff berhasil ditambahkan. Password default: password123');
    }

    public function update(Request $request, User $staff)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $staff->id,
            'role' => 'required|in:admin,guru',
            'nip' => 'nullable|string|unique:users,nip,' . $staff->id,
            'nuptk' => 'nullable|string|unique:users,nuptk,' . $staff->id,
            'gender' => 'required|in:L,P',
        ]);

        $staff->update($request->all());

        return redirect()->back()->with('success', 'Data Staff berhasil diperbarui.');
    }

    public function destroy(User $staff)
    {
        if ($staff->id === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }
        $staff->delete();
        return redirect()->back()->with('success', 'Staff berhasil dihapus.');
    }
}
