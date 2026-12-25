@extends('layouts.guest')

@section('title', 'Verifikasi OTP & Sandi Baru - CampEase')

@section('content')
<div class="mb-5">
    <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Verifikasi Kode OTP</h2>
    <p class="text-xs text-gray-500 mt-1">
        Masukkan kode 6 digit yang dikirim ke
        <strong class="text-gray-800">{{ $state['masked_target'] }}</strong>
        ({{ $state['channel'] === 'whatsapp' ? 'WhatsApp' : 'Email' }}).
    </p>
</div>

<form action="{{ route('password.reset-otp') }}" method="POST" class="space-y-4">
    @csrf

    <div>
        <label for="otp" class="block text-xs font-bold text-gray-800 mb-1.5">Kode OTP (6 Digit)</label>
        <input type="text" name="otp" id="otp" maxlength="6" inputmode="numeric" pattern="[0-9]{6}" required autofocus
            class="w-full py-2.5 px-4 rounded-xl bg-gray-50/70 border border-gray-200 focus:bg-white focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15 text-center font-mono text-lg font-extrabold tracking-[0.4em] transition outline-hidden placeholder:text-gray-400 placeholder:tracking-normal placeholder:text-sm"
            placeholder="000000">
        @error('otp')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password" class="block text-xs font-bold text-gray-800 mb-1.5">Kata Sandi Baru</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                <i class="fa-solid fa-lock text-xs"></i>
            </div>
            <input type="password" name="password" id="password" required
                class="w-full pl-10 pr-10 py-2.5 rounded-xl bg-gray-50/70 border border-gray-200 focus:bg-white focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15 text-sm transition outline-hidden placeholder:text-gray-400"
                placeholder="Minimal 6 karakter">
            <button type="button" onclick="toggleResetPassword('password', 'reset-pwd-icon')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600 cursor-pointer">
                <i class="fa-regular fa-eye text-xs" id="reset-pwd-icon"></i>
            </button>
        </div>
        @error('password')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="password_confirmation" class="block text-xs font-bold text-gray-800 mb-1.5">Konfirmasi Kata Sandi Baru</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                <i class="fa-solid fa-lock text-xs"></i>
            </div>
            <input type="password" name="password_confirmation" id="password_confirmation" required
                class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-gray-50/70 border border-gray-200 focus:bg-white focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15 text-sm transition outline-hidden placeholder:text-gray-400"
                placeholder="Ulangi kata sandi baru...">
        </div>
    </div>

    <button type="submit" class="w-full py-3 px-4 rounded-xl text-sm font-bold text-white bg-[#2D6A4F] hover:bg-[#1B4332] shadow-md transition duration-200 cursor-pointer">
        Simpan Kata Sandi Baru
    </button>
</form>

<div class="mt-4 flex items-center justify-between text-xs">
    <a href="{{ route('password.request') }}" class="font-semibold text-gray-500 hover:text-gray-800">
        &larr; Ganti Email / Nomor
    </a>
    <form action="{{ route('password.send-otp') }}" method="POST" class="inline">
        @csrf
        <input type="hidden" name="identifier" value="{{ $state['identifier'] }}">
        <input type="hidden" name="channel" value="{{ $state['channel'] }}">
        <button type="submit" class="font-bold text-[#1B4332] hover:underline cursor-pointer">
            Kirim Ulang OTP
        </button>
    </form>
</div>

@push('scripts')
<script>
    function toggleResetPassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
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
</script>
@endpush
@endsection
