@extends('layouts.admin')

@section('title', 'Edit Fasilitas - ' . $facility->name)
@section('page_title', 'Edit Fasilitas')
@section('page_subtitle', 'Perbarui data fasilitas: ' . $facility->name)

@section('content')
<div class="max-w-2xl bg-white p-8 rounded-3xl border border-gray-100 shadow-xs">
    <div class="mb-6 pb-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="text-base font-bold text-gray-900">Edit Fasilitas: {{ $facility->name }}</h3>
        <a href="{{ route('admin.facilities.index') }}" class="text-xs font-bold text-[#234B36] hover:underline flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    <form action="{{ route('admin.facilities.update', $facility->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Nama Fasilitas <span class="text-rose-500">*</span></label>
            <input type="text" name="name" id="name" value="{{ old('name', $facility->name) }}" required
                   class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
        </div>

        <div>
            <label for="icon" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Class Icon FontAwesome</label>
            <input type="text" name="icon" id="icon" value="{{ old('icon', $facility->icon) }}"
                   class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
        </div>

        <div>
            <label for="description" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Deskripsi Singkat</label>
            <textarea name="description" id="description" rows="3"
                      class="w-full py-2 px-3 rounded-xl border border-gray-200 text-xs text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">{{ old('description', $facility->description) }}</textarea>
        </div>

        <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('admin.facilities.index') }}" class="py-2.5 px-5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-gray-50">
                Batal
            </a>
            <button type="submit" class="py-2.5 px-6 rounded-xl bg-[#234B36] hover:bg-[#163A2B] text-white text-xs font-bold transition shadow-sm">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
