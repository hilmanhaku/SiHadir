<?php

namespace App\Http\Controllers;

use App\Models\AccountRequest;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('users.index', [
            'users' => User::with('student')->orderBy('role')->orderBy('name')->get(),
            'students' => Student::orderBy('name')->get(),
            'accountRequests' => AccountRequest::latest()->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'guru', 'siswa'])],
            'student_id' => ['nullable', 'required_if:role,siswa', 'exists:students,id', 'unique:users,student_id'],
            'password' => ['required', 'string', 'min:8'],
        ]);
        User::create($data);

        return back()->with('success', 'Akun pengguna berhasil dibuat.');
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'guru', 'siswa'])],
            'student_id' => ['nullable', 'required_if:role,siswa', 'exists:students,id', Rule::unique('users', 'student_id')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
        ]);
        if ($user->is($request->user()) && $data['role'] !== 'admin') {
            return back()->withErrors(['role' => 'Anda tidak dapat mengubah role akun sendiri.']);
        }
        if ($user->isAdmin() && $data['role'] !== 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->withErrors(['role' => 'Sistem harus memiliki setidaknya satu administrator.']);
        }
        if ($data['role'] !== 'siswa') {
            $data['student_id'] = null;
        }
        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }
        $user->update($data);

        return back()->with('success', 'Akun pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_if($user->is($request->user()), 422, 'Akun yang sedang digunakan tidak dapat dihapus.');
        if ($user->isAdmin() && User::where('role', 'admin')->count() <= 1) {
            return back()->withErrors(['user' => 'Sistem harus memiliki setidaknya satu administrator.']);
        }
        if ($user->attendances()->exists()) {
            return back()->withErrors(['user' => 'Pengguna dengan riwayat pencatatan kehadiran tidak dapat dihapus.']);
        }
        $user->delete();

        return back()->with('success', 'Akun pengguna berhasil dihapus.');
    }

    public function updateAccountRequest(Request $request, AccountRequest $accountRequest): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', 'in:approve,reject,process,restore'],
        ]);

        if ($accountRequest->type === 'account' && $data['action'] === 'approve') {
            if (! $accountRequest->password_hash) {
                return back()->withErrors(['account_request' => 'Data kata sandi registrasi tidak tersedia.']);
            }
            $student = Student::where('nis', $accountRequest->nis)->first();
            if (! $student || $student->user()->exists()) {
                return back()->withErrors(['account_request' => 'NIS tidak valid atau siswa sudah memiliki akun.']);
            }
            if (User::where('email', $accountRequest->email)->exists()) {
                return back()->withErrors(['account_request' => 'Email sudah digunakan oleh akun lain.']);
            }

            DB::transaction(function () use ($accountRequest, $student) {
                User::create([
                    'name' => $accountRequest->name,
                    'email' => $accountRequest->email,
                    'role' => 'siswa',
                    'student_id' => $student->id,
                    'password' => $accountRequest->password_hash,
                ]);
                $accountRequest->update(['status' => 'approved']);
            });

            return back()->with('success', 'Registrasi disetujui dan akun siswa berhasil dibuat.');
        }

        $status = match ($data['action']) {
            'approve' => 'approved',
            'reject' => 'rejected',
            'process' => 'processed',
            'restore' => 'pending',
        };
        $accountRequest->update(['status' => $status]);

        return back()->with('success', 'Status permintaan berhasil diperbarui.');
    }
}
