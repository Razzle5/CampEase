@extends('layouts.app')

@section('title', 'Detail Reservasi Spot ' . $spotBooking->booking_code . ' - CampEase')

@section('content')
@php
    $badgeClass = match ($spotBooking->status) {
        'Confirmed', 'Checked In', 'Checked Out', 'Completed', 'Selesai' => 'bg-emerald-100 text-emerald-900 border-emerald-300',
        'Cancelled', 'Rejected' => 'bg-rose-100 text-rose-900 border-rose-300',
        default => 'bg-amber-100 text-amber-900 border-amber-300',
    };
    $isPaid = in_array($spotBooking->status, ['Confirmed', 'Checked In', 'Checked Out', 'Completed', 'Selesai'], true)
        || ! empty($spotBooking->paid_at);
    $isCancelled = in_array($spotBooking->status, ['Cancelled', 'Rejected'], true);
    $paymentStatusLabel = $isPaid ? 'Lunas (Terverifikasi)' : ($isCancelled ? 'Dibatalkan / Kedaluwarsa' : 'Menunggu Pembayaran');
    $paymentStatusClass = $isPaid
        ? 'bg-emerald-100 text-emerald-900 border-emerald-300'
        : ($isCancelled ? 'bg-rose-100 text-rose-900 border-rose-300' : 'bg-amber-100 text-amber-900 border-amber-300');
    $paymentStatusIcon = $isPaid ? 'fa-circle-check' : ($isCancelled ? 'fa-circle-xmark' : 'fa-clock');

    $spotSubtotal = (float) $spotBooking->spot_price_per_night * (int) $spotBooking->duration_nights;
    $guestSubtotal = (int) $spotBooking->guest_count * (float) $spotBooking->guest_fee_per_person * (int) $spotBooking->duration_nights;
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
    $methodName = $paymentMethodInfo['name']
        ?? ($txTypeLabels[$rawPaymentType] ?? ($spotBooking->payment_method ? strtoupper(str_replace('_', ' ', $spotBooking->payment_method)) : 'Midtrans Snap'));
    $methodLogo = $paymentMethodInfo['logo'] ?? null;
    $canResumeMidtrans = ! $isPaid && ! $isCancelled && ! empty($spotBooking->midtrans_snap_token) && ! empty($midtransEnabled);
@endphp

<div class="bg-[#163A2B] text-white py-10">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('booking.index') }}" class="print:hidden inline-flex items-center gap-1.5 text-xs text-emerald-200 hover:text-white mb-2">
                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                <span>Kembali ke Riwayat Booking</span>
            </a>
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight">
                Detail Reservasi {{ $spotBooking->booking_code }}
            </h1>
            <p class="text-xs text-emerald-100/90 mt-1">
                Gunung Lestari Camping Ground &bull; Camping {{ $spotBooking->area_code }} &bull; Tenda {{ $spotBooking->spot_code }}
            </p>
        </div>
        <div class="flex items-center gap-2 self-start sm:self-center">
            <button type="button" onclick="window.print()"
                    class="print:hidden py-2 px-3.5 rounded-xl bg-white/15 hover:bg-white/25 text-xs font-bold text-white border border-white/25 transition cursor-pointer inline-flex items-center gap-1.5">
                <i class="fa-solid fa-print text-xs" aria-hidden="true"></i>
                <span>Cetak Bukti</span>
            </button>
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-extrabold border {{ $badgeClass }}">
                <i class="fa-solid fa-campground" aria-hidden="true"></i>
                <span>{{ $spotBooking->status }}</span>
            </span>
        </div>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Left Column: Reservation & Payment Proof Details --}}
        <div class="lg:col-span-2 space-y-6">
            {{-- Bukti & Detail Pembayaran --}}
            <section class="bg-white rounded-3xl p-6 border border-gray-200 shadow-xs" id="bukti-pembayaran">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-gray-100 mb-5">
                    <div>
                        <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider flex items-center gap-2">
                            <i class="fa-solid fa-receipt text-[#163A2B]" aria-hidden="true"></i>
                            <span>Detail Bukti Pembayaran</span>
                        </h2>
                        <p class="text-xs text-gray-600 mt-0.5">Ringkasan transaksi resmi yang tercatat pada sistem CampEase.</p>
                    </div>
                    <span class="self-start sm:self-center inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold border {{ $paymentStatusClass }}">
                        <i class="fa-solid {{ $paymentStatusIcon }}" aria-hidden="true"></i>
                        <span>{{ $paymentStatusLabel }}</span>
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="p-3.5 rounded-2xl bg-[#F3F8F4] border border-[#CFE6D4] flex items-center gap-3">
                        @if($methodLogo)
                            <span class="shrink-0 w-14 h-9 rounded-lg bg-white border border-gray-200 px-1.5 py-1 flex items-center justify-center">
                                <img src="{{ $methodLogo }}" alt="{{ $methodName }}" class="max-h-6 max-w-full w-auto h-auto object-contain">
                            </span>
                        @else
                            <span class="shrink-0 w-10 h-10 rounded-lg bg-[#163A2B] text-white flex items-center justify-center">
                                <i class="fa-regular fa-credit-card" aria-hidden="true"></i>
                            </span>
                        @endif
                        <div class="min-w-0">
                            <span class="block text-[10px] font-semibold uppercase tracking-wide text-gray-600">Metode Pembayaran</span>
                            <span class="block text-sm font-extrabold text-gray-900 truncate">{{ $methodName }}</span>
                        </div>
                    </div>

                    <div class="p-3.5 rounded-2xl bg-gray-50 border border-gray-200">
                        <span class="block text-[10px] font-semibold uppercase tracking-wide text-gray-600">Total Pembayaran</span>
                        <span class="block text-lg font-black text-[#163A2B] tabular-nums">
                            Rp {{ number_format($grandTotalPaid, 0, ',', '.') }}
                        </span>
                    </div>

                    <div>
                        <span class="block text-[10px] font-semibold uppercase tracking-wide text-gray-500">Order ID / Kode Referensi</span>
                        <span class="block text-sm font-bold text-gray-900 font-mono mt-0.5">{{ $spotBooking->midtrans_order_id ?? $spotBooking->booking_code }}</span>
                    </div>

                    <div>
                        <span class="block text-[10px] font-semibold uppercase tracking-wide text-gray-500">Waktu Pembayaran</span>
                        <span class="block text-sm font-bold text-gray-900 mt-0.5">
                            @if($spotBooking->paid_at)
                                {{ $spotBooking->paid_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                            @else
                                Belum dibayar
                            @endif
                        </span>
                    </div>

                    @if($rawTxStatus !== '')
                        <div>
                            <span class="block text-[10px] font-semibold uppercase tracking-wide text-gray-500">Status Transaksi Midtrans</span>
                            <span class="block text-xs font-bold text-gray-900 mt-0.5">{{ $txStatusLabels[$rawTxStatus] ?? ucfirst($rawTxStatus) }}</span>
                        </div>
                    @endif

                    @if($rawPaymentType !== '')
                        <div>
                            <span class="block text-[10px] font-semibold uppercase tracking-wide text-gray-500">Kanal Pembayaran</span>
                            <span class="block text-xs font-bold text-gray-900 mt-0.5">{{ $txTypeLabels[$rawPaymentType] ?? strtoupper(str_replace('_', ' ', $rawPaymentType)) }}</span>
                        </div>
                    @endif
                </div>

                @if($isPaid)
                    <div class="mt-4 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 flex items-start gap-2">
                        <i class="fa-solid fa-shield-halved mt-0.5 shrink-0" aria-hidden="true"></i>
                        <span>Pembayaran telah terverifikasi lunas. Simpan atau cetak halaman ini sebagai bukti saat check-in di Basecamp Gunung Lestari.</span>
                    </div>
                @endif

                @if($canResumeMidtrans)
                    <div id="detail-payment-feedback" class="hidden mt-4 rounded-xl px-3.5 py-2.5 text-xs font-medium"></div>
                    <div class="print:hidden mt-4 flex flex-col sm:flex-row gap-2.5">
                        <button type="button" id="detail-pay-now-btn"
                                class="flex-1 py-2.5 px-4 rounded-xl bg-[#184B20] hover:bg-[#113617] text-white text-xs font-bold transition cursor-pointer inline-flex items-center justify-center gap-2">
                            <i class="fa-regular fa-credit-card" aria-hidden="true"></i>
                            <span>Lanjutkan Pembayaran</span>
                        </button>
                        <button type="button" id="detail-check-status-btn"
                                class="flex-1 py-2.5 px-4 rounded-xl border border-[#184B20] text-[#184B20] hover:bg-[#ECF8EE] text-xs font-bold transition cursor-pointer inline-flex items-center justify-center gap-2">
                            <i class="fa-solid fa-rotate" aria-hidden="true"></i>
                            <span id="detail-check-status-label">Cek Status Pembayaran</span>
                        </button>
                    </div>
                @endif
            </section>

            {{-- Informasi Tempat & Jadwal --}}
            <div class="bg-white rounded-3xl p-6 border border-gray-200 shadow-xs">
                <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider pb-3 border-b border-gray-100 mb-4">
                    Informasi Tempat &amp; Jadwal
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-100">
                        <span class="text-gray-600 block">Kode Tempat Camping</span>
                        <span class="text-lg font-extrabold text-[#163A2B]">{{ $spotBooking->spot_code }}</span>
                        <span class="block text-[11px] text-gray-700 mt-0.5">Area Camping {{ $spotBooking->area_code }}</span>
                    </div>
                    <div class="p-4 rounded-2xl bg-gray-50 border border-gray-200">
                        <span class="text-gray-600 block">Durasi &amp; Pengunjung</span>
                        <span class="text-sm font-bold text-gray-900 block mt-0.5">{{ $spotBooking->duration_nights }} Malam &bull; {{ $spotBooking->guest_count }} Orang</span>
                        <span class="block text-[11px] text-gray-700 mt-0.5">Dibuat: {{ $spotBooking->created_at->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</span>
                    </div>
                    <div>
                        <span class="text-gray-500 font-semibold uppercase text-[10px] block">Tanggal Check-In</span>
                        <span class="text-sm font-bold text-gray-900">{{ $spotBooking->check_in->format('d M Y') }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 font-semibold uppercase text-[10px] block">Tanggal Check-Out</span>
                        <span class="text-sm font-bold text-gray-900">{{ $spotBooking->check_out->format('d M Y') }}</span>
                    </div>
                </div>
            </div>

            {{-- Data Pemesan --}}
            <div class="bg-white rounded-3xl p-6 border border-gray-200 shadow-xs">
                <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider pb-3 border-b border-gray-100 mb-4">
                    Data Pemesan
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-gray-500 font-semibold uppercase text-[10px] block">Nama Lengkap</span>
                        <span class="text-sm font-bold text-gray-900">{{ $spotBooking->customer_name }}</span>
                    </div>
                    <div>
                        <span class="text-gray-500 font-semibold uppercase text-[10px] block">Nomor WhatsApp</span>
                        <span class="text-sm font-bold text-gray-900">{{ $spotBooking->whatsapp_number }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Cost Breakdown Card --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-3xl p-6 border border-gray-200 shadow-sm space-y-4 lg:sticky lg:top-24">
                <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wider pb-3 border-b border-gray-100">
                    Rincian Biaya
                </h2>

                <div class="space-y-2.5 text-xs text-gray-700">
                    <div class="flex justify-between gap-2">
                        <span>Harga Tempat ({{ $spotBooking->duration_nights }} mlm)</span>
                        <span class="font-semibold text-gray-900 tabular-nums shrink-0">Rp {{ number_format($spotSubtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span>Biaya Pengunjung ({{ $spotBooking->guest_count }} org)</span>
                        <span class="font-semibold text-gray-900 tabular-nums shrink-0">Rp {{ number_format($guestSubtotal, 0, ',', '.') }}</span>
                    </div>

                    @if($linkedRental && count($linkedRental->items ?? []) > 0)
                        <div class="pt-2.5 border-t border-gray-100 space-y-2">
                            <span class="block text-[10px] font-bold uppercase tracking-wide text-gray-500">Sewa Peralatan ({{ $linkedRental->rental_code }})</span>
                            @foreach($linkedRental->items as $item)
                                <div class="flex justify-between gap-2">
                                    <span>{{ $item['name'] ?? 'Alat' }} ({{ $item['qty'] ?? 1 }} &times; {{ $linkedRental->duration_nights }} mlm)</span>
                                    <span class="font-semibold text-gray-900 tabular-nums shrink-0">
                                        Rp {{ number_format(((float) ($item['price'] ?? 0)) * ((int) ($item['qty'] ?? 1)) * ((int) $linkedRental->duration_nights), 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                            @if($deliveryFee > 0)
                                <div class="flex justify-between gap-2">
                                    <span>Biaya Pengantaran</span>
                                    <span class="font-semibold text-gray-900 tabular-nums shrink-0">Rp {{ number_format($deliveryFee, 0, ',', '.') }}</span>
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="pt-3 border-t border-gray-200 flex justify-between items-baseline">
                        <span class="text-sm font-bold text-gray-900">{{ $isPaid ? 'Total Dibayar' : 'Total Tagihan' }}</span>
                        <span class="text-xl font-black text-[#163A2B] tabular-nums">Rp {{ number_format($grandTotalPaid, 0, ',', '.') }}</span>
                    </div>
                </div>

                @if(! $isCancelled && ! in_array($spotBooking->status, ['Checked In', 'Checked Out', 'Completed', 'Selesai'], true))
                    <form action="{{ route('booking.spot.cancel', $spotBooking->id) }}" method="POST" class="print:hidden" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan reservasi ini?')">
                        @csrf
                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl border border-rose-200 text-rose-700 hover:bg-rose-50 text-xs font-bold transition cursor-pointer">
                            Batalkan Reservasi
                        </button>
                    </form>
                @endif

                <a href="{{ route('guest.booking') }}" class="print:hidden block w-full py-2.5 px-4 rounded-xl bg-[#234B36] hover:bg-[#163A2B] text-white text-xs font-bold text-center transition">
                    Booking Tempat Lagi
                </a>
            </div>
        </div>
    </div>
</div>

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
                feedback.className = 'mt-4 rounded-xl px-3.5 py-2.5 text-xs font-medium ' +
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
