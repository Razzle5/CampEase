@extends('layouts.admin')

@section('title', 'Dashboard Ikhtisar Operasional - CampEase')
@section('page_title', 'Dashboard Ikhtisar Operasional')

@section('content')
    <!-- Row 1: 4 Metric Cards -->
    <section aria-label="Ringkasan Metrik Operasional" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-6">
        <!-- Stat 1: Pendapatan Bulan Ini -->
        <article class="bg-white border border-[#eaf0ec] rounded-[24px] p-6 shadow-[0_4px_20px_rgba(10,59,41,0.07)] flex flex-col justify-between min-h-[196px]">
            <div class="flex items-start justify-between gap-3">
                <span class="text-[12px] font-bold uppercase tracking-[0.05em] text-[#475569]">Pendapatan Bulan Ini</span>
                <div class="w-11 h-11 rounded-[14px] bg-[#d1fae5] text-[#059669] flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-wallet text-lg" aria-hidden="true"></i>
                </div>
            </div>
            <div class="my-3 flex items-baseline justify-between gap-2 flex-wrap">
                <p class="text-[28px] sm:text-[30px] font-extrabold text-[#0f172a] leading-tight tracking-tight">
                    Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}
                </p>
                @if($revenueDeltaPct !== null)
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-[8px] text-[12px] font-bold {{ $revenueDeltaPct >= 0 ? 'bg-[#ecfdf5] text-[#047857]' : 'bg-[#fff1f2] text-[#be123c]' }}">
                        <i class="fa-solid {{ $revenueDeltaPct >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }} text-[10px]" aria-hidden="true"></i>
                        {{ $revenueDeltaPct >= 0 ? '+' : '' }}{{ $revenueDeltaPct }}%
                    </span>
                @endif
            </div>
            <p class="text-[13px] font-medium text-[#64748b]">Gabungan sewa alat &amp; booking tempat</p>
        </article>

        <!-- Stat 2: Pesanan Aktif -->
        <article class="bg-white border border-[#eaf0ec] rounded-[24px] p-6 shadow-[0_4px_20px_rgba(10,59,41,0.07)] flex flex-col justify-between min-h-[196px]">
            <div class="flex items-start justify-between gap-3">
                <span class="text-[12px] font-bold uppercase tracking-[0.05em] text-[#475569]">Pesanan Aktif</span>
                <div class="w-11 h-11 rounded-[14px] bg-[#dbeafe] text-[#2563eb] flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-campground text-lg" aria-hidden="true"></i>
                </div>
            </div>
            <div class="my-3 flex items-center justify-between gap-2 flex-wrap">
                <p class="text-[28px] sm:text-[30px] font-extrabold text-[#0f172a] leading-tight tracking-tight">
                    {{ $activeOrdersCount }} Transaksi
                </p>
                <span class="inline-flex items-center px-2.5 py-1 rounded-[8px] bg-[#eff6ff] text-[#1d4ed8] text-[12px] font-bold">
                    {{ $checkedInCount }} Check-In
                </span>
            </div>
            <p class="text-[13px] font-medium text-[#64748b]">{{ $waitingConfirmCount }} Menunggu konfirmasi pembayaran</p>
        </article>

        <!-- Stat 3: Stok & Kavling Ready -->
        <article class="bg-white border border-[#eaf0ec] rounded-[24px] p-6 shadow-[0_4px_20px_rgba(10,59,41,0.07)] flex flex-col justify-between min-h-[196px]">
            <div class="flex items-start justify-between gap-3">
                <span class="text-[12px] font-bold uppercase tracking-[0.05em] text-[#475569]">Stok &amp; Kavling Ready</span>
                <div class="w-11 h-11 rounded-[14px] bg-[#fef3c7] text-[#b45309] flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-box-open text-lg" aria-hidden="true"></i>
                </div>
            </div>
            <div class="my-3 flex items-center justify-between gap-2 flex-wrap">
                <p class="text-[28px] sm:text-[30px] font-extrabold text-[#0f172a] leading-tight tracking-tight">
                    {{ $availabilityPct }}% Available
                </p>
                <span class="inline-flex items-center px-2.5 py-1 rounded-[8px] bg-[#fffbeb] text-[#92400e] text-[11px] font-bold">
                    {{ $readyInventoryAndSpots }}/{{ $totalInventoryAndSpots }} Unit
                </span>
            </div>
            <p class="text-[13px] font-medium text-[#64748b]">{{ $occupiedSpotsToday }} Kavling glamping terisi hari ini</p>
        </article>

        <!-- Stat 4: Denda & Alat Rusak -->
        <article class="bg-white border border-[#eaf0ec] rounded-[24px] p-6 shadow-[0_4px_20px_rgba(10,59,41,0.07)] flex flex-col justify-between min-h-[196px]">
            <div class="flex items-start justify-between gap-3">
                <span class="text-[12px] font-bold uppercase tracking-[0.05em] text-[#475569]">Denda &amp; Alat Rusak</span>
                <div class="w-11 h-11 rounded-[14px] bg-[#fee2e2] text-[#dc2626] flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-triangle-exclamation text-lg" aria-hidden="true"></i>
                </div>
            </div>
            <div class="my-3 flex items-center justify-between gap-2 flex-wrap">
                <p class="text-[28px] sm:text-[30px] font-extrabold text-[#dc2626] leading-tight tracking-tight">
                    Rp {{ number_format($unpaidFinesTotal, 0, ',', '.') }}
                </p>
                <span class="inline-flex items-center px-2.5 py-1 rounded-[8px] bg-[#fef2f2] text-[#b91c1c] text-[12px] font-bold">
                    {{ $damagedUnitsCount }} Unit Rusak
                </span>
            </div>
            <p class="text-[13px] font-medium text-[#64748b]">{{ $unpaidFinesCount }} Tagihan denda belum dilunasi</p>
        </article>
    </section>

    <!-- Row 2: Grafik Performa & Okupansi Glamping -->
    <section class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-6">
        <!-- Grafik Performa Pendapatan & Transaksi -->
        <div class="xl:col-span-2 bg-white border border-[#eaf0ec] rounded-[24px] p-6 shadow-[0_4px_20px_rgba(10,59,41,0.07)] flex flex-col justify-between">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                <div>
                    <h2 class="text-[19px] font-bold text-[#0f172a] tracking-tight">Grafik Performa Pendapatan &amp; Transaksi</h2>
                    <p class="text-[13px] font-medium text-[#64748b] mt-0.5">Perbandingan pemasukan Penyewaan Alat vs Booking Tempat Glamping</p>
                </div>

                <div class="inline-flex p-1 rounded-[12px] bg-[#f1f5f9] border border-[#e2e8f0] self-start" role="group" aria-label="Rentang waktu grafik">
                    <button type="button"
                        id="chart-btn-weekly"
                        onclick="switchDashboardChart('weekly')"
                        aria-pressed="true"
                        class="min-h-[38px] px-4 rounded-[9px] text-[13px] font-bold bg-white text-[#0f172a] shadow-xs transition">
                        Mingguan
                    </button>
                    <button type="button"
                        id="chart-btn-monthly"
                        onclick="switchDashboardChart('monthly')"
                        aria-pressed="false"
                        class="min-h-[38px] px-4 rounded-[9px] text-[13px] font-semibold text-[#475569] hover:text-[#0f172a] transition">
                        Bulanan
                    </button>
                </div>
            </div>

            <div class="relative h-[280px] w-full">
                <canvas id="revenueComparisonChart" aria-label="Grafik perbandingan pendapatan sewa alat dan booking glamping"></canvas>
            </div>

            <div class="mt-4 flex flex-wrap items-center justify-center gap-6 text-[13px] font-medium text-[#475569]">
                <span class="inline-flex items-center gap-2">
                    <span class="w-7 h-3 rounded-xs bg-[#2d6a4f]" aria-hidden="true"></span>
                    Sewa Alat Outdoor
                </span>
                <span class="inline-flex items-center gap-2">
                    <span class="w-7 h-3 rounded-xs bg-[#4ade80]" aria-hidden="true"></span>
                    Booking Glamping
                </span>
            </div>
        </div>

        <!-- Okupansi Tempat Glamping -->
        <div class="bg-white border border-[#eaf0ec] rounded-[24px] p-6 shadow-[0_4px_20px_rgba(10,59,41,0.07)] flex flex-col justify-between">
            <div>
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-[19px] font-bold text-[#0f172a] tracking-tight">Okupansi Tempat Glamping</h2>
                        <p class="text-[13px] font-medium text-[#64748b] mt-0.5">Ketersediaan kavling per zona saat ini</p>
                    </div>
                    <span class="px-3 py-1 rounded-[10px] bg-[#ecfdf5] text-[#047857] text-[13px] font-bold shrink-0">
                        {{ $overallOccupancyPct }}% Terisi
                    </span>
                </div>

                @if(count($areaOccupancy) === 0)
                    <div class="mt-8 rounded-2xl bg-[#f8fafc] border border-dashed border-[#cbd5e1] p-6 text-center">
                        <p class="text-sm font-semibold text-[#475569]">Belum ada data kavling terdaftar.</p>
                        <p class="text-xs text-[#64748b] mt-1">Jalankan migrasi &amp; seeder untuk mengisi 25 kavling Area A sampai E.</p>
                    </div>
                @else
                    <div class="mt-5 space-y-4">
                        @foreach($areaOccupancy as $area)
                            <div>
                                <div class="flex items-center justify-between text-[14px] font-bold mb-1.5">
                                    <span class="text-[#0f172a]">{{ $area['area_name'] }}</span>
                                    <span class="text-[#047857]">
                                        {{ $area['occupied'] }}/{{ $area['total'] }} Terisi
                                        @if($area['occupied'] >= $area['total'] && $area['total'] > 0)
                                            (Penuh)
                                        @endif
                                    </span>
                                </div>
                                <div class="w-full h-3 rounded-full bg-[#f1f5f9] overflow-hidden" role="progressbar" aria-valuenow="{{ $area['percentage'] }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ $area['area_name'] }} terisi {{ $area['percentage'] }}%">
                                    <div class="h-full rounded-full transition-all duration-300" style="width: {{ $area['percentage'] }}%; background-color: {{ $area['color'] }};"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <a href="{{ route('admin.plots.index') }}"
                class="mt-6 min-h-[46px] w-full rounded-[14px] bg-[#f1f5f9] hover:bg-[#e2e8f0] border border-[#e2e8f0] text-[#0f172a] font-bold text-[14px] inline-flex items-center justify-center gap-2 transition">
                <i class="fa-regular fa-map text-sm" aria-hidden="true"></i>
                <span>Kelola Denah Kavling</span>
            </a>
        </div>
    </section>

    <!-- Row 3: Antrean Pemesanan & Denda Aktif Belum Lunas -->
    <section class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- Antrean Pemesanan & Pengembalian Terbaru -->
        <div class="xl:col-span-2 bg-white border border-[#eaf0ec] rounded-[24px] p-6 shadow-[0_4px_20px_rgba(10,59,41,0.07)]">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-5">
                <div>
                    <h2 class="text-[19px] font-bold text-[#0f172a] tracking-tight">Antrean Pemesanan &amp; Pengembalian Terbaru</h2>
                    <p class="text-[13px] font-medium text-[#64748b] mt-0.5">Verifikasi bayar, check-in, dan proses inspeksi pengembalian barang</p>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="text-[14px] font-bold text-[#047857] hover:underline inline-flex items-center gap-1 self-start sm:self-center min-h-[44px]">
                    <span>Lihat Semua</span>
                </a>
            </div>

            @if($recentOrders->isEmpty())
                <div class="rounded-2xl bg-[#f8fafc] border border-dashed border-[#cbd5e1] p-8 text-center">
                    <p class="text-sm font-bold text-[#0f172a]">Belum ada antrean transaksi</p>
                    <p class="text-xs text-[#64748b] mt-1">Transaksi sewa alat atau booking kavling dari pelanggan akan muncul di sini.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[680px]">
                        <thead>
                            <tr class="border-b border-[#e8eef0] text-[11px] font-bold uppercase tracking-[0.04em] text-[#475569]">
                                <th class="py-3 pr-4">Kode &amp; Penyewa</th>
                                <th class="py-3 px-3">Item / Kavling</th>
                                <th class="py-3 px-3">Total</th>
                                <th class="py-3 px-3">Status</th>
                                <th class="py-3 pl-3 text-right">Aksi Cepat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f1f5f9] text-sm">
                            @foreach($recentOrders as $order)
                                <tr class="hover:bg-[#f8fafc] transition">
                                    <td class="py-3.5 pr-4">
                                        <p class="font-bold text-[#0f172a]">{{ $order['code'] }}</p>
                                        <p class="text-xs font-medium text-[#64748b]">{{ $order['customer_name'] }}</p>
                                    </td>
                                    <td class="py-3.5 px-3 text-[#334155] font-medium max-w-[240px] truncate" title="{{ $order['detail_summary'] }}">
                                        {{ $order['detail_summary'] }}
                                    </td>
                                    <td class="py-3.5 px-3 font-bold text-[#0f172a] whitespace-nowrap">
                                        Rp {{ number_format($order['total_amount'], 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-3 whitespace-nowrap">
                                        @if($order['normalized_status'] === 'waiting')
                                            <span class="inline-flex px-2.5 py-1 rounded-[8px] bg-[#fef3c7] text-[#92400e] text-[11px] font-bold tracking-wide">MENUNGGU</span>
                                        @elseif($order['normalized_status'] === 'active')
                                            <span class="inline-flex px-2.5 py-1 rounded-[8px] bg-[#dbeafe] text-[#1e40af] text-[11px] font-bold tracking-wide">CHECKIN</span>
                                        @elseif($order['normalized_status'] === 'completed')
                                            <span class="inline-flex px-2.5 py-1 rounded-[8px] bg-[#d1fae5] text-[#065f46] text-[11px] font-bold tracking-wide">SELESAI</span>
                                        @else
                                            <span class="inline-flex px-2.5 py-1 rounded-[8px] bg-[#f1f5f9] text-[#475569] text-[11px] font-bold tracking-wide">{{ strtoupper($order['raw_status']) }}</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 pl-3 text-right whitespace-nowrap">
                                        @if($order['normalized_status'] === 'waiting')
                                            <form action="{{ route('admin.orders.verify', ['type' => $order['order_type'], 'id' => $order['order_id']]) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit"
                                                    class="min-h-[36px] px-3.5 rounded-[8px] bg-[#059669] hover:bg-[#047857] text-white text-xs font-bold transition">
                                                    Verifikasi
                                                </button>
                                            </form>
                                        @elseif($order['normalized_status'] === 'active')
                                            <button type="button"
                                                onclick="openReturnInspectionModal(this)"
                                                data-action="{{ route('admin.orders.return', ['type' => $order['order_type'], 'id' => $order['order_id']]) }}"
                                                data-code="{{ $order['code'] }}"
                                                data-customer="{{ $order['customer_name'] }}"
                                                data-summary="{{ $order['detail_summary'] }}"
                                                class="min-h-[36px] px-3.5 rounded-[8px] bg-[#0f172a] hover:bg-[#1e293b] text-white text-xs font-bold transition">
                                                Pengembalian
                                            </button>
                                        @else
                                            <span class="text-xs font-bold text-[#64748b]">Selesai</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Denda Aktif Belum Lunas -->
        <div class="bg-white border border-[#eaf0ec] rounded-[24px] p-6 shadow-[0_4px_20px_rgba(10,59,41,0.07)] flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-3 pb-4 border-b border-[#f1f5f9]">
                    <h2 class="text-[18px] font-bold text-[#0f172a] tracking-tight">Denda Aktif Belum Lunas</h2>
                    <span class="px-2.5 py-1 rounded-[10px] bg-[#ffe4e6] text-[#be123c] text-[12px] font-bold">
                        {{ $unpaidFinesCount }} Pending
                    </span>
                </div>

                <div class="mt-4 space-y-3">
                    @forelse($unpaidFines->take(4) as $fine)
                        <div class="rounded-[14px] bg-[#fff1f2] border border-[#fecdd3] px-4 py-3.5 flex items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-[14px] font-bold text-[#0f172a] truncate">{{ $fine->customer_name }}</p>
                                <p class="text-[12px] font-semibold text-[#be123c] truncate">{{ $fine->reason }}</p>
                            </div>
                            <div class="text-right shrink-0">
                                <p class="text-[14px] font-bold text-[#0f172a]">Rp {{ number_format((float) $fine->total_fine, 0, ',', '.') }}</p>
                                <form action="{{ route('admin.fines.settle', $fine->id) }}" method="POST" class="mt-0.5">
                                    @csrf
                                    <button type="submit" class="text-[12px] font-bold text-[#047857] hover:underline">
                                        Bayar Lunas
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="rounded-[14px] bg-[#f8fafc] border border-dashed border-[#cbd5e1] p-6 text-center">
                            <p class="text-sm font-semibold text-[#0f172a]">Tidak ada denda tertunggak</p>
                            <p class="text-xs text-[#64748b] mt-1">Semua tagihan denda keterlambatan atau kerusakan sudah lunas.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <a href="{{ route('admin.orders.index', ['tab' => 'fines']) }}"
                class="mt-6 min-h-[46px] w-full rounded-[14px] bg-[#0b3b2a] hover:bg-[#14532d] text-white font-bold text-[14px] inline-flex items-center justify-center gap-2 transition">
                <i class="fa-regular fa-file-lines text-sm" aria-hidden="true"></i>
                <span>Kelola Denda &amp; Pelanggan</span>
            </a>
        </div>
    </section>
@endsection

@push('modals')
    @include('components.return-inspection-modal')
@endpush

@push('scripts')
<script>
    const dashboardChartData = {
        weekly: @json($weeklyChart),
        monthly: @json($monthlyChart)
    };

    let revenueChartInstance = null;

    function renderDashboardChart(mode) {
        const canvas = document.getElementById('revenueComparisonChart');
        if (!canvas || typeof Chart === 'undefined') return;

        const dataset = dashboardChartData[mode] || dashboardChartData.weekly;

        if (revenueChartInstance) {
            revenueChartInstance.destroy();
        }

        revenueChartInstance = new Chart(canvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: dataset.labels,
                datasets: [
                    {
                        label: 'Sewa Alat Outdoor',
                        data: dataset.rental,
                        backgroundColor: '#2d6a4f',
                        borderRadius: 6,
                        barPercentage: 0.72,
                        categoryPercentage: 0.56
                    },
                    {
                        label: 'Booking Glamping',
                        data: dataset.glamping,
                        backgroundColor: '#4ade80',
                        borderRadius: 6,
                        barPercentage: 0.72,
                        categoryPercentage: 0.56
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => `${ctx.dataset.label}: Rp ${Number(ctx.parsed.y || 0).toLocaleString('id-ID')}`
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#e5e7eb' },
                        ticks: {
                            color: '#475569',
                            callback: (val) => Number(val).toLocaleString('id-ID')
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#475569' }
                    }
                }
            }
        });
    }

    function switchDashboardChart(mode) {
        const btnWeekly = document.getElementById('chart-btn-weekly');
        const btnMonthly = document.getElementById('chart-btn-monthly');

        const isWeekly = mode === 'weekly';
        btnWeekly.setAttribute('aria-pressed', String(isWeekly));
        btnMonthly.setAttribute('aria-pressed', String(!isWeekly));

        btnWeekly.className = isWeekly
            ? 'min-h-[38px] px-4 rounded-[9px] text-[13px] font-bold bg-white text-[#0f172a] shadow-xs transition'
            : 'min-h-[38px] px-4 rounded-[9px] text-[13px] font-semibold text-[#475569] hover:text-[#0f172a] transition';
        btnMonthly.className = !isWeekly
            ? 'min-h-[38px] px-4 rounded-[9px] text-[13px] font-bold bg-white text-[#0f172a] shadow-xs transition'
            : 'min-h-[38px] px-4 rounded-[9px] text-[13px] font-semibold text-[#475569] hover:text-[#0f172a] transition';

        renderDashboardChart(mode);
    }

    document.addEventListener('DOMContentLoaded', () => renderDashboardChart('weekly'));
</script>
@endpush
