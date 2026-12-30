@extends('layouts.app')

@section('title', 'Detail Reservasi ' . $spotBooking->booking_code . ' - CampEase')

@section('content')
@php
    $isPaid = in_array($spotBooking->status, ['Confirmed', 'Checked In', 'Checked Out', 'Completed', 'Selesai'], true)
        || ! empty($spotBooking->paid_at);
    $isCancelled = in_array($spotBooking->status, ['Cancelled', 'Rejected'], true);

    $badgeClass = match (true) {
        $isPaid => 'bg-emerald-100 text-emerald-900 border-emerald-300',
        $isCancelled => 'bg-rose-100 text-rose-900 border-rose-300',
        default => 'bg-amber-100 text-amber-900 border-amber-300',
    };

    $receiptStatusTitle = $isPaid ? 'Pembayaran Berhasil' : ($isCancelled ? 'Pembayaran Dibatalkan' : 'Menunggu Pembayaran');
    $receiptStatusTone = $isPaid ? 'paid' : ($isCancelled ? 'cancelled' : 'pending');
    $receiptCircleBg = $isPaid ? 'bg-[#0F766E]' : ($isCancelled ? 'bg-[#BE123C]' : 'bg-[#B45309]');
    $receiptRingBg = $isPaid ? 'bg-[#0F766E]/15' : ($isCancelled ? 'bg-[#BE123C]/15' : 'bg-[#B45309]/15');
    $receiptIconClass = $isPaid ? 'fa-check' : ($isCancelled ? 'fa-xmark' : 'fa-clock');

    $spotSubtotal = (float) $spotBooking->spot_price_per_night * (int) $spotBooking->duration_nights;
    $guestSubtotal = (int) $spotBooking->guest_count * (float) $spotBooking->guest_fee_per_person * (int) $spotBooking->duration_nights;
    $zoneTotal = $spotSubtotal + $guestSubtotal;
    $equipmentSubtotal = $linkedRental ? (float) $linkedRental->equipment_subtotal : 0;
    $deliveryFee = $linkedRental ? (float) $linkedRental->delivery_fee : 0;
    $grandTotalPaid = $linkedRental ? (float) $linkedRental->grand_total : (float) $spotBooking->total_price;

    $txStatusLabels = [
        'settlement' => 'Settlement (Berhasil)',
        'capture' => 'Capture (Berhasil)',
        'pending' => 'Pending (Menunggu)',
        'deny' => 'Ditolak',
        'cancel' => 'Dibatalkan',
        'expire' => 'Kedaluwarsa',
        'failure' => 'Gagal',
    ];
    $txTypeLabels = [
        'qris' => 'QRIS',
        'bank_transfer' => 'Virtual Account / Transfer Bank',
        'echannel' => 'Mandiri Bill Payment',
        'permata' => 'Permata Virtual Account',
        'gopay' => 'GoPay',
        'shopeepay' => 'ShopeePay',
        'ovo' => 'OVO',
        'dana' => 'DANA',
        'credit_card' => 'Kartu Kredit / Debit',
        'cstore' => 'Gerai Retail (Alfamart / Indomaret)',
    ];

    $rawTxStatus = strtolower((string) ($spotBooking->midtrans_transaction_status ?? ''));
    $rawPaymentType = strtolower((string) ($spotBooking->midtrans_payment_type ?? ''));
    $orderRef = $spotBooking->midtrans_order_id ?? $spotBooking->booking_code;
    $methodName = $paymentMethodInfo['name']
        ?? ($txTypeLabels[$rawPaymentType] ?? ($spotBooking->payment_method ? strtoupper(str_replace('_', ' ', $spotBooking->payment_method)) : 'Midtrans Snap'));
    $methodLogo = $paymentMethodInfo['logo'] ?? null;
    $canResumeMidtrans = ! $isPaid && ! $isCancelled && ! empty($spotBooking->midtrans_snap_token) && ! empty($midtransEnabled);

    $receiptTimestamp = ($spotBooking->paid_at ?? $spotBooking->created_at)
        ->timezone('Asia/Jakarta')
        ->format('d M Y H:i:s').' WIB';
    $amountFormatted = 'Rp '.number_format($grandTotalPaid, 0, ',', '.');
    $amountReceiptHeader = 'IDR '.number_format($grandTotalPaid, 2, ',', '.');

    // Shared row list drives both the HTML receipt and the PNG canvas export.
    $receiptRows = [
        ['label' => 'No. Order / Referensi', 'value' => $orderRef, 'mono' => true],
        ['label' => 'Kode Booking', 'value' => $spotBooking->booking_code, 'mono' => true],
    ];
    if ($linkedRental) {
        $receiptRows[] = ['label' => 'Kode Sewa Alat', 'value' => $linkedRental->rental_code, 'mono' => true];
    }
    $receiptRows[] = ['label' => 'Nama Pemesan', 'value' => $spotBooking->customer_name];
    $receiptRows[] = ['label' => 'No. WhatsApp', 'value' => $spotBooking->whatsapp_number];
    $receiptRows[] = ['label' => 'Spot Camping', 'value' => "Area {$spotBooking->area_code} / {$spotBooking->spot_code}"];
    $receiptRows[] = ['label' => 'Jadwal Menginap', 'value' => $spotBooking->check_in->format('d M Y').' s/d '.$spotBooking->check_out->format('d M Y')];
    $receiptRows[] = ['label' => 'Durasi & Tamu', 'value' => "{$spotBooking->duration_nights} Malam, {$spotBooking->guest_count} Orang"];
    $receiptRows[] = ['label' => 'Biaya Tempat & Tamu', 'value' => 'Rp '.number_format($zoneTotal, 0, ',', '.')];

    if ($linkedRental && count($linkedRental->items ?? []) > 0) {
        $itemsSummary = collect($linkedRental->items)
            ->map(fn ($item) => ($item['qty'] ?? 1).'x '.($item['name'] ?? 'Alat'))
            ->implode(', ');
        $receiptRows[] = ['label' => 'Peralatan Disewa', 'value' => $itemsSummary];
        $receiptRows[] = ['label' => 'Biaya Peralatan', 'value' => 'Rp '.number_format($equipmentSubtotal, 0, ',', '.')];
        if ($deliveryFee > 0) {
            $receiptRows[] = ['label' => 'Biaya Pengantaran', 'value' => 'Rp '.number_format($deliveryFee, 0, ',', '.')];
        }
    }

    $receiptRows[] = ['label' => 'Nominal Bayar', 'value' => $amountFormatted];
    $receiptRows[] = ['label' => 'Total Bayar', 'value' => $amountFormatted, 'strong' => true];
    $receiptRows[] = ['label' => 'Metode Pembayaran', 'value' => $methodName, 'has_logo' => (bool) $methodLogo];
    if ($rawPaymentType !== '') {
        $receiptRows[] = ['label' => 'Kanal Pembayaran', 'value' => $txTypeLabels[$rawPaymentType] ?? strtoupper(str_replace('_', ' ', $rawPaymentType))];
    }
    $receiptRows[] = [
        'label' => 'Status Transaksi',
        'value' => $rawTxStatus !== '' ? ($txStatusLabels[$rawTxStatus] ?? ucfirst($rawTxStatus)) : $spotBooking->status,
    ];

    $watermarkSvg = rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" width="220" height="140" viewBox="0 0 220 140"><g transform="rotate(-24 110 70)" fill="#163A2B" fill-opacity="0.075"><path d="M28 84 L42 58 L56 84 Z M42 58 L42 84" stroke="#163A2B" stroke-opacity="0.075" stroke-width="2.5" fill="none" stroke-linejoin="round"/><text x="64" y="80" font-family="system-ui, -apple-system, sans-serif" font-size="22" font-weight="900" letter-spacing="1.5">CAMPEASE</text></g></svg>');

    $receiptPayload = [
        'filename' => 'bukti-pembayaran-'.preg_replace('/[^A-Za-z0-9\-_]/', '', $orderRef).'.png',
        'title' => 'Bukti Transaksi',
        'statusTitle' => $receiptStatusTitle,
        'statusTone' => $receiptStatusTone,
        'timestamp' => $receiptTimestamp,
        'amountHeader' => $amountReceiptHeader,
        'methodLogo' => $methodLogo,
        'rows' => array_map(fn (array $row): array => [
            'label' => $row['label'],
            'value' => $row['value'],
            'strong' => ! empty($row['strong']),
            'mono' => ! empty($row['mono']),
            'hasLogo' => ! empty($row['has_logo']),
        ], $receiptRows),
        'footer' => 'Bukti pembayaran digital CampEase (Gunung Lestari Camping Ground)',
    ];
@endphp

<div class="bg-[#163A2B] text-white py-8 sm:py-10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('booking.index') }}"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-100 hover:text-white mb-2 min-h-[32px] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white rounded">
                <i class="fa-solid fa-arrow-left text-[10px]" aria-hidden="true"></i>
                <span>Kembali ke Riwayat Booking</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight">
                Detail Reservasi {{ $spotBooking->booking_code }}
            </h1>
            <p class="text-xs text-emerald-100 mt-1">
                Gunung Lestari Camping Ground &bull; Camping {{ $spotBooking->area_code }} &bull; Tenda {{ $spotBooking->spot_code }}
            </p>
        </div>
        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-extrabold border {{ $badgeClass }} self-start sm:self-center">
            <i class="fa-solid fa-campground" aria-hidden="true"></i>
            <span>{{ $spotBooking->status }}</span>
        </span>
    </div>
</div>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 overflow-x-hidden">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
        {{-- Left Column: Full Reservation Details --}}
        <div class="lg:col-span-7 space-y-6">
            <section class="bg-white rounded-2xl p-6 border border-[#D4DFD8] shadow-xs">
                <h2 class="text-sm font-extrabold text-gray-900 uppercase tracking-wider pb-3 border-b border-gray-100 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-campground text-[#163A2B]" aria-hidden="true"></i>
                    <span>Informasi Tempat &amp; Jadwal</span>
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="p-4 rounded-xl bg-[#F3F8F4] border border-[#CFE6D4]">
                        <span class="text-[#526058] block">Kode Tempat Camping</span>
                        <span class="text-lg font-black text-[#163A2B]">{{ $spotBooking->spot_code }}</span>
                        <span class="block text-[11px] text-[#526058] mt-0.5">Area Camping {{ $spotBooking->area_code }}</span>
                    </div>
                    <div class="p-4 rounded-xl bg-gray-50 border border-gray-200">
                        <span class="text-[#526058] block">Durasi &amp; Pengunjung</span>
                        <span class="text-sm font-extrabold text-gray-900 block mt-0.5">{{ $spotBooking->duration_nights }} Malam &bull; {{ $spotBooking->guest_count }} Orang</span>
                        <span class="block text-[11px] text-[#526058] mt-0.5">Dibuat: {{ $spotBooking->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</span>
                    </div>
                    <div>
                        <span class="text-[#526058] font-semibold uppercase text-[10px] block">Tanggal Check-In</span>
                        <span class="text-sm font-bold text-gray-900 mt-0.5 block">{{ $spotBooking->check_in->format('d M Y') }}</span>
                    </div>
                    <div>
                        <span class="text-[#526058] font-semibold uppercase text-[10px] block">Tanggal Check-Out</span>
                        <span class="text-sm font-bold text-gray-900 mt-0.5 block">{{ $spotBooking->check_out->format('d M Y') }}</span>
                    </div>
                </div>
            </section>

            <section class="bg-white rounded-2xl p-6 border border-[#D4DFD8] shadow-xs">
                <h2 class="text-sm font-extrabold text-gray-900 uppercase tracking-wider pb-3 border-b border-gray-100 mb-4 flex items-center gap-2">
                    <i class="fa-regular fa-user text-[#163A2B]" aria-hidden="true"></i>
                    <span>Data Pemesan</span>
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-[#526058] font-semibold uppercase text-[10px] block">Nama Lengkap</span>
                        <span class="text-sm font-bold text-gray-900 mt-0.5 block">{{ $spotBooking->customer_name }}</span>
                    </div>
                    <div>
                        <span class="text-[#526058] font-semibold uppercase text-[10px] block">Nomor WhatsApp</span>
                        <span class="text-sm font-bold text-gray-900 mt-0.5 block">{{ $spotBooking->whatsapp_number }}</span>
                    </div>
                </div>
            </section>

            <section class="bg-white rounded-2xl p-6 border border-[#D4DFD8] shadow-xs space-y-4">
                <h2 class="text-sm font-extrabold text-gray-900 uppercase tracking-wider pb-3 border-b border-gray-100 flex items-center gap-2">
                    <i class="fa-solid fa-file-invoice text-[#163A2B]" aria-hidden="true"></i>
                    <span>Rincian Biaya</span>
                </h2>

                <div class="space-y-2.5 text-xs">
                    <div class="flex justify-between gap-3">
                        <span class="text-[#526058]">Harga Tempat ({{ $spotBooking->duration_nights }} mlm)</span>
                        <span class="font-bold text-gray-900 tabular-nums shrink-0">Rp {{ number_format($spotSubtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between gap-3">
                        <span class="text-[#526058]">Biaya Pengunjung ({{ $spotBooking->guest_count }} org)</span>
                        <span class="font-bold text-gray-900 tabular-nums shrink-0">Rp {{ number_format($guestSubtotal, 0, ',', '.') }}</span>
                    </div>

                    @if($linkedRental && count($linkedRental->items ?? []) > 0)
                        <div class="pt-2.5 border-t border-gray-100 space-y-2">
                            <p class="text-[11px] font-bold text-gray-800">Sewa Peralatan ({{ $linkedRental->rental_code }})</p>
                            @foreach($linkedRental->items as $item)
                                <div class="flex justify-between gap-3">
                                    <span class="text-[#526058]">{{ $item['name'] ?? 'Alat' }} ({{ $item['qty'] ?? 1 }} &times; {{ $linkedRental->duration_nights }} mlm)</span>
                                    <span class="font-bold text-gray-900 tabular-nums shrink-0">
                                        Rp {{ number_format(((float) ($item['price'] ?? 0)) * ((int) ($item['qty'] ?? 1)) * ((int) $linkedRental->duration_nights), 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                            @if($deliveryFee > 0)
                                <div class="flex justify-between gap-3">
                                    <span class="text-[#526058]">Biaya Pengantaran</span>
                                    <span class="font-bold text-gray-900 tabular-nums shrink-0">Rp {{ number_format($deliveryFee, 0, ',', '.') }}</span>
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="pt-3 border-t border-gray-200 flex justify-between items-baseline">
                        <span class="text-sm font-bold text-gray-900">{{ $isPaid ? 'Total Dibayar' : 'Total Tagihan' }}</span>
                        <span class="text-xl font-black text-[#163A2B] tabular-nums">{{ $amountFormatted }}</span>
                    </div>
                </div>

                @if($isPaid)
                    <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 flex items-start gap-2">
                        <i class="fa-solid fa-shield-halved mt-0.5 shrink-0" aria-hidden="true"></i>
                        <span>Tunjukkan file PNG bukti pembayaran saat check-in di Basecamp Gunung Lestari.</span>
                    </div>
                @endif

                @if($isPaid && ! empty($qrSvg))
                    <div class="p-4 rounded-xl bg-[#F8FAF7] border border-dashed border-[#9EB9A7] flex flex-col sm:flex-row items-center gap-4">
                        <div class="w-28 h-28 bg-white rounded-xl border border-[#D4DFD8] p-2 shrink-0 flex items-center justify-center [&>svg]:w-full [&>svg]:h-full">
                            {!! $qrSvg !!}
                        </div>
                        <div class="text-center sm:text-left min-w-0">
                            <p class="text-sm font-extrabold text-[#163A2B]">QR Code Check-In</p>
                            <p class="text-xs text-[#526058] mt-1 leading-relaxed">
                                Tunjukkan kode QR ini kepada petugas di Basecamp Gunung Lestari untuk check-in cepat tanpa antre.
                            </p>
                            <p class="text-xs font-mono font-bold text-[#163A2B] mt-2">{{ $spotBooking->booking_code }}</p>
                        </div>
                    </div>
                @endif

                @if($canResumeMidtrans)
                    <div id="detail-payment-feedback" role="alert" class="hidden rounded-xl px-3.5 py-2.5 text-xs font-medium"></div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <button type="button" id="detail-pay-now-btn"
                                class="w-full min-h-[44px] py-2.5 px-4 rounded-xl bg-[#163A2B] hover:bg-[#0F2A1F] text-white text-xs font-bold transition cursor-pointer inline-flex items-center justify-center gap-2">
                            <i class="fa-regular fa-credit-card" aria-hidden="true"></i>
                            <span>Lanjutkan Pembayaran</span>
                        </button>
                        <button type="button" id="detail-check-status-btn"
                                class="w-full min-h-[44px] py-2.5 px-4 rounded-xl border border-[#163A2B] text-[#163A2B] hover:bg-[#ECF8EE] text-xs font-bold transition cursor-pointer inline-flex items-center justify-center gap-2">
                            <i class="fa-solid fa-rotate" aria-hidden="true"></i>
                            <span id="detail-check-status-label">Cek Status Pembayaran</span>
                        </button>
                    </div>
                @endif

                <div class="flex flex-col sm:flex-row gap-2.5 pt-1">
                    @if(! $isCancelled && ! in_array($spotBooking->status, ['Checked In', 'Checked Out', 'Completed', 'Selesai'], true))
                        <form action="{{ route('booking.spot.cancel', $spotBooking->id) }}" method="POST" class="sm:flex-1" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan reservasi ini?')">
                            @csrf
                            <button type="submit" class="w-full min-h-[44px] py-2.5 px-4 rounded-xl border border-rose-200 text-rose-700 hover:bg-rose-50 text-xs font-bold transition cursor-pointer">
                                Batalkan Reservasi
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('guest.booking') }}" class="sm:flex-1 min-h-[44px] py-2.5 px-4 rounded-xl bg-[#234B36] hover:bg-[#163A2B] text-white text-xs font-bold flex items-center justify-center transition">
                        Booking Tempat Lagi
                    </a>
                </div>
            </section>
        </div>

        {{-- Right Column: Digital receipt card with diagonal CAMPEASE watermark --}}
        <aside class="lg:col-span-5 lg:sticky lg:top-24 flex justify-center lg:justify-end">
            <article id="campease-receipt"
                     aria-label="Bukti Transaksi CampEase"
                     class="w-full max-w-md bg-white rounded-2xl border border-[#D4DFD8] shadow-sm overflow-hidden">
                <header class="px-5 py-3.5 border-b border-[#E3ECE6] bg-white flex items-center justify-between gap-3">
                    <h2 class="text-base font-extrabold text-[#163A2B] tracking-tight">Bukti Transaksi</h2>
                    <span class="inline-flex items-center gap-1.5 text-xs font-extrabold text-[#163A2B]">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M3 20h18L12 4 3 20z" />
                            <path d="M12 4v16" />
                        </svg>
                        <span>CampEase</span>
                    </span>
                </header>

                <div class="px-5 pt-6 pb-5"
                     style="background-color: #FFFFFF; background-image: url('data:image/svg+xml,{{ $watermarkSvg }}'); background-repeat: repeat; background-size: 220px 140px;">
                    <span class="sr-only">Watermark CAMPEASE</span>

                    <div class="flex flex-col items-center text-center pb-4">
                        <div class="w-16 h-16 rounded-full {{ $receiptRingBg }} flex items-center justify-center mb-2.5">
                            <div class="w-12 h-12 rounded-full {{ $receiptCircleBg }} text-white flex items-center justify-center shadow-xs">
                                <i class="fa-solid {{ $receiptIconClass }} text-xl" aria-hidden="true"></i>
                            </div>
                        </div>
                        <p class="text-sm font-extrabold text-[#163A2B]">{{ $receiptStatusTitle }}</p>
                        <p class="text-[11px] text-[#526058] mt-0.5">{{ $receiptTimestamp }}</p>
                        <p class="text-2xl font-black text-[#163A2B] tracking-tight tabular-nums mt-2">
                            {{ $amountReceiptHeader }}
                        </p>
                    </div>

                    <dl class="divide-y divide-[#E5ECE7] border-t border-b border-[#E5ECE7] text-[11px]">
                        @foreach($receiptRows as $row)
                            <div class="py-2.5 flex items-start justify-between gap-3">
                                <dt class="text-[#526058] font-medium shrink-0 max-w-[46%]">{{ $row['label'] }}</dt>
                                <dd class="text-right break-words min-w-0 flex items-center justify-end gap-1.5 {{ ! empty($row['strong']) ? 'font-black text-[#163A2B]' : 'font-bold text-gray-900' }} {{ ! empty($row['mono']) ? 'font-mono' : '' }} tabular-nums">
                                    @if(! empty($row['has_logo']) && $methodLogo)
                                        <span class="shrink-0 w-9 h-5 rounded bg-white border border-gray-200 px-1 flex items-center justify-center">
                                            <img src="{{ $methodLogo }}" alt="{{ $methodName }}" class="max-h-3.5 max-w-full w-auto h-auto object-contain">
                                        </span>
                                    @endif
                                    <span class="break-words">{{ $row['value'] }}</span>
                                </dd>
                            </div>
                        @endforeach
                    </dl>

                    <p class="text-[10px] text-[#526058] text-center mt-3.5">
                        Bukti pembayaran digital CampEase (Gunung Lestari Camping Ground)
                    </p>

                    <div id="receipt-download-error" role="alert" class="hidden mt-3 rounded-xl px-3 py-2 text-xs font-medium bg-red-50 border border-red-200 text-red-800"></div>

                    <button type="button"
                            id="download-receipt-png-btn"
                            class="mt-3.5 w-full min-h-[44px] py-2.5 px-4 rounded-full border-2 border-[#163A2B] bg-white hover:bg-[#163A2B] text-[#163A2B] hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#163A2B] disabled:opacity-60 disabled:cursor-not-allowed text-xs font-bold transition cursor-pointer inline-flex items-center justify-center gap-2">
                        <i class="fa-solid fa-download text-xs" aria-hidden="true"></i>
                        <span id="download-receipt-png-label">Download PNG</span>
                    </button>
                </div>
            </article>
        </aside>
    </div>
</div>

<script>
    (function setupReceiptPngDownload() {
        const btn = document.getElementById('download-receipt-png-btn');
        const label = document.getElementById('download-receipt-png-label');
        const errorBox = document.getElementById('receipt-download-error');
        const payload = @json($receiptPayload);

        if (!btn) return;

        function showError(msg) {
            if (!errorBox) return;
            errorBox.textContent = msg;
            errorBox.classList.remove('hidden');
        }

        function wrapText(ctx, text, maxWidth) {
            const words = String(text || '').split(/\s+/);
            const lines = [];
            let line = '';
            for (const word of words) {
                const candidate = line ? `${line} ${word}` : word;
                if (ctx.measureText(candidate).width <= maxWidth) {
                    line = candidate;
                } else {
                    if (line) lines.push(line);
                    line = word;
                }
            }
            if (line) lines.push(line);
            return lines.length ? lines : [''];
        }

        function loadImage(src) {
            return new Promise((resolve) => {
                if (!src) {
                    resolve(null);
                    return;
                }
                const img = new Image();
                img.onload = () => resolve(img);
                img.onerror = () => resolve(null);
                img.src = src;
            });
        }

        function drawWatermarkPattern(ctx, x, y, w, h) {
            ctx.save();
            ctx.beginPath();
            ctx.rect(x, y, w, h);
            ctx.clip();

            const tileW = 210;
            const tileH = 128;
            for (let ty = y - 60; ty < y + h + 80; ty += tileH) {
                const offsetX = (Math.floor((ty - y) / tileH) % 2 === 0) ? 0 : tileW / 2;
                for (let tx = x - 80 - offsetX; tx < x + w + 100; tx += tileW) {
                    ctx.save();
                    ctx.translate(tx + tileW / 2, ty + tileH / 2);
                    ctx.rotate(-24 * Math.PI / 180);
                    ctx.strokeStyle = 'rgba(22, 58, 43, 0.08)';
                    ctx.lineWidth = 2.2;
                    ctx.lineJoin = 'round';
                    ctx.beginPath();
                    ctx.moveTo(-78, 8);
                    ctx.lineTo(-66, -14);
                    ctx.lineTo(-54, 8);
                    ctx.closePath();
                    ctx.stroke();
                    ctx.beginPath();
                    ctx.moveTo(-66, -14);
                    ctx.lineTo(-66, 8);
                    ctx.stroke();

                    ctx.fillStyle = 'rgba(22, 58, 43, 0.08)';
                    ctx.font = '900 20px system-ui, -apple-system, "Segoe UI", sans-serif';
                    ctx.textAlign = 'left';
                    ctx.textBaseline = 'middle';
                    ctx.fillText('CAMPEASE', -46, -2);
                    ctx.restore();
                }
            }
            ctx.restore();
        }

        function drawStatusIcon(ctx, cx, cy, tone) {
            const palette = tone === 'paid'
                ? { ring: 'rgba(15, 118, 110, 0.15)', fill: '#0F766E' }
                : tone === 'cancelled'
                    ? { ring: 'rgba(190, 18, 60, 0.15)', fill: '#BE123C' }
                    : { ring: 'rgba(180, 83, 9, 0.15)', fill: '#B45309' };

            ctx.fillStyle = palette.ring;
            ctx.beginPath();
            ctx.arc(cx, cy, 42, 0, Math.PI * 2);
            ctx.fill();

            ctx.fillStyle = palette.fill;
            ctx.beginPath();
            ctx.arc(cx, cy, 30, 0, Math.PI * 2);
            ctx.fill();

            ctx.strokeStyle = '#FFFFFF';
            ctx.lineWidth = 5;
            ctx.lineCap = 'round';
            ctx.lineJoin = 'round';
            ctx.beginPath();
            if (tone === 'paid') {
                ctx.moveTo(cx - 12, cy + 1);
                ctx.lineTo(cx - 3, cy + 10);
                ctx.lineTo(cx + 13, cy - 9);
            } else if (tone === 'cancelled') {
                ctx.moveTo(cx - 10, cy - 10);
                ctx.lineTo(cx + 10, cy + 10);
                ctx.moveTo(cx + 10, cy - 10);
                ctx.lineTo(cx - 10, cy + 10);
            } else {
                ctx.moveTo(cx, cy - 11);
                ctx.lineTo(cx, cy + 2);
                ctx.lineTo(cx + 9, cy + 7);
            }
            ctx.stroke();
        }

        // Render on a 2x canvas instead of DOM capture so watermarks and fonts stay crisp without external libs.
        async function buildReceiptPngBlob() {
            const scale = 2;
            const width = 460;
            const padX = 28;
            const headerH = 58;
            const statusBlockH = 186;
            const footerH = 66;
            const valueMaxW = width - padX * 2 - 150;

            const measureCanvas = document.createElement('canvas');
            const mCtx = measureCanvas.getContext('2d');
            const preparedRows = payload.rows.map((row) => {
                mCtx.font = row.strong
                    ? '900 13px system-ui, -apple-system, "Segoe UI", sans-serif'
                    : (row.mono ? '700 13px ui-monospace, SFMono-Regular, Menlo, monospace' : '700 13px system-ui, -apple-system, "Segoe UI", sans-serif');
                const logoReserve = (row.hasLogo && payload.methodLogo) ? 44 : 0;
                const lines = wrapText(mCtx, row.value, valueMaxW - logoReserve);
                const rowH = Math.max(40, lines.length * 18 + 20);
                return { ...row, lines, rowH };
            });

            const rowsTotalH = preparedRows.reduce((sum, r) => sum + r.rowH, 0);
            const height = headerH + statusBlockH + rowsTotalH + footerH;

            const canvas = document.createElement('canvas');
            canvas.width = width * scale;
            canvas.height = height * scale;
            const ctx = canvas.getContext('2d');
            ctx.scale(scale, scale);

            ctx.fillStyle = '#FFFFFF';
            ctx.fillRect(0, 0, width, height);

            // Watermark covers only the receipt body beneath the header bar.
            drawWatermarkPattern(ctx, 0, headerH, width, height - headerH);

            ctx.fillStyle = '#FFFFFF';
            ctx.fillRect(0, 0, width, headerH);
            ctx.strokeStyle = '#E3ECE6';
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.moveTo(0, headerH);
            ctx.lineTo(width, headerH);
            ctx.stroke();

            ctx.fillStyle = '#163A2B';
            ctx.font = '800 17px system-ui, -apple-system, "Segoe UI", sans-serif';
            ctx.textAlign = 'left';
            ctx.textBaseline = 'middle';
            ctx.fillText(payload.title, padX, headerH / 2);

            ctx.strokeStyle = '#163A2B';
            ctx.lineWidth = 2;
            ctx.lineJoin = 'round';
            const tentX = width - padX - 82;
            const tentY = headerH / 2 + 6;
            ctx.beginPath();
            ctx.moveTo(tentX - 8, tentY);
            ctx.lineTo(tentX, tentY - 12);
            ctx.lineTo(tentX + 8, tentY);
            ctx.closePath();
            ctx.stroke();
            ctx.beginPath();
            ctx.moveTo(tentX, tentY - 12);
            ctx.lineTo(tentX, tentY);
            ctx.stroke();
            ctx.font = '800 13px system-ui, -apple-system, "Segoe UI", sans-serif';
            ctx.textAlign = 'right';
            ctx.fillText('CampEase', width - padX, headerH / 2);

            const cx = width / 2;
            drawStatusIcon(ctx, cx, headerH + 62, payload.statusTone);

            ctx.textAlign = 'center';
            ctx.fillStyle = '#163A2B';
            ctx.font = '800 17px system-ui, -apple-system, "Segoe UI", sans-serif';
            ctx.fillText(payload.statusTitle, cx, headerH + 124);

            ctx.fillStyle = '#526058';
            ctx.font = '500 12px system-ui, -apple-system, "Segoe UI", sans-serif';
            ctx.fillText(payload.timestamp, cx, headerH + 144);

            ctx.fillStyle = '#163A2B';
            ctx.font = '900 25px system-ui, -apple-system, "Segoe UI", sans-serif';
            ctx.fillText(payload.amountHeader, cx, headerH + 172);

            const logoImg = await loadImage(payload.methodLogo);
            let y = headerH + statusBlockH;

            ctx.strokeStyle = '#E5ECE7';
            ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.moveTo(padX, y);
            ctx.lineTo(width - padX, y);
            ctx.stroke();

            for (const row of preparedRows) {
                const centerY = y + row.rowH / 2;

                ctx.textAlign = 'left';
                ctx.textBaseline = 'middle';
                ctx.fillStyle = '#526058';
                ctx.font = '500 12.5px system-ui, -apple-system, "Segoe UI", sans-serif';
                ctx.fillText(row.label, padX, centerY);

                ctx.textAlign = 'right';
                ctx.fillStyle = row.strong ? '#163A2B' : '#111827';
                ctx.font = row.strong
                    ? '900 13px system-ui, -apple-system, "Segoe UI", sans-serif'
                    : (row.mono ? '700 13px ui-monospace, SFMono-Regular, Menlo, monospace' : '700 13px system-ui, -apple-system, "Segoe UI", sans-serif');

                const lineHeight = 18;
                const firstLineY = centerY - ((row.lines.length - 1) * lineHeight) / 2;
                row.lines.forEach((lineText, idx) => {
                    ctx.fillText(lineText, width - padX, firstLineY + idx * lineHeight);
                });

                if (row.hasLogo && logoImg && logoImg.naturalWidth > 0 && logoImg.naturalHeight > 0) {
                    const widestLine = Math.max(...row.lines.map((lineText) => ctx.measureText(lineText).width), 0);
                    const boxW = 36;
                    const boxH = 22;
                    const boxX = width - padX - widestLine - boxW - 8;
                    const boxY = centerY - boxH / 2;
                    ctx.fillStyle = '#FFFFFF';
                    ctx.strokeStyle = '#E5E7EB';
                    ctx.lineWidth = 1;
                    ctx.fillRect(boxX, boxY, boxW, boxH);
                    ctx.strokeRect(boxX, boxY, boxW, boxH);

                    const ratio = Math.min((boxW - 6) / logoImg.naturalWidth, (boxH - 6) / logoImg.naturalHeight);
                    const drawW = logoImg.naturalWidth * ratio;
                    const drawH = logoImg.naturalHeight * ratio;
                    ctx.drawImage(logoImg, boxX + (boxW - drawW) / 2, boxY + (boxH - drawH) / 2, drawW, drawH);
                }

                y += row.rowH;
                ctx.strokeStyle = '#E5ECE7';
                ctx.lineWidth = 1;
                ctx.beginPath();
                ctx.moveTo(padX, y);
                ctx.lineTo(width - padX, y);
                ctx.stroke();
            }

            ctx.textAlign = 'center';
            ctx.fillStyle = '#526058';
            ctx.font = '500 11px system-ui, -apple-system, "Segoe UI", sans-serif';
            ctx.fillText(payload.footer, cx, y + footerH / 2);

            return new Promise((resolve) => {
                canvas.toBlob((blob) => resolve(blob), 'image/png');
            });
        }

        btn.addEventListener('click', async () => {
            if (errorBox) errorBox.classList.add('hidden');
            btn.disabled = true;
            label.textContent = 'Menyiapkan PNG...';
            try {
                const blob = await buildReceiptPngBlob();
                if (!blob) {
                    throw new Error('Gagal membuat file gambar PNG.');
                }
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.download = payload.filename;
                document.body.appendChild(link);
                link.click();
                link.remove();
                setTimeout(() => URL.revokeObjectURL(url), 1000);
            } catch (_) {
                showError('Gagal mengunduh bukti pembayaran PNG. Silakan coba lagi.');
            } finally {
                btn.disabled = false;
                label.textContent = 'Download PNG';
            }
        });
    })();
</script>

@if($canResumeMidtrans)
    <script src="{{ $midtransSnapJsUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
    <script>
        (function setupDetailMidtransActions() {
            const snapToken = @json($spotBooking->midtrans_snap_token);
            const orderId = @json($spotBooking->midtrans_order_id ?? $spotBooking->booking_code);
            const statusEndpoint = @json(route('midtrans.status'));
            const csrfToken = @json(csrf_token());

            const payBtn = document.getElementById('detail-pay-now-btn');
            const checkBtn = document.getElementById('detail-check-status-btn');
            const checkLabel = document.getElementById('detail-check-status-label');
            const feedback = document.getElementById('detail-payment-feedback');

            function showFeedback(text, tone) {
                if (!feedback) return;
                feedback.textContent = text;
                feedback.className = 'rounded-xl px-3.5 py-2.5 text-xs font-medium ' +
                    (tone === 'error'
                        ? 'bg-red-50 border border-red-200 text-red-800'
                        : 'bg-amber-50 border border-amber-200 text-amber-900');
            }

            async function checkStatus() {
                if (!checkBtn) return;
                checkBtn.disabled = true;
                checkLabel.textContent = 'Memeriksa...';
                try {
                    const res = await fetch(statusEndpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ order_id: orderId }),
                    });
                    const data = await res.json();
                    if (data.status === 'Confirmed' || data.status === 'Cancelled') {
                        window.location.reload();
                        return;
                    }
                    showFeedback('Pembayaran masih menunggu konfirmasi. Silakan selesaikan pembayaran lalu cek kembali.', 'warn');
                } catch (_) {
                    showFeedback('Gagal memeriksa status pembayaran. Silakan coba lagi.', 'error');
                } finally {
                    checkBtn.disabled = false;
                    checkLabel.textContent = 'Cek Status Pembayaran';
                }
            }

            payBtn?.addEventListener('click', () => {
                if (typeof window.snap !== 'undefined' && snapToken) {
                    window.snap.pay(snapToken, {
                        onSuccess: () => checkStatus(),
                        onPending: () => checkStatus(),
                        onError: () => showFeedback('Pembayaran gagal diproses. Silakan coba lagi.', 'error'),
                        onClose: () => {},
                    });
                } else {
                    showFeedback('Popup pembayaran Midtrans belum siap. Silakan muat ulang halaman.', 'error');
                }
            });

            checkBtn?.addEventListener('click', checkStatus);
        })();
    </script>
@endif
@endsection
