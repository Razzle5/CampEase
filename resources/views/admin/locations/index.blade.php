@extends('layouts.admin')

@section('title', 'Manajemen Lokasi - Admin CampEase')
@section('page_title', 'Manajemen Kawasan Lokasi')
@section('page_subtitle', 'Kelola destinasi perbukitan, koordinat, dan status kawasan perkemahan')

@section('content')
<div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form action="{{ route('admin.locations.index') }}" method="GET" class="flex items-center gap-3 flex-1">
            <div class="relative w-full sm:w-72">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama kawasan atau alamat..."
                       class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-gray-200 focus:border-[#234B36] outline-hidden bg-gray-50/50">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-xs text-gray-400"></i>
            </div>
            <button type="submit" class="py-2 px-4 rounded-xl bg-[#234B36] text-white text-xs font-bold hover:bg-[#163A2B] transition">
                Cari
            </button>
            @if(request('q'))
                <a href="{{ route('admin.locations.index') }}" class="text-xs text-rose-600 hover:underline">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.locations.create') }}" class="py-2.5 px-4 rounded-xl bg-[#234B36] hover:bg-[#163A2B] text-white text-xs font-bold transition flex items-center gap-2 shrink-0">
            <i class="fa-solid fa-plus text-xs"></i>
            <span>Tambah Lokasi Baru</span>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50/70 text-gray-500 font-bold uppercase text-[10px] border-b border-gray-100">
                <tr>
                    <th class="py-3 px-6">Foto</th>
                    <th class="py-3 px-6">Nama Kawasan</th>
                    <th class="py-3 px-6">Alamat Lengkap</th>
                    <th class="py-3 px-6">Jumlah Akomodasi</th>
                    <th class="py-3 px-6">Status</th>
                    <th class="py-3 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($locations as $loc)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="py-4 px-6">
                            <img src="{{ $loc->main_image }}" alt="{{ $loc->name }}" class="w-14 h-14 rounded-xl object-cover bg-gray-100">
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-bold text-gray-900 block">{{ $loc->name }}</span>
                            <span class="text-[10px] text-gray-400">Slug: {{ $loc->slug }}</span>
                        </td>
                        <td class="py-4 px-6 text-gray-600 max-w-xs truncate">
                            {{ $loc->address }}
                        </td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 text-[10px] font-bold border border-emerald-100">
                                {{ $loc->accommodations_count }} Spot
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $loc->status === 'active' ? 'bg-emerald-100 text-emerald-800 border-emerald-200' : 'bg-gray-100 text-gray-800 border-gray-200' }}">
                                {{ $loc->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right space-x-1">
                            <a href="{{ route('admin.locations.edit', $loc->id) }}" class="p-2 rounded-lg bg-gray-100 hover:bg-[#234B36] hover:text-white text-gray-700 transition inline-block" title="Edit">
                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                            </a>
                            <form action="{{ route('admin.locations.destroy', $loc->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kawasan ini? Seluruh akomodasi di dalamnya juga akan terhapus.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 rounded-lg bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-600 transition" title="Hapus">
                                    <i class="fa-solid fa-trash text-xs"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-gray-400 text-xs">Belum ada data lokasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6 border-t border-gray-100">
        {{ $locations->links() }}
    </div>
</div>
@endsection
