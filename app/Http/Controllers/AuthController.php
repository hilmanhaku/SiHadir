<?php

namespace App\Http\Controllers;

use App\Models\AccountRequest;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function register(): View
    {
        return view('auth.request-account');
    }

    public function storeRegistration(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
                Rule::unique('account_requests', 'email')->where(fn ($query) => $query->where('type', 'account')->where('status', 'pending')),
            ],
            'nis' => ['required', 'string', 'max:30', 'exists:students,nis'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);
        $student = Student::where('nis', $data['nis'])->firstOrFail();
        if ($student->user()->exists()) {
            return back()->withErrors(['nis' => 'Siswa ini sudah memiliki akun.'])->withInput();
        }

        AccountRequest::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'nis' => $data['nis'],
            'password_hash' => Hash::make($data['password']),
            'note' => $data['note'] ?? null,
            'type' => 'account',
            'status' => 'pending',
        ]);

        return redirect()->route('login')->with('success', 'Registrasi telah dikirim dan menunggu validasi administrator.');
    }

    public function requestPasswordReset(): View
    {
        return view('auth.request-password-reset');
    }

    public function storePasswordResetRequest(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255', 'exists:users,email'],
            'nis' => ['nullable', 'string', 'max:30'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        AccountRequest::create([
            ...$data,
            'type' => 'password_reset',
            'status' => 'pending',
        ]);

        return redirect()->route('login')->with('success', 'Permintaan reset kata sandi telah dikirim kepada administrator.');
    }
}
