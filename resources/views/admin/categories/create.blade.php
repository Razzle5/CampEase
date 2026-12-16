@extends('layouts.admin')

@section('title', 'Tambah Kategori - Admin CampEase')
@section('page_title', 'Tambah Kategori Akomodasi')
@section('page_subtitle', 'Tambahkan klasifikasi jenis akomodasi camping / glamping baru')

@section('content')
<div class="max-w-2xl bg-white p-8 rounded-3xl border border-gray-100 shadow-xs">
    <div class="mb-6 pb-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="text-base font-bold text-gray-900">Form Kategori Baru</h3>
        <a href="{{ route('admin.categories.index') }}" class="text-xs font-bold text-[#234B36] hover:underline flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Nama Kategori <span class="text-rose-500">*</span></label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="Contoh: Geodesic Dome Glamping"
                   class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
        </div>

        <div>
            <label for="icon" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Class Icon FontAwesome</label>
            <input type="text" name="icon" id="icon" value="{{ old('icon', 'fa-campground') }}" placeholder="fa-campground, fa-hotel, fa-house-chimney..."
                   class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
        </div>

        <div>
            <label for="description" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Deskripsi Kategori</label>
            <textarea name="description" id="description" rows="3" placeholder="Penjelasan singkat mengenai karakteristik tipe akomodasi ini..."
                      class="w-full py-2 px-3 rounded-xl border border-gray-200 text-xs text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">{{ old('description') }}</textarea>
        </div>

        <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('admin.categories.index') }}" class="py-2.5 px-5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-gray-50">
                Batal
            </a>
            <button type="submit" class="py-2.5 px-6 rounded-xl bg-[#234B36] hover:bg-[#163A2B] text-white text-xs font-bold transition shadow-sm">
                Simpan Kategori
            </button>
        </div>
    </form>
</div>
@endsection
