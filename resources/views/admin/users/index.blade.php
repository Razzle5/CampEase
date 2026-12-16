@extends('layouts.admin')

@section('title', 'Data Pengunjung - Admin CampEase')
@section('page_title', 'Data Pengunjung / Tamu')
@section('page_subtitle', 'Manajemen akun pengguna dan riwayat transaksi pengunjung CampEase')

@section('content')
<div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
    <!-- Top Filter Bar -->
    <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-wrap items-center gap-3 flex-1">
            <div class="relative w-full sm:w-72">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama pengunjung, email, no HP..."
                       class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-gray-200 focus:border-[#234B36] outline-hidden bg-gray-50/50">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-xs text-gray-400"></i>
            </div>

            <select name="status" onchange="this.form.submit()" class="py-2 px-3 text-xs rounded-xl border border-gray-200 text-gray-700 bg-gray-50/50 outline-hidden font-semibold">
                <option value="">Semua Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
            </select>

            <button type="submit" class="py-2 px-4 rounded-xl bg-[#234B36] text-white text-xs font-bold hover:bg-[#163A2B] transition">
                Cari
            </button>

            @if(request()->hasAny(['q', 'status']))
                <a href="{{ route('admin.users.index') }}" class="text-xs text-rose-600 hover:underline">Reset</a>
            @endif
        </form>

        <span class="text-xs text-gray-500">Total Tamu: <strong>{{ $users->total() }}</strong> akun</span>
    </div>

    <!-- Users Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50/70 text-gray-500 font-bold uppercase text-[10px] border-b border-gray-100">
                <tr>
                    <th class="py-3 px-6">Nama Pengunjung</th>
                    <th class="py-3 px-6">Email & WhatsApp</th>
                    <th class="py-3 px-6">Alamat / Asal</th>
                    <th class="py-3 px-6">Total Reservasi</th>
                    <th class="py-3 px-6">Status Akun</th>
                    <th class="py-3 px-6">Tanggal Bergabung</th>
                    <th class="py-3 px-6 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($users as $u)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="py-4 px-6">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-[#234B36] text-[#D9C9A7] flex items-center justify-center font-bold text-xs uppercase shrink-0">
                                    {{ substr($u->name, 0, 2) }}
                                </div>
                                <span class="font-bold text-gray-900">{{ $u->name }}</span>
                            </div>
                        </td>
                        <td class="py-4 px-6">
                            <span class="text-gray-800 block">{{ $u->email }}</span>
                            <span class="text-[10px] text-gray-400 font-mono">{{ $u->phone ?? '-' }}</span>
                        </td>
                        <td class="py-4 px-6 text-gray-600 max-w-xs truncate">{{ $u->address ?? '-' }}</td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 text-[10px] font-bold border border-emerald-100">
                                {{ $u->bookings_count }} Reservasi
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $u->status === 'active' ? 'bg-emerald-100 text-emerald-800 border-emerald-200' : 'bg-rose-100 text-rose-800 border-rose-200' }}">
                                {{ $u->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-gray-500">{{ $u->created_at->format('d/m/Y') }}</td>
                        <td class="py-4 px-6 text-right space-x-1">
                            <a href="{{ route('admin.users.show', $u->id) }}" class="p-2 rounded-lg bg-gray-100 hover:bg-[#234B36] hover:text-white text-gray-700 transition inline-block" title="Detail Pengunjung">
                                <i class="fa-solid fa-eye text-xs"></i>
                            </a>
                            <form action="{{ route('admin.users.toggle-status', $u->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Ubah status akun pengunjung ini?')">
                                @csrf
                                <button type="submit" class="p-2 rounded-lg {{ $u->status === 'active' ? 'bg-amber-50 text-amber-700 hover:bg-amber-600' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-600' }} hover:text-white transition" title="{{ $u->status === 'active' ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                    <i class="fa-solid {{ $u->status === 'active' ? 'fa-user-slash' : 'fa-user-check' }} text-xs"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center text-gray-400 text-xs">Tidak ada data pengunjung ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6 border-t border-gray-100">
        {{ $users->links() }}
    </div>
</div>
@endsection
