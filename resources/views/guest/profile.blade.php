@extends('layouts.app')

@section('title', 'Profil Akun Saya - CampEase')

@section('content')
<div class="bg-[#163A2B] text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold uppercase tracking-wider text-[#D9C9A7]">Pengaturan Akun</span>
        <h1 class="text-2xl sm:text-3xl font-black font-serif mt-1">Profil Pengguna</h1>
        <p class="text-xs text-emerald-100/80 mt-1">Perbarui data kontak pribadi dan amankan kata sandi akun Anda.</p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-8">
    <!-- User Info Card -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-xs">
        <div class="flex items-center gap-4 pb-6 border-b border-gray-100 mb-6">
            <div class="w-16 h-16 rounded-2xl bg-[#234B36] text-[#D9C9A7] flex items-center justify-center font-bold text-xl uppercase shadow-md">
                {{ substr($user->name, 0, 2) }}
            </div>
            <div>
                <h2 class="text-lg font-bold text-gray-900">{{ $user->name }}</h2>
                <p class="text-xs text-gray-500">{{ $user->email }} &bull; Role: <span class="uppercase font-semibold text-emerald-700">{{ $user->role }}</span></p>
                <span class="inline-block mt-1 text-[10px] font-bold text-emerald-800 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                    Akun Aktif
                </span>
            </div>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Nama Lengkap</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                           class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
                    @error('name')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Alamat Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                           class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
                    @error('email')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Nomor WhatsApp / HP</label>
                    <input type="tel" name="phone" id="phone" value="{{ old('phone', $user->phone) }}" required
                           class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
                    @error('phone')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="address" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Kota Asal / Alamat</label>
                    <input type="text" name="address" id="address" value="{{ old('address', $user->address) }}"
                           class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
                    @error('address')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-3 flex justify-end">
                <button type="submit" class="py-2.5 px-6 rounded-xl bg-[#234B36] hover:bg-[#163A2B] text-white text-xs font-bold transition shadow-sm flex items-center gap-2">
                    <i class="fa-solid fa-floppy-disk text-xs"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Password Change Card -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-100 shadow-xs">
        <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 flex items-center gap-2">
            <i class="fa-solid fa-key text-[#234B36]"></i>
            <span>Ganti Kata Sandi</span>
        </h3>

        <form action="{{ route('profile.password') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="current_password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Password Saat Ini</label>
                    <input type="password" name="current_password" id="current_password" required
                           class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
                    @error('current_password')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Password Baru</label>
                    <input type="password" name="password" id="password" required
                           class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
                    @error('password')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Ulangi Password Baru</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required
                           class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
                </div>
            </div>

            <div class="pt-3 flex justify-end">
                <button type="submit" class="py-2.5 px-6 rounded-xl bg-gray-800 hover:bg-black text-white text-xs font-bold transition shadow-sm flex items-center gap-2">
                    <i class="fa-solid fa-lock text-xs"></i>
                    <span>Perbarui Password</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
