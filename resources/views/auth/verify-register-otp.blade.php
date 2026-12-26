@extends('layouts.guest')

@section('title', 'Verifikasi Email Pendaftaran - CampEase')

@section('content')
<div class="mb-5">
    <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Verifikasi Email Anda</h2>
    <p class="text-xs text-gray-600 mt-1">
        Kami telah mengirimkan kode verifikasi 6 digit ke
        <strong class="text-gray-900">{{ $state['masked_email'] }}</strong>.
        Masukkan kode tersebut untuk memastikan email Anda aktif.
    </p>
</div>

<form action="{{ route('register.verify') }}" method="POST" class="space-y-4">
    @csrf

    <div>
        <label for="otp" class="block text-xs font-bold text-gray-800 mb-1.5">Kode Verifikasi Email (6 Digit)</label>
        <input type="text" name="otp" id="otp" maxlength="6" inputmode="numeric" pattern="[0-9]{6}" required autofocus
            class="w-full py-3 px-4 rounded-xl bg-gray-50/70 border border-gray-200 focus:bg-white focus:border-[#2D6A4F] focus:ring-2 focus:ring-[#2D6A4F]/15 text-center font-mono text-lg font-extrabold tracking-[0.4em] transition outline-hidden placeholder:text-gray-400 placeholder:tracking-normal placeholder:text-sm"
            placeholder="000000">
        @error('otp')
            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
        @enderror
    </div>

    <p class="text-[11px] text-gray-600">
        Kode berlaku selama 10 menit. Periksa folder Spam atau Promosi jika email belum muncul di kotak masuk.
    </p>

    <button type="submit" class="w-full min-h-[44px] py-3 px-4 rounded-xl text-sm font-bold text-white bg-[#2D6A4F] hover:bg-[#1B4332] shadow-md transition duration-200 cursor-pointer">
        Verifikasi &amp; Aktifkan Akun
    </button>
</form>

<div class="mt-5 pt-4 border-t border-gray-100 flex items-center justify-between gap-3 text-xs">
    <a href="{{ route('register') }}" class="font-semibold text-gray-600 hover:text-gray-900 min-h-[44px] inline-flex items-center">
        &larr; Ubah Data / Email
    </a>

    <form action="{{ route('register.resend-otp') }}" method="POST" class="inline">
        @csrf
        <button type="submit" class="font-bold text-[#1B4332] hover:underline cursor-pointer min-h-[44px] inline-flex items-center">
            Kirim Ulang Kode
        </button>
    </form>
</div>
@endsection
