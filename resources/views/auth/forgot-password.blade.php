@extends('layouts.guest')

@section('title', 'Lupa Kata Sandi - CampEase')

@section('content')
<div class="mb-5">
    <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Lupa Kata Sandi?</h2>
    <p class="text-xs text-gray-500 mt-1">Masukkan Email atau No. WhatsApp terdaftar, lalu pilih jalur pengiriman kode OTP 6 digit.</p>
</div>

<form action="{{ route('password.send-otp') }}" method="POST" class="space-y-4">
    @csrf

    <div>
        <label for="identifier" class="block text-xs font-bold text-gray-800 mb-1.5">Email atau No. WhatsApp</label>
        <div class="relative">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                <i class="fa-regular fa-user text-xs"></i>
            </div>
            <input type="text" name="identifier" id="identifier" value="{{ old('identifier') }}" required autofocus
                class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-gray-50/70 border border-gray-200 focus:bg-white focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15 text-sm transition outline-hidden placeholder:text-gray-400"
                placeholder="contoh: user@gmail.com atau 08123456789">
        </div>
        @error('identifier')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-xs font-bold text-gray-800 mb-1.5">Kirim Kode OTP Lewat</label>
        <div class="grid grid-cols-2 gap-2.5">
            <label class="otp-channel-opt flex items-center gap-2.5 p-3 rounded-xl border-2 border-[#2D6A4F] bg-[#F2FBF4] cursor-pointer transition">
                <input type="radio" name="channel" value="whatsapp" {{ old('channel', 'whatsapp') === 'whatsapp' ? 'checked' : '' }} class="text-[#2D6A4F] focus:ring-[#2D6A4F]">
                <div>
                    <span class="text-xs font-bold text-gray-900 flex items-center gap-1.5">
                        <i class="fa-brands fa-whatsapp text-emerald-600 text-sm"></i>
                        WhatsApp
                    </span>
                    <span class="text-[10px] text-gray-500 block">Meta Cloud API</span>
                </div>
            </label>

            <label class="otp-channel-opt flex items-center gap-2.5 p-3 rounded-xl border border-gray-200 hover:border-gray-300 cursor-pointer transition">
                <input type="radio" name="channel" value="email" {{ old('channel') === 'email' ? 'checked' : '' }} class="text-[#2D6A4F] focus:ring-[#2D6A4F]">
                <div>
                    <span class="text-xs font-bold text-gray-900 flex items-center gap-1.5">
                        <i class="fa-regular fa-envelope text-blue-600 text-xs"></i>
                        Email
                    </span>
                    <span class="text-[10px] text-gray-500 block">Inbox SMTP</span>
                </div>
            </label>
        </div>
        @error('channel')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="w-full py-3 px-4 rounded-xl text-sm font-bold text-white bg-[#2D6A4F] hover:bg-[#1B4332] shadow-md transition duration-200 cursor-pointer">
        Kirim Kode OTP
    </button>

    <div class="text-center pt-1">
        <a href="{{ route('login') }}" class="text-xs font-semibold text-[#1B4332] hover:underline">
            &larr; Kembali ke Halaman Masuk
        </a>
    </div>
</form>

@push('scripts')
<script>
    function syncChannelStyles() {
        document.querySelectorAll('.otp-channel-opt').forEach(lbl => {
            const radio = lbl.querySelector('input[type="radio"]');
            if (radio.checked) {
                lbl.classList.remove('border', 'border-gray-200');
                lbl.classList.add('border-2', 'border-[#2D6A4F]', 'bg-[#F2FBF4]');
            } else {
                lbl.classList.remove('border-2', 'border-[#2D6A4F]', 'bg-[#F2FBF4]');
                lbl.classList.add('border', 'border-gray-200');
            }
        });
    }

    document.querySelectorAll('.otp-channel-opt input[type="radio"]').forEach(r => {
        r.addEventListener('change', syncChannelStyles);
    });
    syncChannelStyles();
</script>
@endpush
@endsection
