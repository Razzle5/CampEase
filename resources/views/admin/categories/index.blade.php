@extends('layouts.admin')

@section('title', 'Kategori Akomodasi - Admin CampEase')
@section('page_title', 'Kategori Akomodasi')
@section('page_subtitle', 'Kelola klasifikasi tipe akomodasi (Glamping, Cabin, Villa, Camping Ground)')

@section('content')
<div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
        <h3 class="text-base font-bold text-gray-900">Daftar Kategori</h3>
        <a href="{{ route('admin.categories.create') }}" class="py-2.5 px-4 rounded-xl bg-[#234B36] hover:bg-[#163A2B] text-white text-xs font-bold transition flex items-center gap-2">
            <i class="fa-solid fa-plus text-xs"></i>
            <span>Tambah Kategori Baru</span>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50/70 text-gray-500 font-bold uppercase text-[10px] border-b border-gray-100">
                <tr>
                    <th class="py-3 px-6">Icon</th>
                    <th class="py-3 px-6">Nama Kategori</th>
                    <th class="py-3 px-6">Slug</th>
                    <th class="py-3 px-6">Deskripsi</th>
                    <th class="py-3 px-6">Jumlah Unit Terdaftar</th>
                    <th class="py-3 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($categories as $cat)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="py-4 px-6">
                            <div class="w-10 h-10 rounded-xl bg-[#EBF3EE] text-[#234B36] flex items-center justify-center text-lg shadow-inner">
                                <i class="fa-solid {{ $cat->icon ?? 'fa-campground' }}"></i>
                            </div>
                        </td>
                        <td class="py-4 px-6 font-bold text-gray-900">{{ $cat->name }}</td>
                        <td class="py-4 px-6 font-mono text-gray-500 text-[11px]">{{ $cat->slug }}</td>
                        <td class="py-4 px-6 text-gray-600 max-w-sm truncate">{{ $cat->description }}</td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 text-[10px] font-bold border border-emerald-100">
                                {{ $cat->accommodations_count }} Unit
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right space-x-1">
                            <a href="{{ route('admin.categories.edit', $cat->id) }}" class="p-2 rounded-lg bg-gray-100 hover:bg-[#234B36] hover:text-white text-gray-700 transition inline-block">
                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus kategori {{ $cat->name }}?')">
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
                        <td colspan="6" class="py-8 text-center text-gray-400 text-xs">Belum ada kategori akomodasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
