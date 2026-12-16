@extends('layouts.admin')

@section('title', 'Manajemen Akomodasi - Admin CampEase')
@section('page_title', 'Manajemen Unit Glamping & Camping')
@section('page_subtitle', 'Kelola daftar unit tenda, kabin, kapasitas, harga dan stok ketersediaan')

@section('content')
<div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
    <!-- Top Filter & Search -->
    <div class="p-6 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <form action="{{ route('admin.accommodations.index') }}" method="GET" class="flex flex-wrap items-center gap-3 flex-1">
            <div class="relative w-full sm:w-60">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama akomodasi..."
                       class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-gray-200 focus:border-[#234B36] outline-hidden bg-gray-50/50">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-xs text-gray-400"></i>
            </div>

            <select name="category_id" onchange="this.form.submit()" class="py-2 px-3 text-xs rounded-xl border border-gray-200 text-gray-700 bg-gray-50/50 outline-hidden font-semibold">
                <option value="">Semua Kategori</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>

            <select name="location_id" onchange="this.form.submit()" class="py-2 px-3 text-xs rounded-xl border border-gray-200 text-gray-700 bg-gray-50/50 outline-hidden font-semibold">
                <option value="">Semua Lokasi</option>
                @foreach($locations as $l)
                    <option value="{{ $l->id }}" {{ request('location_id') == $l->id ? 'selected' : '' }}>{{ $l->name }}</option>
                @endforeach
            </select>

            <button type="submit" class="py-2 px-4 rounded-xl bg-[#234B36] text-white text-xs font-bold hover:bg-[#163A2B] transition">
                Cari
            </button>

            @if(request()->hasAny(['q', 'category_id', 'location_id']))
                <a href="{{ route('admin.accommodations.index') }}" class="text-xs text-rose-600 hover:underline">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.accommodations.create') }}" class="py-2.5 px-4 rounded-xl bg-[#234B36] hover:bg-[#163A2B] text-white text-xs font-bold transition flex items-center gap-2 shrink-0">
            <i class="fa-solid fa-plus text-xs"></i>
            <span>Tambah Akomodasi</span>
        </a>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50/70 text-gray-500 font-bold uppercase text-[10px] border-b border-gray-100">
                <tr>
                    <th class="py-3 px-6">Foto</th>
                    <th class="py-3 px-6">Nama Akomodasi</th>
                    <th class="py-3 px-6">Kategori & Lokasi</th>
                    <th class="py-3 px-6">Kapasitas</th>
                    <th class="py-3 px-6">Tarif / Malam</th>
                    <th class="py-3 px-6">Stok Kuota</th>
                    <th class="py-3 px-6">Status</th>
                    <th class="py-3 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($accommodations as $acc)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="py-4 px-6">
                            <img src="{{ $acc->main_image }}" alt="{{ $acc->name }}" class="w-14 h-14 rounded-xl object-cover bg-gray-100">
                        </td>
                        <td class="py-4 px-6">
                            <span class="font-bold text-gray-900 block">{{ $acc->name }}</span>
                            <span class="text-[10px] text-gray-400">Rating: ⭐ {{ $acc->average_rating }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="px-2 py-0.5 rounded-md bg-[#EBF3EE] text-[#234B36] text-[10px] font-bold block w-fit mb-1">
                                {{ $acc->category->name }}
                            </span>
                            <span class="text-[11px] text-gray-500 block truncate max-w-xs">{{ $acc->location->name }}</span>
                        </td>
                        <td class="py-4 px-6 font-semibold text-gray-800">
                            {{ $acc->capacity }} Orang
                        </td>
                        <td class="py-4 px-6 font-black text-[#234B36]">
                            Rp {{ number_format($acc->price_per_night, 0, ',', '.') }}
                        </td>
                        <td class="py-4 px-6 font-bold text-gray-800">
                            {{ $acc->stock }} Unit
                        </td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $acc->status === 'available' ? 'bg-emerald-100 text-emerald-800 border-emerald-200' : ($acc->status === 'maintenance' ? 'bg-amber-100 text-amber-800 border-amber-200' : 'bg-rose-100 text-rose-800 border-rose-200') }}">
                                {{ ucfirst($acc->status) }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-right space-x-1">
                            <a href="{{ route('guest.accommodation.show', $acc->slug) }}" target="_blank" class="p-2 rounded-lg bg-gray-100 hover:bg-[#234B36] hover:text-white text-gray-700 transition inline-block" title="Pratinjau Halaman">
                                <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                            </a>
                            <a href="{{ route('admin.accommodations.edit', $acc->id) }}" class="p-2 rounded-lg bg-gray-100 hover:bg-[#234B36] hover:text-white text-gray-700 transition inline-block" title="Edit">
                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                            </a>
                            <form action="{{ route('admin.accommodations.destroy', $acc->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus akomodasi {{ $acc->name }}?')">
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
                        <td colspan="8" class="py-10 text-center text-gray-400 text-xs">Belum ada unit akomodasi terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6 border-t border-gray-100">
        {{ $accommodations->links() }}
    </div>
</div>
@endsection
