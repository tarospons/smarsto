<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\Member;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Display the login form.
     */
    public function showLogin(Request $request): View
    {
        return view('pages.auth.login', [
            'redirect' => $this->sanitizeRedirect($request->query('redirect')),
        ]);
    }

    /**
     * Authenticate a Member or Cashier user.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validated();

        $user = User::query()
            ->with('member')
            ->where('identifier', trim($credentials['identifier']))
            ->first();

        if ($user === null || ! Hash::check($credentials['password'], $user->password_hash)) {
            return back()
                ->withInput($request->only('identifier', 'redirect'))
                ->withErrors([
                    'identifier' => 'NISN/NIP/ID Akun atau kata sandi tidak sesuai.',
                ]);
        }

        if (! $user->is_active) {
            return back()
                ->withInput($request->only('identifier', 'redirect'))
                ->withErrors([
                    'identifier' => 'Akun Anda sedang dinonaktifkan. Hubungi petugas sekolah.',
                ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        $targetRedirect = $this->sanitizeRedirect($credentials['redirect'] ?? null);
        if ($targetRedirect !== null && $this->isRedirectAllowedForUser($user, $targetRedirect)) {
            return redirect($targetRedirect);
        }

        if ($user->isCashier()) {
            return redirect()->route('cashier.dashboard');
        }

        return redirect()->route('home');
    }

    /**
     * Display the Member registration form.
     */
    public function showRegister(): View
    {
        return view('pages.auth.register');
    }

    /**
     * Register a new Member account (Siswa / Guru / Staf).
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = DB::transaction(function () use ($validated): User {
            $createdUser = User::create([
                'identifier' => trim($validated['identifier']),
                'password_hash' => Hash::make($validated['password']),
                'role' => User::ROLE_MEMBER,
                'is_active' => true,
            ]);

            Member::create([
                'user_id' => $createdUser->id,
                'member_type' => $validated['member_type'],
                'identity_number' => trim($validated['identifier']),
                'full_name' => trim($validated['full_name']),
                'department_or_class' => trim($validated['department_or_class']),
            ]);

            return $createdUser;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')
            ->with('success', 'Akun Member berhasil dibuat. Selamat datang di Smarsto!');
    }

    /**
     * Display the in-app password recovery form.
     */
    public function showForgotPassword(): View
    {
        return view('pages.auth.forgot-password');
    }

    /**
     * Reset a Member's password after verifying identity number and class/unit.
     */
    public function resetPassword(ResetPasswordRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::query()
            ->with('member')
            ->where('identifier', trim($validated['identifier']))
            ->where('role', User::ROLE_MEMBER)
            ->first();

        if (
            $user === null
            || $user->member === null
            || mb_strtolower(trim($user->member->department_or_class)) !== mb_strtolower(trim($validated['department_or_class']))
        ) {
            return back()
                ->withInput($request->only('identifier', 'department_or_class'))
                ->withErrors([
                    'identifier' => 'Data identitas (NISN/NIP dan Kelas/Unit) tidak cocok dengan akun Member terdaftar.',
                ]);
        }

        $user->update([
            'password_hash' => Hash::make($validated['password']),
        ]);

        return redirect()->route('login')
            ->with('success', 'Kata sandi berhasil diperbarui. Silakan masuk menggunakan kata sandi baru.');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda telah keluar dari akun Smarsto.');
    }

    /**
     * Ensure redirect target is a safe internal relative path.
     */
    private function sanitizeRedirect(?string $redirect): ?string
    {
        if ($redirect === null || $redirect === '') {
            return null;
        }

        if (! str_starts_with($redirect, '/') || str_starts_with($redirect, '//')) {
            return null;
        }

        return $redirect;
    }

    /**
     * Check whether the authenticated user's role is allowed to open the redirect path.
     */
    private function isRedirectAllowedForUser(User $user, string $path): bool
    {
        $cashierPrefixes = ['/dashboard', '/pos', '/kitchen', '/manage', '/sales', '/reports'];
        $memberPrefixes = ['/cart', '/checkout', '/orders'];

        if ($user->isCashier()) {
            foreach ($memberPrefixes as $prefix) {
                if (str_starts_with($path, $prefix)) {
                    return false;
                }
            }

            return true;
        }

        foreach ($cashierPrefixes as $prefix) {
            if (str_starts_with($path, $prefix)) {
                return false;
            }
        }

        return true;
    }
}
