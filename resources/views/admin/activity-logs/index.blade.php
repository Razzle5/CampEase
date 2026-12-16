@extends('layouts.admin')

@section('title', 'Riwayat Aktivitas Sistem - Admin CampEase')
@section('page_title', 'Riwayat Aktivitas & Audit Log')
@section('page_subtitle', 'Catatan jejak audit seluruh transaksi, autentikasi dan aksi operasional sistem')

@section('content')
<div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
    <!-- Top Filter Bar -->
    <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form action="{{ route('admin.activity-logs.index') }}" method="GET" class="flex items-center gap-3 flex-1">
            <div class="relative w-full sm:w-80">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari aktivitas, nama pengguna, IP..."
                       class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-gray-200 focus:border-[#234B36] outline-hidden bg-gray-50/50">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-xs text-gray-400"></i>
            </div>
            <button type="submit" class="py-2 px-4 rounded-xl bg-[#234B36] text-white text-xs font-bold hover:bg-[#163A2B] transition">
                Cari
            </button>
            @if(request('q'))
                <a href="{{ route('admin.activity-logs.index') }}" class="text-xs text-rose-600 hover:underline">Reset</a>
            @endif
        </form>

        <span class="text-xs text-gray-500">Total: <strong>{{ $logs->total() }}</strong> catatan log</span>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50/70 text-gray-500 font-bold uppercase text-[10px] border-b border-gray-100">
                <tr>
                    <th class="py-3 px-6">Waktu Kejadian</th>
                    <th class="py-3 px-6">Aktivitas</th>
                    <th class="py-3 px-6">Pengguna Terkait</th>
                    <th class="py-3 px-6">Deskripsi Rinci</th>
                    <th class="py-3 px-6 text-right">Alamat IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($logs as $log)
                    <tr class="hover:bg-gray-50/50 transition">
                        <td class="py-4 px-6 text-gray-500 whitespace-nowrap">
                            <span class="font-bold text-gray-800 block">{{ $log->created_at->format('d/m/Y H:i:s') }}</span>
                            <span class="text-[10px] text-gray-400">{{ $log->created_at->diffForHumans() }}</span>
                        </td>
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-1 rounded-lg bg-[#EBF3EE] text-[#234B36] text-[11px] font-bold border border-emerald-100/60 inline-block">
                                {{ $log->activity }}
                            </span>
                        </td>
                        <td class="py-4 px-6">
                            @if($log->user)
                                <span class="font-bold text-gray-900 block">{{ $log->user->name }}</span>
                                <span class="text-[10px] text-gray-400">{{ $log->user->email }} ({{ $log->user->role }})</span>
                            @else
                                <span class="text-gray-400 italic">Sistem Otomatis / Tamu</span>
                            @endif
                        </td>
                        <td class="py-4 px-6 text-gray-700 leading-relaxed max-w-md">
                            {{ $log->description }}
                        </td>
                        <td class="py-4 px-6 text-right font-mono text-[11px] text-gray-500">
                            {{ $log->ip_address ?? '127.0.0.1' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-gray-400 text-xs">Belum ada riwayat aktivitas yang tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6 border-t border-gray-100">
        {{ $logs->links() }}
    </div>
</div>
@endsection
