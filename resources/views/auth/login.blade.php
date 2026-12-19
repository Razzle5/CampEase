@extends('layouts.guest')

@section('title', 'Masuk Akun - CampEase')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Selamat Datang Kembali!</h2>
    <p class="text-xs text-gray-500 mt-1">Masuk untuk mengelola sewa alat atau reservasi kavling.</p>
</div>

<form action="{{ route('login') }}" method="POST" class="space-y-4">
    @csrf

    <div>
        <label for="email" class="block text-xs font-bold text-gray-800 mb-1.5">Email atau No. WhatsApp</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                <i class="fa-regular fa-envelope text-xs"></i>
            </div>
            <input type="text" name="email" id="email" value="{{ old('email') }}" required autofocus
                class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-gray-50/70 border border-gray-200 focus:bg-white focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15 text-sm transition outline-hidden placeholder:text-gray-400"
                placeholder="contoh: user@gmail.com atau 08123456789">
        </div>
        @error('email')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password" class="block text-xs font-bold text-gray-800 mb-1.5">Kata Sandi</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                <i class="fa-solid fa-lock text-xs"></i>
            </div>
            <input type="password" name="password" id="password" required
                class="w-full pl-10 pr-10 py-2.5 rounded-xl bg-gray-50/70 border border-gray-200 focus:bg-white focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15 text-sm transition outline-hidden placeholder:text-gray-400"
                placeholder="Masukkan kata sandi...">
            <button type="button" onclick="toggleLoginPassword()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600 cursor-pointer">
                <i class="fa-regular fa-eye text-xs" id="login-pwd-icon"></i>
            </button>
        </div>
        @error('password')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center justify-between pt-0.5">
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="remember" class="w-4 h-4 rounded-sm border-gray-300 text-[#2D6A4F] focus:ring-[#2D6A4F]" checked>
            <span class="text-xs text-gray-600">Ingat saya</span>
        </label>
        <button type="button" onclick="openForgotPasswordModal()" class="text-xs font-bold text-[#1B4332] hover:underline cursor-pointer">
            Lupa kata sandi?
        </button>
    </div>

    <button type="submit" class="w-full py-3 px-4 rounded-xl text-sm font-bold text-white bg-[#2D6A4F] hover:bg-[#1B4332] shadow-md transition duration-200 cursor-pointer mt-2">
        Masuk ke Akun
    </button>
</form>

<!-- Modal Lupa Kata Sandi -->
<div id="forgot-password-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-xs p-4" onclick="if(event.target === this) closeForgotPasswordModal()">
    <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl border border-gray-100">
        <div class="flex items-center justify-between pb-3 border-b border-gray-100">
            <h3 class="text-sm font-extrabold text-gray-900">Bantuan Reset Kata Sandi</h3>
            <button type="button" onclick="closeForgotPasswordModal()" class="text-gray-400 hover:text-gray-600 cursor-pointer">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <p class="text-xs text-gray-600 mt-3 leading-relaxed">
            Untuk keamanan akun, silakan hubungi tim dukungan CampEase melalui WhatsApp atau halaman kontak untuk melakukan reset kata sandi Anda.
        </p>
        <div class="mt-5 flex flex-col gap-2">
            <a href="https://wa.me/6281234567890?text=Halo%20Admin%20CampEase%2C%20saya%20butuh%20bantuan%20reset%20kata%20sandi%20akun." target="_blank" rel="noopener noreferrer"
               class="w-full py-2.5 px-4 rounded-xl bg-[#2D6A4F] hover:bg-[#1B4332] text-white text-xs font-bold text-center transition flex items-center justify-center gap-2">
                <i class="fa-brands fa-whatsapp text-sm"></i>
                <span>Hubungi Admin via WhatsApp</span>
            </a>
            <a href="{{ route('guest.home') }}#kontak"
               class="w-full py-2.5 px-4 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold text-center transition">
                Lihat Informasi Kontak
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleLoginPassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('login-pwd-icon');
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

    function openForgotPasswordModal() {
        document.getElementById('forgot-password-modal').classList.remove('hidden');
    }

    function closeForgotPasswordModal() {
        document.getElementById('forgot-password-modal').classList.add('hidden');
    }
</script>
@endpush
@endsection
