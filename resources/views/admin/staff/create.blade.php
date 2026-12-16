@extends('layouts.admin')

@section('title', 'Tambah Petugas Baru - Admin CampEase')
@section('page_title', 'Tambah Akun Petugas Lapangan')
@section('page_subtitle', 'Buat akun baru untuk petugas operasional reservasi, check-in dan pembayaran')

@section('content')
<div class="max-w-2xl bg-white p-8 rounded-3xl border border-gray-100 shadow-xs">
    <div class="mb-6 pb-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="text-base font-bold text-gray-900">Form Akun Petugas Baru</h3>
        <a href="{{ route('admin.staff.index') }}" class="text-xs font-bold text-[#234B36] hover:underline flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    <form action="{{ route('admin.staff.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Nama Lengkap Petugas <span class="text-rose-500">*</span></label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="Contoh: Rian Prakoso"
                   class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="email" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Alamat Email <span class="text-rose-500">*</span></label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required placeholder="petugas@campease.com"
                       class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
            </div>

            <div>
                <label for="phone" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Nomor WhatsApp / HP <span class="text-rose-500">*</span></label>
                <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" required placeholder="081234567890"
                       class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
            </div>
        </div>

        <div>
            <label for="address" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Pos Kawasan Tugas / Alamat</label>
            <input type="text" name="address" id="address" value="{{ old('address') }}" placeholder="Contoh: Pos Resepsionis Bukit Bintang Highland"
                   class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Kata Sandi (Password) <span class="text-rose-500">*</span></label>
                <input type="password" name="password" id="password" required placeholder="Min. 6 karakter"
                       class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
            </div>

            <div>
                <label for="status" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Status Akun</label>
                <select name="status" id="status" class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 bg-gray-50">
                    <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
        </div>

        <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('admin.staff.index') }}" class="py-2.5 px-5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-gray-50">
                Batal
            </a>
            <button type="submit" class="py-2.5 px-6 rounded-xl bg-[#234B36] hover:bg-[#163A2B] text-white text-xs font-bold transition shadow-sm">
                Simpan Akun Petugas
            </button>
        </div>
    </form>
</div>
@endsection
