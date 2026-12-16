@extends('layouts.admin')

@section('title', 'Tambah Lokasi Kawasan - Admin CampEase')
@section('page_title', 'Tambah Kawasan Perkemahan Baru')
@section('page_subtitle', 'Masukkan informasi kawasan wisata alam, alamat dan koordinat peta')

@section('content')
<div class="max-w-3xl bg-white p-8 rounded-3xl border border-gray-100 shadow-xs">
    <div class="mb-6 pb-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="text-base font-bold text-gray-900">Form Kawasan Baru</h3>
        <a href="{{ route('admin.locations.index') }}" class="text-xs font-bold text-[#234B36] hover:underline flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    <form action="{{ route('admin.locations.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="sm:col-span-2">
                <label for="name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Nama Kawasan <span class="text-rose-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="Contoh: Bukit Bintang Highland"
                       class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
            </div>

            <div class="sm:col-span-2">
                <label for="address" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Alamat Lengkap <span class="text-rose-500">*</span></label>
                <textarea name="address" id="address" rows="2" required placeholder="Jalan, Desa, Kecamatan, Kabupaten/Kota..."
                          class="w-full py-2 px-3 rounded-xl border border-gray-200 text-xs text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">{{ old('address') }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label for="description" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Deskripsi Kawasan</label>
                <textarea name="description" id="description" rows="3" placeholder="Keindahan alam, ketinggian mdpl, daya tarik utama..."
                          class="w-full py-2 px-3 rounded-xl border border-gray-200 text-xs text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">{{ old('description') }}</textarea>
            </div>

            <div>
                <label for="latitude" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Latitude (Koordinat)</label>
                <input type="number" step="any" name="latitude" id="latitude" value="{{ old('latitude') }}" placeholder="-6.812345"
                       class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
            </div>

            <div>
                <label for="longitude" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Longitude (Koordinat)</label>
                <input type="number" step="any" name="longitude" id="longitude" value="{{ old('longitude') }}" placeholder="107.612345"
                       class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
            </div>

            <div class="sm:col-span-2">
                <label for="main_image" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">URL Foto Utama</label>
                <input type="url" name="main_image" id="main_image" value="{{ old('main_image') }}" placeholder="https://images.unsplash.com/..."
                       class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
            </div>

            <div class="sm:col-span-2">
                <label for="image_file" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Atau Upload Gambar dari Perangkat</label>
                <input type="file" name="image_file" id="image_file" accept="image/*"
                       class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#EBF3EE] file:text-[#234B36]">
            </div>

            <div>
                <label for="status" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Status Kawasan</label>
                <select name="status" id="status" class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 bg-gray-50">
                    <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
        </div>

        <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('admin.locations.index') }}" class="py-2.5 px-5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-gray-50">
                Batal
            </a>
            <button type="submit" class="py-2.5 px-6 rounded-xl bg-[#234B36] hover:bg-[#163A2B] text-white text-xs font-bold transition shadow-sm">
                Simpan Kawasan
            </button>
        </div>
    </form>
</div>
@endsection
