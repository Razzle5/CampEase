@extends('layouts.admin')

@section('title', 'Manajemen Pesanan, Denda & Pelanggan - CampEase')
@section('page_title', 'Manajemen Pesanan, Denda & Pelanggan')

@section('content')
    <!-- Tab Navigation -->
    <div class="border-b border-[#e2e8f0] mb-6 flex flex-wrap items-center gap-6" role="tablist" aria-label="Kategori Manajemen Pesanan">
        <a href="{{ route('admin.orders.index', array_filter(['tab' => 'orders', 'q' => $search])) }}"
            role="tab"
            aria-selected="{{ $activeTab === 'orders' ? 'true' : 'false' }}"
            class="min-h-[48px] inline-flex items-center gap-2.5 pb-3 border-b-[3px] text-[16px] transition {{ $activeTab === 'orders' ? 'border-[#047857] text-[#047857] font-bold' : 'border-transparent text-[#475569] font-semibold hover:text-[#0f172a]' }}">
            <i class="fa-solid fa-list-check text-sm" aria-hidden="true"></i>
            <span>Proses Pemesanan</span>
        </a>

        <a href="{{ route('admin.orders.index', array_filter(['tab' => 'fines', 'q' => $search])) }}"
            role="tab"
            aria-selected="{{ $activeTab === 'fines' ? 'true' : 'false' }}"
            class="min-h-[48px] inline-flex items-center gap-2.5 pb-3 border-b-[3px] text-[16px] transition {{ $activeTab === 'fines' ? 'border-[#047857] text-[#047857] font-bold' : 'border-transparent text-[#475569] font-semibold hover:text-[#0f172a]' }}">
            <i class="fa-regular fa-file-lines text-sm" aria-hidden="true"></i>
            <span>Kelola Denda</span>
            @if($fines->where('status', 'unpaid')->count() > 0)
                <span class="px-2 py-0.5 rounded-full bg-[#ffe4e6] text-[#be123c] text-xs font-bold">
                    {{ $fines->where('status', 'unpaid')->count() }}
                </span>
            @endif
        </a>

        <a href="{{ route('admin.orders.index', array_filter(['tab' => 'customers', 'q' => $search])) }}"
            role="tab"
            aria-selected="{{ $activeTab === 'customers' ? 'true' : 'false' }}"
            class="min-h-[48px] inline-flex items-center gap-2.5 pb-3 border-b-[3px] text-[16px] transition {{ $activeTab === 'customers' ? 'border-[#047857] text-[#047857] font-bold' : 'border-transparent text-[#475569] font-semibold hover:text-[#0f172a]' }}">
            <i class="fa-solid fa-users text-sm" aria-hidden="true"></i>
            <span>Kelola Data Pelanggan</span>
        </a>
    </div>

    @if($activeTab === 'orders')
        <!-- Filter & Quick QR Check-In Bar -->
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-4 mb-6">
            <div class="xl:col-span-7 bg-white border border-[#eaf0ec] rounded-[20px] p-4 sm:p-5 shadow-[0_4px_20px_rgba(10,59,41,0.06)] flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2.5" role="group" aria-label="Filter status transaksi">
                    @php
                        $chips = [
                            'all' => 'Semua',
                            'waiting' => 'Menunggu Bayar',
                            'active' => 'Sedang Disewa / Check-In',
                            'completed' => 'Selesai',
                        ];
                    @endphp
                    @foreach($chips as $key => $label)
                        <a href="{{ route('admin.orders.index', array_filter(['tab' => 'orders', 'status' => $key, 'q' => $search])) }}"
                            class="min-h-[40px] inline-flex items-center px-4 rounded-full text-[13px] transition {{ $statusFilter === $key ? 'bg-[#0b3b2a] text-white font-bold' : 'bg-[#f1f5f9] text-[#334155] font-semibold hover:bg-[#e2e8f0]' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                @if($search)
                    <a href="{{ route('admin.orders.index', ['tab' => 'orders', 'status' => $statusFilter]) }}"
                        class="text-xs font-bold text-[#047857] hover:underline">
                        Reset pencarian "{{ $search }}"
                    </a>
                @endif
            </div>

            <form id="qr-quick-lookup-form"
                class="xl:col-span-5 bg-white border border-[#eaf0ec] rounded-[20px] p-4 sm:p-5 shadow-[0_4px_20px_rgba(10,59,41,0.06)] flex items-center gap-2.5"
                onsubmit="return openQrVerifyFromInput(event)">
                <label for="qr-booking-code-input" class="sr-only">Kode booking untuk verifikasi QR check-in</label>
                <div class="relative flex-1 min-w-0">
                    <i class="fa-solid fa-qrcode absolute left-3.5 top-1/2 -translate-y-1/2 text-[#047857] text-sm" aria-hidden="true"></i>
                    <input type="text"
                        id="qr-booking-code-input"
                        placeholder="Kode booking QR (mis. CMP-XXXXXX)"
                        autocomplete="off"
                        class="w-full min-h-[40px] pl-10 pr-3 rounded-[12px] border border-[#cbd5d0] bg-[#f8fafc] text-xs font-semibold text-[#0f172a] uppercase placeholder:normal-case placeholder:font-normal focus:border-[#047857] outline-hidden">
                </div>
                <button type="submit"
                    class="min-h-[40px] px-4 rounded-[12px] bg-[#0b3b2a] hover:bg-[#14532d] text-white text-xs font-bold whitespace-nowrap transition shrink-0">
                    Cek QR Check-In
                </button>
            </form>
        </div>

        <!-- Table Card -->
        <div class="bg-white border border-[#eaf0ec] rounded-[24px] shadow-[0_4px_20px_rgba(10,59,41,0.06)] overflow-hidden">
            @if($orders->isEmpty())
                <div class="p-10 text-center">
                    <p class="text-base font-bold text-[#0f172a]">Tidak ada pesanan ditemukan</p>
                    <p class="text-sm text-[#64748b] mt-1">
                        @if($search || $statusFilter !== 'all')
                            Coba ubah filter status atau kata kunci pencarian Anda.
                        @else
                            Pesanan sewa alat dan booking kavling dari pelanggan akan tampil di daftar ini.
                        @endif
                    </p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[960px]">
                        <thead class="bg-[#f8fafc] border-b border-[#e8eef0]">
                            <tr class="text-[12px] font-bold uppercase tracking-[0.02em] text-[#475569]">
                                <th class="py-4 px-5">Kode Booking</th>
                                <th class="py-4 px-4">Nama Pelanggan</th>
                                <th class="py-4 px-4">Jenis &amp; Detail Rincian</th>
                                <th class="py-4 px-4">Tgl Sewa / Check-In</th>
                                <th class="py-4 px-4">Total Biaya</th>
                                <th class="py-4 px-4">Status Transaksi</th>
                                <th class="py-4 px-5 text-right">Aksi Manajemen</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f1f5f9] text-[14px]">
                            @foreach($orders as $order)
                                <tr class="hover:bg-[#f8fafc] transition">
                                    <td class="py-4 px-5 font-bold text-[#0f172a] whitespace-nowrap">{{ $order['code'] }}</td>
                                    <td class="py-4 px-4">
                                        <p class="font-bold text-[#0f172a]">{{ $order['customer_name'] }}</p>
                                        <p class="text-xs font-medium text-[#64748b]">{{ $order['whatsapp_number'] }}</p>
                                    </td>
                                    <td class="py-4 px-4">
                                        <p class="font-semibold text-[#047857]">{{ $order['category_label'] }}</p>
                                        <p class="text-xs font-medium text-[#475569]">{{ $order['detail_summary'] }}</p>
                                    </td>
                                    <td class="py-4 px-4 font-medium text-[#334155] whitespace-nowrap">{{ $order['date_label'] }}</td>
                                    <td class="py-4 px-4 font-bold text-[#0f172a] whitespace-nowrap">
                                        Rp {{ number_format($order['total_amount'], 0, ',', '.') }}
                                        @if(! empty($order['payment_method_label']))
                                            <span class="block text-[11px] font-semibold text-[#475569] mt-0.5">{{ $order['payment_method_label'] }}</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4">
                                        @if($order['normalized_status'] === 'waiting')
                                            <span class="inline-flex px-3 py-1 rounded-full bg-[#fef3c7] border border-[#fde68a] text-[#92400e] text-xs font-bold whitespace-nowrap">
                                                MENUNGGU (Belum Bayar)
                                            </span>
                                        @elseif($order['normalized_status'] === 'active')
                                            <span class="inline-flex px-3 py-1 rounded-full bg-[#dbeafe] border border-[#bfdbfe] text-[#1e40af] text-xs font-bold whitespace-nowrap">
                                                CHECKIN (Lunas)
                                            </span>
                                        @elseif($order['normalized_status'] === 'completed')
                                            <span class="inline-flex px-3 py-1 rounded-full bg-[#d1fae5] border border-[#a7f3d0] text-[#065f46] text-xs font-bold whitespace-nowrap">
                                                SELESAI (Lunas)
                                            </span>
                                        @else
                                            <span class="inline-flex px-3 py-1 rounded-full bg-[#f1f5f9] border border-[#e2e8f0] text-[#475569] text-xs font-bold whitespace-nowrap">
                                                {{ strtoupper($order['raw_status']) }}
                                            </span>
                                        @endif

                                        @if(! empty($order['midtrans_order_id']) || ! empty($order['midtrans_transaction_status']) || ! empty($order['paid_at_label']))
                                            <div class="mt-1.5 space-y-0.5 text-[11px] text-[#475569]">
                                                @if(! empty($order['midtrans_order_id']))
                                                    <p class="font-mono font-semibold text-[#0f172a]">ID: {{ $order['midtrans_order_id'] }}</p>
                                                @endif
                                                @if(! empty($order['midtrans_transaction_status']))
                                                    <p>Midtrans: <span class="font-semibold">{{ strtoupper($order['midtrans_transaction_status']) }}</span></p>
                                                @endif
                                                @if(! empty($order['paid_at_label']))
                                                    <p>Lunas: {{ $order['paid_at_label'] }}</p>
                                                @endif
                                            </div>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5 text-right whitespace-nowrap">
                                        <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                            @if(! empty($order['detail_url']))
                                                <a href="{{ $order['detail_url'] }}" target="_blank" rel="noopener noreferrer"
                                                    class="min-h-[36px] px-3 rounded-[10px] border border-[#cbd5d0] bg-white hover:bg-[#f8fafc] text-[#0f172a] text-xs font-bold inline-flex items-center gap-1 transition">
                                                    <i class="fa-solid fa-receipt text-[10px]" aria-hidden="true"></i>
                                                    <span>Bukti</span>
                                                </a>
                                            @endif

                                            @if(! empty($order['qr_verify_url']) && in_array($order['raw_status'], ['Confirmed', 'Checked In'], true))
                                                <a href="{{ $order['qr_verify_url'] }}"
                                                    class="min-h-[36px] px-3 rounded-[10px] bg-[#ecfdf5] hover:bg-[#d1fae5] border border-[#a7f3d0] text-[#065f46] text-xs font-bold inline-flex items-center gap-1 transition">
                                                    <i class="fa-solid fa-qrcode text-[10px]" aria-hidden="true"></i>
                                                    <span>QR</span>
                                                </a>
                                            @endif

                                            @if($order['normalized_status'] === 'waiting')
                                                <form action="{{ route('admin.orders.verify', ['type' => $order['order_type'], 'id' => $order['order_id']]) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit"
                                                        class="min-h-[36px] px-3.5 rounded-[10px] bg-[#059669] hover:bg-[#047857] text-white text-xs font-bold transition">
                                                        Verifikasi Bayar
                                                    </button>
                                                </form>
                                            @elseif($order['normalized_status'] === 'active')
                                                <button type="button"
                                                    onclick="openReturnInspectionModal(this)"
                                                    data-action="{{ route('admin.orders.return', ['type' => $order['order_type'], 'id' => $order['order_id']]) }}"
                                                    data-code="{{ $order['code'] }}"
                                                    data-customer="{{ $order['customer_name'] }}"
                                                    data-summary="{{ $order['detail_summary'] }}"
                                                    class="min-h-[36px] px-3.5 rounded-[10px] bg-[#0b3b2a] hover:bg-[#14532d] text-white text-xs font-bold transition">
                                                    Proses Kembali
                                                </button>
                                            @elseif(empty($order['detail_url']))
                                                <span class="text-xs font-bold text-[#64748b]">Transaksi Closed</span>
                                            @endif

                                            @if(! empty($order['can_cancel']))
                                                <form action="{{ route('admin.orders.cancel', ['type' => $order['order_type'], 'id' => $order['order_id']]) }}"
                                                    method="POST"
                                                    class="inline"
                                                    onsubmit="return confirm('Batalkan pesanan {{ $order['code'] }}?')">
                                                    @csrf
                                                    <button type="submit"
                                                        class="min-h-[36px] px-3 rounded-[10px] bg-[#ffe4e6] hover:bg-[#fecdd3] text-[#be123c] text-xs font-bold transition">
                                                        Batalkan
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @elseif($activeTab === 'fines')
        <!-- Kelola Denda -->
        <div class="bg-white border border-[#eaf0ec] rounded-[24px] shadow-[0_4px_20px_rgba(10,59,41,0.06)] overflow-hidden">
            @if($fines->isEmpty())
                <div class="p-10 text-center">
                    <p class="text-base font-bold text-[#0f172a]">Belum ada catatan denda</p>
                    <p class="text-sm text-[#64748b] mt-1">Denda keterlambatan atau kerusakan barang dari inspeksi pengembalian akan tercatat di sini.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[880px]">
                        <thead class="bg-[#f8fafc] border-b border-[#e8eef0]">
                            <tr class="text-[12px] font-bold uppercase tracking-[0.02em] text-[#475569]">
                                <th class="py-4 px-5">Kode Denda</th>
                                <th class="py-4 px-4">Penyewa</th>
                                <th class="py-4 px-4">Referensi &amp; Item</th>
                                <th class="py-4 px-4">Alasan &amp; Catatan</th>
                                <th class="py-4 px-4">Total Denda</th>
                                <th class="py-4 px-4">Status</th>
                                <th class="py-4 px-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f1f5f9] text-sm">
                            @foreach($fines as $fine)
                                <tr class="hover:bg-[#f8fafc] transition">
                                    <td class="py-4 px-5 font-bold text-[#0f172a]">{{ $fine->fine_code }}</td>
                                    <td class="py-4 px-4">
                                        <p class="font-bold text-[#0f172a]">{{ $fine->customer_name }}</p>
                                        <p class="text-xs text-[#64748b]">{{ $fine->whatsapp_number ?? '-' }}</p>
                                    </td>
                                    <td class="py-4 px-4">
                                        <p class="font-semibold text-[#047857]">{{ $fine->order_code }}</p>
                                        <p class="text-xs text-[#475569]">{{ $fine->item_summary }}</p>
                                    </td>
                                    <td class="py-4 px-4">
                                        <p class="font-semibold text-[#be123c]">{{ $fine->reason }}</p>
                                        @if($fine->notes)
                                            <p class="text-xs text-[#475569]">{{ $fine->notes }}</p>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 font-bold text-[#0f172a]">
                                        Rp {{ number_format((float) $fine->total_fine, 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-4">
                                        @if($fine->status === 'paid')
                                            <span class="inline-flex px-3 py-1 rounded-full bg-[#d1fae5] text-[#065f46] text-xs font-bold">LUNAS</span>
                                        @else
                                            <span class="inline-flex px-3 py-1 rounded-full bg-[#ffe4e6] text-[#be123c] text-xs font-bold">BELUM LUNAS</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5 text-right">
                                        @if($fine->status === 'unpaid')
                                            <form action="{{ route('admin.fines.settle', $fine->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit" class="min-h-[38px] px-4 rounded-[10px] bg-[#059669] hover:bg-[#047857] text-white text-xs font-bold transition">
                                                    Bayar Lunas
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs font-semibold text-[#64748b]">
                                                Lunas {{ $fine->paid_at ? $fine->paid_at->format('d/m/Y') : '' }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @else
        <!-- Kelola Data Pelanggan -->
        <div class="bg-white border border-[#eaf0ec] rounded-[24px] shadow-[0_4px_20px_rgba(10,59,41,0.06)] overflow-hidden">
            @if($customers->isEmpty())
                <div class="p-10 text-center">
                    <p class="text-base font-bold text-[#0f172a]">Belum ada data pelanggan</p>
                    <p class="text-sm text-[#64748b] mt-1">Pelanggan yang mendaftar atau membuat reservasi akan muncul di sini.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[820px]">
                        <thead class="bg-[#f8fafc] border-b border-[#e8eef0]">
                            <tr class="text-[12px] font-bold uppercase tracking-[0.02em] text-[#475569]">
                                <th class="py-4 px-5">Nama Pelanggan</th>
                                <th class="py-4 px-4">Kontak</th>
                                <th class="py-4 px-4">Alamat</th>
                                <th class="py-4 px-4">Total Booking</th>
                                <th class="py-4 px-4">Status</th>
                                <th class="py-4 px-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f1f5f9] text-sm">
                            @foreach($customers as $customer)
                                <tr class="hover:bg-[#f8fafc] transition">
                                    <td class="py-4 px-5 font-bold text-[#0f172a]">{{ $customer->name }}</td>
                                    <td class="py-4 px-4">
                                        <p class="font-medium text-[#0f172a]">{{ $customer->email }}</p>
                                        <p class="text-xs text-[#64748b]">{{ $customer->phone ?? '-' }}</p>
                                    </td>
                                    <td class="py-4 px-4 text-[#475569] max-w-[240px] truncate">{{ $customer->address ?? '-' }}</td>
                                    <td class="py-4 px-4 font-bold text-[#0f172a]">{{ $customer->bookings_count }}x</td>
                                    <td class="py-4 px-4">
                                        @if($customer->status === 'active')
                                            <span class="inline-flex px-3 py-1 rounded-full bg-[#d1fae5] text-[#065f46] text-xs font-bold">Aktif</span>
                                        @else
                                            <span class="inline-flex px-3 py-1 rounded-full bg-[#ffe4e6] text-[#be123c] text-xs font-bold">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-5 text-right whitespace-nowrap space-x-2">
                                        <a href="{{ route('admin.users.show', $customer->id) }}"
                                            class="inline-flex items-center min-h-[36px] px-3 rounded-[8px] bg-[#f1f5f9] hover:bg-[#e2e8f0] text-[#0f172a] text-xs font-bold transition">
                                            Detail
                                        </a>
                                        <form action="{{ route('admin.users.toggle-status', $customer->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit"
                                                class="min-h-[36px] px-3 rounded-[8px] text-xs font-bold transition {{ $customer->status === 'active' ? 'bg-[#ffe4e6] hover:bg-[#fecdd3] text-[#be123c]' : 'bg-[#d1fae5] hover:bg-[#a7f3d0] text-[#065f46]' }}">
                                                {{ $customer->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @endif
@endsection

@push('modals')
    @include('components.return-inspection-modal')
@endpush

@push('scripts')
<script>
    function openQrVerifyFromInput(event) {
        event.preventDefault();
        const input = document.getElementById('qr-booking-code-input');
        const code = (input ? input.value : '').trim().toUpperCase();
        if (!code) {
            if (input) input.focus();
            return false;
        }
        window.location.href = `/check-in/verify/${encodeURIComponent(code)}`;
        return false;
    }
</script>
@endpush
