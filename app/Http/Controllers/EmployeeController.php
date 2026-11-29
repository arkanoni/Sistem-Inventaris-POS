<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = User::where('role', 'pegawai')
            ->withCount('transactions')
            ->latest()
            ->get();

        return view('employees.index', compact('employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'pegawai',
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('employees.index')->with('success', 'Akun karyawan kasir berhasil dibuat.');
    }

    public function toggleActive(User $employee)
    {
        if ($employee->role !== 'pegawai') {
            abort(404);
        }

        $employee->update([
            'is_active' => ! $employee->is_active,
        ]);

        return redirect()->route('employees.index')->with('success', 'Status akun kasir diperbarui.');
    }

    public function resetPassword(Request $request, User $employee)
    {
        if ($employee->role !== 'pegawai') {
            abort(404);
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:6'],
        ]);

        $employee->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('employees.index')->with('success', 'Password kasir berhasil direset.');
    }
}
