@extends('layouts.admin')

@section('title', 'Laporan Finansial & Analytics - CampEase')
@section('page_title', 'Laporan Finansial & Analytics')

@section('header_badge')
    <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#d1fae5] border border-[#a7f3d0] text-[#047857] text-xs font-bold">
        Live System
    </span>
@endsection

@section('header_actions')
    <a href="{{ route('guest.home') }}" target="_blank" rel="noopener noreferrer"
        class="hidden md:inline-flex items-center gap-2 min-h-[42px] px-4 rounded-[12px] bg-gradient-to-b from-[#f59e0b] to-[#d97706] hover:from-[#d97706] hover:to-[#b45309] text-white text-sm font-bold shadow-xs transition">
        <i class="fa-solid fa-bolt text-xs" aria-hidden="true"></i>
        <span>Simulasi Customer</span>
    </a>
@endsection

@section('content')
    <!-- Card 1: Generator & Filter Laporan Finansial -->
    <section class="bg-white border border-[#eaf0ec] rounded-[24px] p-6 shadow-[0_4px_20px_rgba(10,59,41,0.07)] mb-6">
        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-[#f1f5f9] mb-5">
            <h2 class="text-[18px] font-bold text-[#0f172a] tracking-tight">Generator &amp; Filter Laporan Finansial</h2>
            <div class="flex flex-wrap items-center gap-2.5 print:hidden">
                <button type="button" onclick="window.print()"
                    class="min-h-[38px] px-4 rounded-[10px] bg-[#0f172a] hover:bg-[#1e293b] text-white text-xs font-bold inline-flex items-center gap-2 transition">
                    <i class="fa-solid fa-print" aria-hidden="true"></i>
                    <span>Cetak / Print PDF</span>
                </button>
                <a href="{{ route('admin.reports.export-csv', request()->query()) }}"
                    class="min-h-[38px] px-4 rounded-[10px] bg-[#0f6b4a] hover:bg-[#0b5239] text-white text-xs font-bold inline-flex items-center gap-2 transition">
                    <i class="fa-regular fa-file-excel" aria-hidden="true"></i>
                    <span>Unduh CSV</span>
                </a>
            </div>
        </div>

        <form action="{{ route('admin.reports.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end print:hidden">
            @if($search)
                <input type="hidden" name="q" value="{{ $search }}">
            @endif

            <div>
                <label for="report-period" class="block text-[13px] font-bold text-[#0f172a] mb-1.5">Rentang Periode</label>
                <select id="report-period" name="period"
                    class="w-full h-[44px] px-3.5 rounded-[10px] bg-[#f8fafc] border border-[#e2e8f0] text-sm font-medium text-[#1e293b]">
                    <option value="this_month" {{ $period === 'this_month' ? 'selected' : '' }}>Bulan Ini ({{ now()->isoFormat('MMMM YYYY') }})</option>
                    <option value="7_days" {{ $period === '7_days' ? 'selected' : '' }}>7 Hari Terakhir</option>
                    <option value="last_month" {{ $period === 'last_month' ? 'selected' : '' }}>Bulan Lalu ({{ now()->subMonthNoOverflow()->isoFormat('MMMM YYYY') }})</option>
                    <option value="all_time" {{ $period === 'all_time' ? 'selected' : '' }}>Semua Periode</option>
                </select>
            </div>

            <div>
                <label for="report-type" class="block text-[13px] font-bold text-[#0f172a] mb-1.5">Jenis Laporan</label>
                <select id="report-type" name="type"
                    class="w-full h-[44px] px-3.5 rounded-[10px] bg-[#f8fafc] border border-[#e2e8f0] text-sm font-medium text-[#1e293b]">
                    <option value="all" {{ $reportType === 'all' ? 'selected' : '' }}>Semua Pendapatan &amp; Denda</option>
                    <option value="glamping" {{ $reportType === 'glamping' ? 'selected' : '' }}>Booking Glamping</option>
                    <option value="rental" {{ $reportType === 'rental' ? 'selected' : '' }}>Sewa Alat</option>
                    <option value="fine" {{ $reportType === 'fine' ? 'selected' : '' }}>Penerimaan Denda</option>
                </select>
            </div>

            <button type="submit"
                class="h-[44px] px-5 rounded-[12px] bg-[#2d6a4f] hover:bg-[#1f5c43] text-white text-sm font-bold inline-flex items-center justify-center gap-2 transition">
                <i class="fa-solid fa-filter text-xs" aria-hidden="true"></i>
                <span>Terapkan Filter Laporan</span>
            </button>
        </form>
    </section>

    <!-- Row 2: Distribusi Sumber Pendapatan + Ringkasan Angka Audit Laporan -->
    <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6">
        <!-- Donut Chart Card -->
        <div class="lg:col-span-5 bg-white border border-[#eaf0ec] rounded-[24px] p-6 shadow-[0_4px_20px_rgba(10,59,41,0.07)] flex flex-col justify-between">
            <h2 class="text-[16px] font-bold text-[#0f172a] tracking-tight mb-4">Distribusi Sumber Pendapatan</h2>

            @if($summary['gross_total'] <= 0)
                <div class="h-[200px] flex flex-col items-center justify-center text-center rounded-2xl bg-[#f8fafc] border border-dashed border-[#cbd5e1] p-6">
                    <p class="text-sm font-bold text-[#0f172a]">Belum ada pemasukan di periode ini</p>
                    <p class="text-xs text-[#64748b] mt-1">Grafik distribusi akan muncul setelah transaksi terverifikasi.</p>
                </div>
            @else
                <div class="relative h-[185px] w-full flex items-center justify-center">
                    <canvas id="incomeDistributionChart" aria-label="Diagram donat distribusi sumber pendapatan"></canvas>
                </div>
            @endif

            <div class="mt-5 flex flex-wrap items-center justify-center gap-5 text-xs font-medium text-[#475569]">
                <span class="inline-flex items-center gap-2">
                    <span class="w-7 h-2.5 rounded-xs bg-[#2d6a4f]" aria-hidden="true"></span>
                    Booking Glamping
                </span>
                <span class="inline-flex items-center gap-2">
                    <span class="w-7 h-2.5 rounded-xs bg-[#f59e0b]" aria-hidden="true"></span>
                    Sewa Alat
                </span>
                <span class="inline-flex items-center gap-2">
                    <span class="w-7 h-2.5 rounded-xs bg-[#f43f5e]" aria-hidden="true"></span>
                    Penerimaan Denda
                </span>
            </div>
        </div>

        <!-- Audit Summary 2x2 -->
        <div class="lg:col-span-7 bg-white border border-[#eaf0ec] rounded-[24px] p-6 shadow-[0_4px_20px_rgba(10,59,41,0.07)]">
            <h2 class="text-[16px] font-bold text-[#0f172a] tracking-tight pb-3.5 border-b border-[#f1f5f9] mb-4">
                Ringkasan Angka Audit Laporan
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="rounded-[14px] bg-[#ecfdf5] border border-[#a7f3d0] px-5 py-4">
                    <p class="text-[13px] font-medium text-[#475569]">Total Pendapatan Kotor</p>
                    <p class="text-[24px] font-extrabold text-[#047857] mt-1 tracking-tight">
                        Rp {{ number_format($summary['gross_total'], 0, ',', '.') }}
                    </p>
                </div>

                <div class="rounded-[14px] bg-[#eff6ff] border border-[#bfdbfe] px-5 py-4">
                    <p class="text-[13px] font-medium text-[#475569]">Pendapatan Glamping</p>
                    <p class="text-[24px] font-extrabold text-[#1d4ed8] mt-1 tracking-tight">
                        Rp {{ number_format($summary['glamping_total'], 0, ',', '.') }}
                    </p>
                </div>

                <div class="rounded-[14px] bg-[#fffbeb] border border-[#fde68a] px-5 py-4">
                    <p class="text-[13px] font-medium text-[#475569]">Pendapatan Sewa Alat</p>
                    <p class="text-[24px] font-extrabold text-[#92400e] mt-1 tracking-tight">
                        Rp {{ number_format($summary['rental_total'], 0, ',', '.') }}
                    </p>
                </div>

                <div class="rounded-[14px] bg-[#fff1f2] border border-[#fecdd3] px-5 py-4">
                    <p class="text-[13px] font-medium text-[#475569]">Penerimaan Denda</p>
                    <p class="text-[24px] font-extrabold text-[#be123c] mt-1 tracking-tight">
                        Rp {{ number_format($summary['fine_total'], 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Row 3: Detail Rincian Log Transaksi Laporan -->
    <section class="bg-white border border-[#eaf0ec] rounded-[24px] shadow-[0_4px_20px_rgba(10,59,41,0.07)] overflow-hidden">
        <div class="bg-[#f8fafc] px-6 py-3.5 border-b border-[#e2e8f0] flex flex-wrap items-center justify-between gap-2">
            <h2 class="text-[13px] font-bold uppercase tracking-[0.04em] text-[#0f172a]">
                Detail Rincian Log Transaksi Laporan
            </h2>
            <span class="text-xs font-semibold text-[#475569]">Total {{ $rows->count() }} Baris Record Data</span>
        </div>

        @if($rows->isEmpty())
            <div class="p-10 text-center">
                <p class="text-base font-bold text-[#0f172a]">Tidak ada catatan transaksi untuk filter ini</p>
                <p class="text-sm text-[#64748b] mt-1">Ubah rentang periode atau pilih "Semua Pendapatan &amp; Denda".</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[760px]">
                    <thead class="bg-[#eef2f7] border-b border-[#e2e8f0]">
                        <tr class="text-[11px] font-bold uppercase tracking-[0.02em] text-[#475569]">
                            <th class="py-3.5 px-6">Tanggal</th>
                            <th class="py-3.5 px-4">Kode Ref</th>
                            <th class="py-3.5 px-4">Kategori Laporan</th>
                            <th class="py-3.5 px-4">Keterangan</th>
                            <th class="py-3.5 px-6 text-right">Jumlah Biaya</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f1f5f9] text-[13px]">
                        @foreach($rows as $row)
                            <tr class="hover:bg-[#f8fafc] transition">
                                <td class="py-3.5 px-6 font-medium text-[#1e293b] whitespace-nowrap">{{ $row['date'] }}</td>
                                <td class="py-3.5 px-4 font-bold text-[#0f172a] whitespace-nowrap">{{ $row['code'] }}</td>
                                <td class="py-3.5 px-4 font-semibold text-[#2d6a4f] whitespace-nowrap">{{ $row['category'] }}</td>
                                <td class="py-3.5 px-4 text-[#475569]">{{ $row['description'] }}</td>
                                <td class="py-3.5 px-6 text-right font-bold text-[#0f172a] whitespace-nowrap">
                                    Rp {{ number_format($row['amount'], 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const canvas = document.getElementById('incomeDistributionChart');
        if (!canvas || typeof Chart === 'undefined') return;

        const glamping = {{ (float) $summary['glamping_total'] }};
        const rental = {{ (float) $summary['rental_total'] }};
        const fine = {{ (float) $summary['fine_total'] }};

        if ((glamping + rental + fine) <= 0) return;

        new Chart(canvas.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Booking Glamping', 'Sewa Alat', 'Penerimaan Denda'],
                datasets: [{
                    data: [glamping, rental, fine],
                    backgroundColor: ['#2d6a4f', '#f59e0b', '#f43f5e'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '56%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => `${ctx.label}: Rp ${Number(ctx.parsed || 0).toLocaleString('id-ID')}`
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
