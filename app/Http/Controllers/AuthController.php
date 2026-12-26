<?php

namespace App\Http\Controllers;

use App\Mail\RegisterVerificationOtpMail;
use App\Mail\RegistrationWelcomeMail;
use App\Mail\ResetPasswordOtpMail;
use App\Models\ActivityLog;
use App\Models\PasswordResetOtp;
use App\Models\User;
use App\Services\WhatsAppCloudService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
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
        $throttleKey = Str::lower($loginValue).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            try {
                ActivityLog::log('Login Diblokir', "Percobaan login berulang untuk '{$loginValue}' diblokir sementara selama {$seconds} detik.");
            } catch (\Throwable $e) {
                // Ignore activity log failure
            }

            return back()->withInput($request->only('email', 'remember'))
                ->with('error', "Terlalu banyak percobaan login gagal. Silakan tunggu {$seconds} detik sebelum mencoba kembali.");
        }

        // Support login via Email or WhatsApp/Phone number
        $field = filter_var($loginValue, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';

        try {
            $user = User::where($field, $loginValue)->first();

            if ($user && $user->status === 'inactive') {
                RateLimiter::hit($throttleKey, 60);

                try {
                    ActivityLog::log('Percobaan Login Akun Nonaktif', "Upaya login pada akun nonaktif {$user->email} ({$user->role}).", $user);
                } catch (\Throwable $e) {
                    // Ignore activity log failure
                }

                return back()->withInput($request->only('email', 'remember'))
                    ->with('error', 'Akun Anda dinonaktifkan oleh administrator. Silakan hubungi layanan bantuan.');
            }

            if (Auth::attempt([$field => $loginValue, 'password' => $credentials['password']], $remember)) {
                RateLimiter::clear($throttleKey);
                $request->session()->regenerate();

                $loggedInUser = Auth::user();
                try {
                    $label = $loggedInUser->isAdmin() ? 'Login Admin' : 'Login Akun';
                    ActivityLog::log($label, "Pengguna {$loggedInUser->name} ({$loggedInUser->email}, role: {$loggedInUser->role}) berhasil login ke sistem.");
                } catch (\Throwable $e) {
                    // Ignore activity log failure
                }

                return $this->redirectBasedOnRole($loggedInUser)
                    ->with('success', "Selamat datang kembali, {$loggedInUser->name}!");
            }

            RateLimiter::hit($throttleKey, 60);

            try {
                $targetRole = $user ? " (role: {$user->role})" : '';
                ActivityLog::log('Percobaan Login Gagal', "Kredensial tidak sesuai untuk '{$loginValue}'{$targetRole}.", $user);
            } catch (\Throwable $e) {
                // Ignore activity log failure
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
        $emailRule = app()->runningUnitTests() ? 'email:rfc' : 'email:rfc,dns';

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', $emailRule, 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'confirmed', Password::min(6)],
            'terms' => ['accepted'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email aktif wajib diisi.',
            'email.email' => 'Masukkan alamat email yang valid dan memiliki domain aktif.',
            'email.unique' => 'Alamat email sudah terdaftar. Silakan gunakan email lain atau login.',
            'phone.required' => 'Nomor WhatsApp / telepon wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal harus 6 karakter.',
            'terms.accepted' => 'Anda wajib menyetujui Syarat & Ketentuan Sewa.',
        ]);

        $otp = (string) random_int(100000, 999999);
        $email = strtolower(trim($validated['email']));

        try {
            Mail::to($email)->send(new RegisterVerificationOtpMail($validated['name'], $otp));
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email verifikasi pendaftaran: '.$e->getMessage());

            return back()->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Gagal mengirim kode verifikasi ke email. Pastikan alamat email aktif dan konfigurasi MAIL_* SMTP sudah benar.');
        }

        $maskedEmail = $this->maskEmail($email);

        session([
            'pending_registration' => [
                'name' => trim($validated['name']),
                'email' => $email,
                'masked_email' => $maskedEmail,
                'phone' => trim($validated['phone']),
                'address' => $validated['address'] ?? null,
                'password_hash' => Hash::make($validated['password']),
                'otp_hash' => Hash::make($otp),
                'attempts' => 0,
                'expires_at' => now()->addMinutes(10)->timestamp,
                'last_sent_at' => now()->timestamp,
            ],
        ]);

        return redirect()->route('register.verify-form')
            ->with('success', "Kode verifikasi 6 digit telah dikirim ke {$maskedEmail} (berlaku 10 menit).");
    }

    public function showVerifyRegisterOtp(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        $state = session('pending_registration');
        if (! $state) {
            return redirect()->route('register')
                ->with('info', 'Silakan lengkapi formulir pendaftaran terlebih dahulu.');
        }

        return view('auth.verify-register-otp', compact('state'));
    }

    public function verifyRegisterOtp(Request $request): RedirectResponse
    {
        $state = session('pending_registration');
        if (! $state) {
            return redirect()->route('register')
                ->with('error', 'Sesi verifikasi pendaftaran telah berakhir. Silakan daftar ulang.');
        }

        $validated = $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Kode verifikasi 6 digit wajib diisi.',
            'otp.digits' => 'Kode verifikasi harus berupa 6 digit angka.',
        ]);

        if (now()->timestamp > ($state['expires_at'] ?? 0)) {
            session()->forget('pending_registration');

            return redirect()->route('register')
                ->with('error', 'Kode verifikasi sudah kedaluwarsa. Silakan daftar kembali untuk mendapatkan kode baru.');
        }

        if (($state['attempts'] ?? 0) >= 5) {
            session()->forget('pending_registration');

            return redirect()->route('register')
                ->with('error', 'Terlalu banyak percobaan salah. Silakan daftar ulang untuk meminta kode verifikasi baru.');
        }

        if (! Hash::check($validated['otp'], $state['otp_hash'])) {
            $attempts = ($state['attempts'] ?? 0) + 1;
            $state['attempts'] = $attempts;
            session(['pending_registration' => $state]);
            $remaining = max(0, 5 - $attempts);

            return back()->with('error', "Kode verifikasi tidak sesuai. Sisa percobaan: {$remaining}x.");
        }

        try {
            if (User::where('email', $state['email'])->exists()) {
                session()->forget('pending_registration');

                return redirect()->route('login')
                    ->with('info', 'Email ini sudah terdaftar dan aktif. Silakan masuk.');
            }

            $user = User::create([
                'name' => $state['name'],
                'email' => $state['email'],
                'phone' => $state['phone'],
                'address' => $state['address'],
                'role' => 'user',
                'status' => 'active',
                'email_verified_at' => now(),
                'password' => $state['password_hash'],
            ]);

            session()->forget('pending_registration');
            Auth::login($user);
            $request->session()->regenerate();

            try {
                ActivityLog::log('Pendaftaran Pengguna', "Pengguna baru terdaftar & terverifikasi email: {$user->name} ({$user->email})");
            } catch (\Throwable $e) {
                // Ignore activity log failure
            }

            try {
                Mail::to($user->email)->send(new RegistrationWelcomeMail($user));
            } catch (\Throwable $e) {
                Log::warning('Gagal mengirim email selamat datang pendaftaran: '.$e->getMessage());
            }

            return redirect()->route('guest.home')
                ->with('success', 'Email berhasil diverifikasi! Akun Anda sekarang aktif.');
        } catch (QueryException $e) {
            return back()->with('error', 'Koneksi database belum aktif. Pastikan layanan MySQL sedang berjalan.');
        }
    }

    public function resendRegisterOtp(): RedirectResponse
    {
        $state = session('pending_registration');
        if (! $state) {
            return redirect()->route('register')
                ->with('error', 'Sesi pendaftaran tidak ditemukan. Silakan isi formulir pendaftaran.');
        }

        $elapsed = now()->timestamp - ($state['last_sent_at'] ?? 0);
        if ($elapsed < 60) {
            $wait = 60 - $elapsed;

            return back()->with('error', "Mohon tunggu {$wait} detik sebelum meminta kode verifikasi baru.");
        }

        $otp = (string) random_int(100000, 999999);

        try {
            Mail::to($state['email'])->send(new RegisterVerificationOtpMail($state['name'], $otp));
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim ulang email verifikasi pendaftaran: '.$e->getMessage());

            return back()->with('error', 'Gagal mengirim ulang kode verifikasi ke email.');
        }

        $state['otp_hash'] = Hash::make($otp);
        $state['attempts'] = 0;
        $state['expires_at'] = now()->addMinutes(10)->timestamp;
        $state['last_sent_at'] = now()->timestamp;
        session(['pending_registration' => $state]);

        return back()->with('success', "Kode verifikasi baru telah dikirim ke {$state['masked_email']}.");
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

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetOtp(Request $request, WhatsAppCloudService $whatsApp): RedirectResponse
    {
        $validated = $request->validate([
            'identifier' => ['required', 'string', 'max:255'],
            'channel' => ['required', 'in:email,whatsapp'],
        ], [
            'identifier.required' => 'Email atau No. WhatsApp wajib diisi.',
            'channel.required' => 'Pilih metode pengiriman kode OTP.',
            'channel.in' => 'Metode pengiriman tidak valid.',
        ]);

        $identifier = trim($validated['identifier']);
        $channel = $validated['channel'];

        try {
            $user = $this->findUserByIdentifier($identifier);
        } catch (QueryException $e) {
            return back()->withInput()->with('error', 'Koneksi database belum aktif. Pastikan layanan MySQL sedang berjalan.');
        }

        if (! $user) {
            return back()->withInput()->with('error', 'Akun dengan Email atau No. WhatsApp tersebut tidak ditemukan.');
        }

        if ($user->status === 'inactive') {
            return back()->withInput()->with('error', 'Akun Anda sedang dinonaktifkan. Silakan hubungi admin CampEase.');
        }

        if ($channel === 'whatsapp' && empty($user->phone)) {
            return back()->withInput()->with('error', 'Akun ini belum memiliki nomor WhatsApp terdaftar. Silakan pilih kirim lewat Email.');
        }

        // Cooldown 60 seconds between OTP requests
        $recentOtp = PasswordResetOtp::where('user_id', $user->id)
            ->whereNull('used_at')
            ->where('created_at', '>', now()->subSeconds(60))
            ->latest()
            ->first();

        if ($recentOtp) {
            return back()->withInput()->with('error', 'Mohon tunggu 60 detik sebelum meminta kode OTP baru.');
        }

        // Invalidate previous unused OTPs
        PasswordResetOtp::where('user_id', $user->id)
            ->whereNull('used_at')
            ->update(['used_at' => now()]);

        $otp = (string) random_int(100000, 999999);
        $target = $channel === 'email'
            ? $user->email
            : WhatsAppCloudService::normalizePhone($user->phone);

        $otpRecord = PasswordResetOtp::create([
            'user_id' => $user->id,
            'channel' => $channel,
            'target' => $target,
            'otp_hash' => Hash::make($otp),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(10),
        ]);

        if ($channel === 'email') {
            try {
                Mail::to($user->email)->send(new ResetPasswordOtpMail($user, $otp));
            } catch (\Throwable $e) {
                $otpRecord->delete();
                Log::error('Gagal mengirim email OTP: '.$e->getMessage());

                return back()->withInput()->with('error', 'Gagal mengirim email OTP. Pastikan konfigurasi MAIL_* (SMTP) di .env sudah benar.');
            }
        } else {
            $result = $whatsApp->sendOtp($user->phone, $otp);
            if (! $result['ok']) {
                $otpRecord->delete();

                return back()->withInput()->with('error', $result['message']);
            }
        }

        $maskedTarget = $channel === 'email'
            ? $this->maskEmail($user->email)
            : $this->maskPhone($user->phone);

        session([
            'password_reset_state' => [
                'user_id' => $user->id,
                'channel' => $channel,
                'masked_target' => $maskedTarget,
                'identifier' => $identifier,
            ],
        ]);

        return redirect()->route('password.verify-form')
            ->with('success', "Kode OTP 6 digit telah dikirim ke {$maskedTarget} (berlaku 10 menit).");
    }

    public function showVerifyOtpForm(): View|RedirectResponse
    {
        $state = session('password_reset_state');
        if (! $state) {
            return redirect()->route('password.request')
                ->with('info', 'Silakan masukkan Email atau No. WhatsApp terlebih dahulu.');
        }

        return view('auth.reset-password', compact('state'));
    }

    public function resetPasswordWithOtp(Request $request): RedirectResponse
    {
        $state = session('password_reset_state');
        if (! $state) {
            return redirect()->route('password.request')
                ->with('error', 'Sesi reset kata sandi telah berakhir. Silakan minta kode OTP baru.');
        }

        $validated = $request->validate([
            'otp' => ['required', 'digits:6'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ], [
            'otp.required' => 'Kode OTP 6 digit wajib diisi.',
            'otp.digits' => 'Kode OTP harus berupa 6 digit angka.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
        ]);

        $record = PasswordResetOtp::where('user_id', $state['user_id'])
            ->whereNull('used_at')
            ->latest()
            ->first();

        if (! $record || $record->isExpired()) {
            return back()->with('error', 'Kode OTP sudah kedaluwarsa atau tidak valid. Silakan minta kode baru.');
        }

        if ($record->attempts >= 5) {
            $record->update(['used_at' => now()]);

            return redirect()->route('password.request')
                ->with('error', 'Terlalu banyak percobaan salah. Silakan minta kode OTP baru.');
        }

        if (! Hash::check($validated['otp'], $record->otp_hash)) {
            $record->increment('attempts');
            $remaining = max(0, 5 - $record->attempts);

            return back()->with('error', "Kode OTP tidak sesuai. Sisa percobaan: {$remaining}x.");
        }

        $user = User::findOrFail($state['user_id']);
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        $record->update(['used_at' => now()]);
        session()->forget('password_reset_state');

        try {
            ActivityLog::log('Reset Kata Sandi', "Pengguna {$user->name} mereset kata sandi via OTP ({$record->channel}).");
        } catch (\Throwable $e) {
            // Ignore activity log failure
        }

        return redirect()->route('login')
            ->with('success', 'Kata sandi berhasil diperbarui! Silakan masuk dengan kata sandi baru Anda.');
    }

    private function findUserByIdentifier(string $identifier): ?User
    {
        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            return User::where('email', $identifier)->first();
        }

        $digits = preg_replace('/\D+/', '', $identifier) ?? '';
        $normalized62 = WhatsAppCloudService::normalizePhone($identifier);
        $local08 = str_starts_with($normalized62, '62') ? '0'.substr($normalized62, 2) : $digits;

        return User::where(function ($q) use ($identifier, $digits, $normalized62, $local08) {
            $q->where('phone', $identifier)
                ->orWhere('phone', $digits)
                ->orWhere('phone', $normalized62)
                ->orWhere('phone', $local08);
        })->first();
    }

    private function maskEmail(string $email): string
    {
        [$name, $domain] = explode('@', $email);
        $visible = substr($name, 0, min(2, strlen($name)));

        return $visible.str_repeat('*', max(2, strlen($name) - 2)).'@'.$domain;
    }

    private function maskPhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? $phone;
        if (strlen($digits) <= 6) {
            return $digits;
        }

        return substr($digits, 0, 4).str_repeat('*', strlen($digits) - 7).substr($digits, -3);
    }
}
