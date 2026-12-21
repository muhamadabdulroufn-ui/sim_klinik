<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterMemberRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->safe()->only(['email', 'password']);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => 'Email atau kata sandi tidak sesuai.'])->onlyInput('email');
        }

        if (! $request->user()->active) {
            Auth::logout();

            return back()->withErrors(['email' => 'Akun Anda sedang dinonaktifkan. Hubungi administrator klinik.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        if ($request->user()->role === 'member') {
            session(['show_login_screening_popup' => true]);
        }

        return $this->homeFor($request->user());
    }

    public function register(RegisterMemberRequest $request): RedirectResponse
    {
        $data = $request->safe()->only([
            'name',
            'nik',
            'bpjs',
            'birth_place',
            'birth_date',
            'gender',
            'phone',
            'address',
            'email',
            'password',
        ]);

        $user = User::create($data + ['role' => 'member', 'active' => true]);
        $user->update(['medical_record_number' => 'RM'.str_pad((string) $user->id, 8, '0', STR_PAD_LEFT)]);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('member.dashboard')->with('toast', 'Pendaftaran berhasil. Selamat datang di KLIK UNUSA.');
    }

    public function logout(): RedirectResponse
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function homeFor(User $user): RedirectResponse
    {
        return match ($user->role) {
            'super_admin', 'admin' => redirect()->route('admin.dashboard'),
            'dokter' => redirect()->route('doctor.dashboard'),
            default => redirect()->route('member.dashboard'),
        };
    }
}
