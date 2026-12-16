@extends('layouts.admin')

@section('title', 'Tambah Akomodasi - Admin CampEase')
@section('page_title', 'Tambah Unit Glamping / Camping Baru')
@section('page_subtitle', 'Lengkapi spesifikasi unit, harga per malam, fasilitas dan kuota unit')

@section('content')
<div class="max-w-4xl bg-white p-8 rounded-3xl border border-gray-100 shadow-xs">
    <div class="mb-6 pb-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="text-base font-bold text-gray-900">Form Unit Akomodasi Baru</h3>
        <a href="{{ route('admin.accommodations.index') }}" class="text-xs font-bold text-[#234B36] hover:underline flex items-center gap-1">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
    </div>

    <form action="{{ route('admin.accommodations.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <!-- Nama -->
            <div class="sm:col-span-2">
                <label for="name" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Nama Akomodasi <span class="text-rose-500">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="Contoh: Sunset Deluxe Safari Glamping"
                       class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
            </div>

            <!-- Kategori -->
            <div>
                <label for="category_id" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Kategori Akomodasi <span class="text-rose-500">*</span></label>
                <select name="category_id" id="category_id" required class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 bg-gray-50">
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Lokasi Kawasan -->
            <div>
                <label for="location_id" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Kawasan Lokasi <span class="text-rose-500">*</span></label>
                <select name="location_id" id="location_id" required class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 bg-gray-50">
                    <option value="">Pilih Kawasan Lokasi</option>
                    @foreach($locations as $loc)
                        <option value="{{ $loc->id }}" {{ old('location_id') == $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Kapasitas -->
            <div>
                <label for="capacity" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Kapasitas Maksimum (Orang) <span class="text-rose-500">*</span></label>
                <input type="number" min="1" name="capacity" id="capacity" value="{{ old('capacity', 2) }}" required
                       class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
            </div>

            <!-- Harga Per Malam -->
            <div>
                <label for="price_per_night" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Tarif Sewa Per Malam (Rp) <span class="text-rose-500">*</span></label>
                <input type="number" min="0" step="1000" name="price_per_night" id="price_per_night" value="{{ old('price_per_night', 500000) }}" required
                       class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
            </div>

            <!-- Stok / Kuota -->
            <div>
                <label for="stock" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Jumlah Unit Tersedia (Stok) <span class="text-rose-500">*</span></label>
                <input type="number" min="1" name="stock" id="stock" value="{{ old('stock', 3) }}" required
                       class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Status Operasional <span class="text-rose-500">*</span></label>
                <select name="status" id="status" class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 bg-gray-50">
                    <option value="available" {{ old('status') === 'available' ? 'selected' : '' }}>Tersedia (Available)</option>
                    <option value="maintenance" {{ old('status') === 'maintenance' ? 'selected' : '' }}>Perawatan (Maintenance)</option>
                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Nonaktif (Inactive)</option>
                </select>
            </div>

            <!-- Checkin / Checkout Time -->
            <div>
                <label for="check_in_time" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Jam Check-in Standar</label>
                <input type="text" name="check_in_time" id="check_in_time" value="{{ old('check_in_time', '14:00') }}" required placeholder="14:00"
                       class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 bg-gray-50">
            </div>
            <div>
                <label for="check_out_time" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Jam Check-out Standar</label>
                <input type="text" name="check_out_time" id="check_out_time" value="{{ old('check_out_time', '12:00') }}" required placeholder="12:00"
                       class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 bg-gray-50">
            </div>

            <!-- Deskripsi -->
            <div class="sm:col-span-2">
                <label for="description" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Deskripsi Lengkap Unit</label>
                <textarea name="description" id="description" rows="3" placeholder="Jelaskan kenyamanan, pemandangan, kasur, luas tenda/kabin..."
                          class="w-full py-2 px-3 rounded-xl border border-gray-200 text-xs text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">{{ old('description') }}</textarea>
            </div>

            <!-- Peraturan -->
            <div class="sm:col-span-2">
                <label for="rules" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Peraturan Menginap (Rules)</label>
                <textarea name="rules" id="rules" rows="2" placeholder="Ketentuan merokok, jam hening malam, api unggun, hewan peliharaan..."
                          class="w-full py-2 px-3 rounded-xl border border-gray-200 text-xs text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">{{ old('rules') }}</textarea>
            </div>

            <!-- Gambar URL / File -->
            <div class="sm:col-span-2">
                <label for="main_image" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">URL Foto Utama</label>
                <input type="url" name="main_image" id="main_image" value="{{ old('main_image') }}" placeholder="https://images.unsplash.com/..."
                       class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
            </div>
            <div class="sm:col-span-2">
                <label for="image_file" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Atau Upload Gambar Utama dari File</label>
                <input type="file" name="image_file" id="image_file" accept="image/*"
                       class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#EBF3EE] file:text-[#234B36]">
            </div>
        </div>

        <!-- Fasilitas Checkboxes -->
        <div class="pt-4 border-t border-gray-100">
            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-3">Pilih Fasilitas yang Termasuk</label>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                @foreach($facilities as $f)
                    <label class="p-3 bg-gray-50 hover:bg-[#EBF3EE] rounded-xl border border-gray-200 cursor-pointer flex items-center gap-2.5 text-xs text-gray-700 transition">
                        <input type="checkbox" name="facilities[]" value="{{ $f->id }}"
                               class="rounded-sm text-[#234B36] focus:ring-[#234B36]">
                        <span>{{ $f->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="pt-4 border-t border-gray-100 flex justify-end gap-3">
            <a href="{{ route('admin.accommodations.index') }}" class="py-2.5 px-5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-gray-50">
                Batal
            </a>
            <button type="submit" class="py-2.5 px-6 rounded-xl bg-[#234B36] hover:bg-[#163A2B] text-white text-xs font-bold transition shadow-sm">
                Simpan Akomodasi
            </button>
        </div>
    </form>
</div>
@endsection
