<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email atau No. WhatsApp wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $loginValue = trim($credentials['email']);
        $remember = $request->boolean('remember');

        // Support login via Email or WhatsApp/Phone number
        $field = filter_var($loginValue, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        try {
            $user = User::where($field, $loginValue)->first();

            if ($user && $user->status === 'inactive') {
                return back()->withInput($request->only('email', 'remember'))
                    ->with('error', 'Akun Anda dinonaktifkan oleh administrator. Silakan hubungi layanan bantuan.');
            }

            if (Auth::attempt([$field => $loginValue, 'password' => $credentials['password']], $remember)) {
                $request->session()->regenerate();

                $loggedInUser = Auth::user();
                try {
                    ActivityLog::log('Login Akun', "Pengguna {$loggedInUser->name} ({$loggedInUser->email}) berhasil login ke sistem.");
                } catch (\Throwable $e) {
                    // Ignore activity log failure
                }

                return $this->redirectBasedOnRole($loggedInUser)
                    ->with('success', "Selamat datang kembali, {$loggedInUser->name}!");
            }
        } catch (QueryException $e) {
            return back()->withInput($request->only('email', 'remember'))
                ->with('error', 'Koneksi database belum aktif. Pastikan layanan MySQL sedang berjalan.');
        }

        return back()->withInput($request->only('email', 'remember'))
            ->with('error', 'Kombinasi email/WhatsApp dan kata sandi tidak sesuai dengan data kami.');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'confirmed', Password::min(6)],
            'terms' => ['accepted'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Alamat email sudah terdaftar. Silakan gunakan email lain atau login.',
            'phone.required' => 'Nomor WhatsApp / telepon wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal harus 6 karakter.',
            'terms.accepted' => 'Anda wajib menyetujui Syarat & Ketentuan Sewa.',
        ]);

        try {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'address' => $validated['address'] ?? null,
                'role' => 'user',
                'status' => 'active',
                'password' => Hash::make($validated['password']),
            ]);

            Auth::login($user);
            $request->session()->regenerate();

            try {
                ActivityLog::log('Pendaftaran Pengguna', "Pengguna baru terdaftar: {$user->name} ({$user->email})");
            } catch (\Throwable $e) {
                // Ignore activity log failure
            }

            return redirect()->route('guest.home')
                ->with('success', 'Akun Anda berhasil didaftarkan! Selamat menjelajah akomodasi CampEase.');
        } catch (QueryException $e) {
            return back()->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Koneksi database belum aktif. Pastikan layanan MySQL sedang berjalan.');
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();
            ActivityLog::log('Logout Akun', "Pengguna {$user->name} keluar dari sistem.");
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('guest.home')
            ->with('success', 'Anda telah berhasil keluar.');
    }

    protected function redirectBasedOnRole(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        if ($user->isStaff()) {
            return redirect()->intended(route('staff.dashboard'));
        }

        return redirect()->intended(route('guest.home'));
    }
}
