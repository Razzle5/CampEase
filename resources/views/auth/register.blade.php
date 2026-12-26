@extends('layouts.guest')

@section('title', 'Buat Akun Penyewa Baru - CampEase')

@section('content')
<div class="mb-5">
    <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Buat Akun Penyewa Baru</h2>
    <p class="text-xs text-gray-500 mt-1">Daftar sekarang untuk proses reservasi mudah dan cepat.</p>
</div>

<form action="{{ route('register') }}" method="POST" class="space-y-3.5">
    @csrf

    <!-- Nama Lengkap -->
    <div>
        <label for="name" class="block text-xs font-bold text-gray-800 mb-1">Nama Lengkap</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                <i class="fa-regular fa-user text-xs"></i>
            </div>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-gray-50/70 border border-gray-200 focus:bg-white focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15 text-sm transition outline-hidden placeholder:text-gray-400"
                placeholder="contoh: Budi Hartono">
        </div>
        @error('name')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Email & No. WhatsApp (2 columns) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <label for="email" class="block text-xs font-bold text-gray-800 mb-1">Email Aktif *</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                    <i class="fa-regular fa-envelope text-xs" aria-hidden="true"></i>
                </div>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                    class="w-full pl-10 pr-3 py-2.5 rounded-xl bg-gray-50/70 border border-gray-200 focus:bg-white focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15 text-sm transition outline-hidden placeholder:text-gray-400"
                    placeholder="nama@email.com">
            </div>
            @error('email')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="phone" class="block text-xs font-bold text-gray-800 mb-1">No. WhatsApp *</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                    <i class="fa-solid fa-phone text-xs" aria-hidden="true"></i>
                </div>
                <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" required
                    class="w-full pl-10 pr-3 py-2.5 rounded-xl bg-gray-50/70 border border-gray-200 focus:bg-white focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15 text-sm transition outline-hidden placeholder:text-gray-400"
                    placeholder="081234567890">
            </div>
            @error('phone')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="rounded-xl bg-emerald-50/80 border border-emerald-200 px-3.5 py-2.5 text-[11px] text-[#065F46] flex items-start gap-2">
        <i class="fa-solid fa-envelope-circle-check mt-0.5 shrink-0" aria-hidden="true"></i>
        <span>Gunakan alamat email aktif. Kami akan mengirimkan <strong>kode verifikasi 6 digit</strong> ke email Anda untuk aktivasi akun dan keperluan lupa kata sandi.</span>
    </div>

    <!-- Kata Sandi + Strength Meter -->
    <div>
        <label for="password" class="block text-xs font-bold text-gray-800 mb-1">Kata Sandi</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                <i class="fa-solid fa-lock text-xs"></i>
            </div>
            <input type="password" name="password" id="password" required
                class="w-full pl-10 pr-10 py-2.5 rounded-xl bg-gray-50/70 border border-gray-200 focus:bg-white focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15 text-sm transition outline-hidden placeholder:text-gray-400"
                placeholder="Minimal 6 karakter">
            <button type="button" onclick="toggleRegisterPassword()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600 cursor-pointer">
                <i class="fa-regular fa-eye text-xs" id="reg-pwd-icon"></i>
            </button>
        </div>
        <!-- Strength Meter -->
        <div class="mt-2">
            <div class="flex items-center justify-between text-[10px] mb-1">
                <span class="text-gray-500">Kekuatan kata sandi:</span>
                <span id="pwd-strength-label" class="font-semibold text-gray-400">Belum diisi</span>
            </div>
            <div class="grid grid-cols-3 gap-1.5">
                <div id="strength-bar-1" class="h-1 rounded-full bg-gray-200 transition-colors"></div>
                <div id="strength-bar-2" class="h-1 rounded-full bg-gray-200 transition-colors"></div>
                <div id="strength-bar-3" class="h-1 rounded-full bg-gray-200 transition-colors"></div>
            </div>
        </div>
        @error('password')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Konfirmasi Kata Sandi -->
    <div>
        <label for="password_confirmation" class="block text-xs font-bold text-gray-800 mb-1">Konfirmasi Kata Sandi</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                <i class="fa-solid fa-lock text-xs"></i>
            </div>
            <input type="password" name="password_confirmation" id="password_confirmation" required
                class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-gray-50/70 border border-gray-200 focus:bg-white focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15 text-sm transition outline-hidden placeholder:text-gray-400"
                placeholder="Ulangi kata sandi...">
        </div>
    </div>

    <!-- Terms Checkbox -->
    <div class="pt-0.5">
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="terms" id="terms-checkbox" {{ old('terms') ? 'checked' : '' }} required class="w-4 h-4 rounded-sm border-gray-300 text-[#2D6A4F] focus:ring-[#2D6A4F]">
            <span class="text-xs text-gray-600">
                Saya menyetujui <button type="button" onclick="openTermsModal()" class="font-bold text-gray-900 hover:underline cursor-pointer">Syarat &amp; Ketentuan Sewa</button>
            </span>
        </label>
        @error('terms')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="w-full min-h-[44px] py-3 px-4 rounded-xl text-sm font-bold text-white bg-[#2D6A4F] hover:bg-[#1B4332] shadow-md transition duration-200 cursor-pointer mt-1">
        Kirim Kode Verifikasi &amp; Daftar
    </button>
</form>

<!-- Modal Syarat & Ketentuan Sewa -->
<div id="terms-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-xs p-4" onclick="if(event.target === this) closeTermsModal()">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-100">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <h3 class="text-sm font-extrabold text-gray-900">Syarat &amp; Ketentuan Sewa CampEase</h3>
            <button type="button" onclick="closeTermsModal()" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="mt-3 space-y-2.5 text-xs text-gray-600 leading-relaxed max-h-60 overflow-y-auto pr-1">
            <p>1. Penyewa wajib mengisi alamat email aktif (diverifikasi melalui kode OTP) serta nomor WhatsApp aktif yang valid untuk konfirmasi reservasi dan pemulihan kata sandi.</p>
            <p>2. Pembayaran reservasi kavling maupun sewa perlengkapan dilakukan sesuai nominal yang tertera pada rincian biaya.</p>
            <p>3. Perlengkapan camping yang disewa wajib dijaga kebersihan dan keutuhannya hingga waktu pengembalian.</p>
            <p>4. Kerusakan atau kehilangan perlengkapan akibat kelalaian penyewa akan dikenakan biaya penggantian sesuai ketentuan basecamp.</p>
            <p>5. Pembatalan atau perubahan jadwal dapat dikonfirmasi maksimal H-1 sebelum tanggal check-in melalui admin CampEase.</p>
        </div>
        <div class="mt-5 flex items-center justify-end gap-2">
            <button type="button" onclick="closeTermsModal()" class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold cursor-pointer transition">
                Tutup
            </button>
            <button type="button" onclick="acceptTermsAndClose()" class="px-4 py-2 rounded-xl bg-[#2D6A4F] hover:bg-[#1B4332] text-white text-xs font-bold cursor-pointer transition">
                Saya Setuju
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openTermsModal() {
        document.getElementById('terms-modal').classList.remove('hidden');
    }

    function closeTermsModal() {
        document.getElementById('terms-modal').classList.add('hidden');
    }

    function acceptTermsAndClose() {
        document.getElementById('terms-checkbox').checked = true;
        closeTermsModal();
    }

    function toggleRegisterPassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('reg-pwd-icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    document.getElementById('password').addEventListener('input', function () {
        const val = this.value;
        const bar1 = document.getElementById('strength-bar-1');
        const bar2 = document.getElementById('strength-bar-2');
        const bar3 = document.getElementById('strength-bar-3');
        const label = document.getElementById('pwd-strength-label');

        [bar1, bar2, bar3].forEach(b => {
            b.className = 'h-1 rounded-full bg-gray-200 transition-colors';
        });

        if (!val) {
            label.textContent = 'Belum diisi';
            label.className = 'font-semibold text-gray-400';
            return;
        }

        let score = 0;
        if (val.length >= 6) score++;
        if (/[A-Z]/.test(val) || /[0-9]/.test(val)) score++;
        if (val.length >= 10 && /[^A-Za-z0-9]/.test(val)) score++;

        if (score <= 1) {
            bar1.classList.replace('bg-gray-200', 'bg-rose-500');
            label.textContent = 'Lemah';
            label.className = 'font-semibold text-rose-500';
        } else if (score === 2) {
            bar1.classList.replace('bg-gray-200', 'bg-amber-400');
            bar2.classList.replace('bg-gray-200', 'bg-amber-400');
            label.textContent = 'Sedang';
            label.className = 'font-semibold text-amber-500';
        } else {
            bar1.classList.replace('bg-gray-200', 'bg-emerald-500');
            bar2.classList.replace('bg-gray-200', 'bg-emerald-500');
            bar3.classList.replace('bg-gray-200', 'bg-emerald-500');
            label.textContent = 'Kuat';
            label.className = 'font-semibold text-emerald-600';
        }
    });
</script>
@endpush
@endsection
