<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleLoginController extends Controller
{
    public function showLoginForm(string $role)
    {
        abort_unless(in_array($role, ['admin', 'guru', 'siswa']), 404);

        return view('auth.role-login', ['role' => $role]);
    }

    public function login(Request $request, string $role)
    {
        abort_unless(in_array($role, ['admin', 'guru', 'siswa']), 404);

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors(['email' => trans('auth.failed')])->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = Auth::user();

        $roleMap = [
            'admin' => ['superadmin', 'admin', 'admin_sekolah'],
            'guru' => ['guru'],
            'siswa' => ['siswa'],
        ];

        if (! $user->hasAnyRole($roleMap[$role])) {
            Auth::logout();

            return back()->withErrors(['email' => 'Akun tidak memiliki hak akses untuk area ini.']);
        }

        return match ($role) {
            'admin' => redirect()->intended(route('admin.dashboard')),
            'guru' => redirect()->intended(route('guru.dashboard')),
            'siswa' => redirect()->intended(route('siswa.dashboard')),
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
