@extends('layouts.admin')

@section('title', 'Manajemen Fasilitas - Admin CampEase')
@section('page_title', 'Manajemen Fasilitas Camping')
@section('page_subtitle', 'Kelola daftar fasilitas penunjang perkemahan dan glamping')

@section('content')
<div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
        <h3 class="text-base font-bold text-gray-900">Daftar Fasilitas</h3>
        <a href="{{ route('admin.facilities.create') }}" class="py-2.5 px-4 rounded-xl bg-[#234B36] hover:bg-[#163A2B] text-white text-xs font-bold transition flex items-center gap-2">
            <i class="fa-solid fa-plus text-xs"></i>
            <span>Tambah Fasilitas Baru</span>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50/70 text-gray-500 font-bold uppercase text-[10px] border-b border-gray-100">
                <tr>
                    <th class="py-3 px-6">Icon</th>
                    <th class="py-3 px-6">Nama Fasilitas</th>
                    <th class="py-3 px-6">Deskripsi Singkat</th>
                    <th class="py-3 px-6">Digunakan Pada</th>
                    <th class="py-3 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($facilities as $f)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="py-4 px-6">
                            <div class="w-10 h-10 rounded-xl bg-[#EBF3EE] text-[#234B36] flex items-center justify-center text-lg shadow-inner">
                                <i class="{{ $f->icon ?? 'fa-solid fa-sparkles' }}"></i>
                            </div>
                        </td>
                        <td class="py-4 px-6 font-bold text-gray-900">{{ $f->name }}</td>
                        <td class="py-4 px-6 text-gray-600 max-w-sm truncate">{{ $f->description ?? '-' }}</td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 text-[10px] font-bold border border-emerald-100">
                                {{ $f->accommodations_count }} Akomodasi
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right space-x-1">
                            <a href="{{ route('admin.facilities.edit', $f->id) }}" class="p-2 rounded-lg bg-gray-100 hover:bg-[#234B36] hover:text-white text-gray-700 transition inline-block">
                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                            </a>
                            <form action="{{ route('admin.facilities.destroy', $f->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus fasilitas {{ $f->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 rounded-lg bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-600 transition">
                                    <i class="fa-solid fa-trash text-xs"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-gray-400 text-xs">Belum ada fasilitas yang ditambahkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
