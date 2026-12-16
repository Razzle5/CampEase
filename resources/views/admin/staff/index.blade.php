@extends('layouts.admin')

@section('title', 'Manajemen Akun Petugas - Admin CampEase')
@section('page_title', 'Manajemen Akun Petugas')
@section('page_subtitle', 'Kelola akun petugas operasional lapangan dan hak akses sistem')

@section('content')
<div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form action="{{ route('admin.staff.index') }}" method="GET" class="flex items-center gap-3 flex-1">
            <div class="relative w-full sm:w-72">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama petugas, email, no HP..."
                       class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-gray-200 focus:border-[#234B36] outline-hidden bg-gray-50/50">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-xs text-gray-400"></i>
            </div>
            <button type="submit" class="py-2 px-4 rounded-xl bg-[#234B36] text-white text-xs font-bold hover:bg-[#163A2B] transition">
                Cari
            </button>
            @if(request('q'))
                <a href="{{ route('admin.staff.index') }}" class="text-xs text-rose-600 hover:underline">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.staff.create') }}" class="py-2.5 px-4 rounded-xl bg-[#234B36] hover:bg-[#163A2B] text-white text-xs font-bold transition flex items-center gap-2 shrink-0">
            <i class="fa-solid fa-user-plus text-xs"></i>
            <span>Tambah Petugas Baru</span>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50/70 text-gray-500 font-bold uppercase text-[10px] border-b border-gray-100">
                <tr>
                    <th class="py-3 px-6">Nama Petugas</th>
                    <th class="py-3 px-6">Email</th>
                    <th class="py-3 px-6">WhatsApp / No HP</th>
                    <th class="py-3 px-6">Wilayah Tugas</th>
                    <th class="py-3 px-6">Status Akun</th>
                    <th class="py-3 px-6">Dibuat Pada</th>
                    <th class="py-3 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($staffMembers as $s)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-100 text-blue-800 flex items-center justify-center font-bold text-xs uppercase shrink-0">
                                    {{ substr($s->name, 0, 2) }}
                                </div>
                                <span class="font-bold text-gray-900">{{ $s->name }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-6 text-gray-600">{{ $s->email }}</td>
                        <td class="py-4 px-6 font-mono text-gray-800">{{ $s->phone ?? '-' }}</td>
                        <td class="py-4 px-6 text-gray-600 max-w-xs truncate">{{ $s->address ?? 'Pos Operasional' }}</td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $s->status === 'active' ? 'bg-emerald-100 text-emerald-800 border-emerald-200' : 'bg-rose-100 text-rose-800 border-rose-200' }}">
                                {{ $s->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-gray-500">{{ $s->created_at->format('d/m/Y') }}</td>
                        <td class="py-4 px-6 text-right space-x-1">
                            <a href="{{ route('admin.staff.edit', $s->id) }}" class="p-2 rounded-lg bg-gray-100 hover:bg-[#234B36] hover:text-white text-gray-700 transition inline-block" title="Edit">
                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                            </a>
                            <form action="{{ route('admin.staff.toggle-status', $s->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Ubah status akun petugas ini?')">
                                @csrf
                                <button type="submit" class="p-2 rounded-lg {{ $s->status === 'active' ? 'bg-amber-50 text-amber-700 hover:bg-amber-600' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-600' }} hover:text-white transition" title="Toggle Status">
                                    <i class="fa-solid {{ $s->status === 'active' ? 'fa-user-slash' : 'fa-user-check' }} text-xs"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.staff.destroy', $s->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Hapus akun petugas {{ $s->name }}?')">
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
                        <td colspan="7" class="py-10 text-center text-gray-400 text-xs">Belum ada akun petugas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6 border-t border-gray-100">
        {{ $staffMembers->links() }}
    </div>
</div>
@endsection
