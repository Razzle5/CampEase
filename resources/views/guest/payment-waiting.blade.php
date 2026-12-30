@extends('layouts.app')

@section('title', 'Menunggu Pembayaran - CampEase')

@section('content')
@php
    $methodLabels = [
        'transfer_bank' => ['title' => 'Transfer Bank', 'provider' => 'Bank BCA', 'account' => '1234 5678 9012', 'hint' => 'Silakan transfer ke rekening berikut:'],
        'e_wallet' => ['title' => 'E-Wallet', 'provider' => 'GoPay / OVO / DANA', 'account' => '0812 3456 7890', 'hint' => 'Silakan kirim saldo ke nomor berikut:'],
        'virtual_account' => ['title' => 'Virtual Account', 'provider' => 'BCA Virtual Account', 'account' => '8801 0812 3456 7890', 'hint' => 'Silakan bayar ke nomor Virtual Account berikut:'],
        'qris' => ['title' => 'QRIS CampEase', 'provider' => 'QRIS All Payment', 'account' => 'ID-CAMPEASE-' . $waiting['unique_code'], 'hint' => 'Silakan scan atau masukkan kode QRIS berikut:'],
    ];
    $payInfo = $methodLabels[$waiting['payment_method']] ?? $methodLabels['transfer_bank'];
@endphp

<div class="min-h-screen py-8 sm:py-10 bg-[#0D2914]/5">
    <div class="max-w-lg mx-auto px-4">
        <div class="bg-white rounded-3xl shadow-2xl border border-gray-200 overflow-hidden">

            {{-- Dark Green Top Brand Bar --}}
            <div class="bg-[#1B4A24] text-white px-6 py-4 flex items-center gap-3">
                <div class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 20h18L12 4 3 20z" />
                        <path d="M12 4v16" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-base font-extrabold leading-tight">CampEase</h1>
                    <p class="text-[11px] text-emerald-100/80">Camping Lebih Mudah</p>
                </div>
            </div>

            <div class="p-5 sm:p-6 space-y-5">
                {{-- Header: Pembayaran Menunggu --}}
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-[#DCF4E0] text-[#184B20] flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-clock-rotate-left text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-extrabold text-gray-900">Pembayaran Menunggu</h2>
                        <p class="text-xs text-gray-500">Selesaikan pembayaran Anda sebelum waktu habis.</p>
                    </div>
                </div>

                {{-- Countdown & Total Box --}}
                <div class="bg-[#ECF8EE] border border-[#BFE7C7] rounded-2xl p-4 grid grid-cols-2 items-center gap-3">
                    <div class="flex items-center gap-2.5 border-r border-[#CDECD3] pr-3">
                        <i class="fa-regular fa-clock text-[#184B20] text-lg"></i>
                        <div>
                            <span class="block text-[10px] text-gray-500">Batas Waktu Pembayaran</span>
                            <span id="payment-countdown" class="text-lg font-black text-[#144525] font-mono">00:15:00</span>
                        </div>
                    </div>
                    <div class="pl-2">
                        <span class="block text-[10px] text-gray-500">Total Pembayaran</span>
                        <span class="text-lg font-black text-[#144525]">Rp{{ number_format($waiting['grand_total'], 0, ',', '.') }}</span>
                    </div>
                </div>

                {{-- Payment Account Card --}}
                @if(!empty($waiting['snap_token']))
                    <div class="border border-gray-200 rounded-2xl p-4 space-y-3">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-shield-halved text-[#184B20] text-base"></i>
                            <div>
                                <h3 class="text-xs font-extrabold text-gray-900">{{ $waiting['payment_method_name'] ?? 'Pembayaran Midtrans' }}</h3>
                                <p class="text-[11px] text-gray-500">Kode Pesanan: <strong>{{ $waiting['midtrans_order_id'] ?? $waiting['booking_code'] }}</strong></p>
                            </div>
                        </div>

                        <div id="midtrans-status-feedback" class="hidden rounded-xl px-3 py-2 text-[11px] font-medium"></div>

                        <div class="space-y-2">
                            <button type="button" id="reopen-snap-btn"
                                    class="w-full py-3 px-4 rounded-xl bg-[#184B20] hover:bg-[#113617] text-white text-xs font-bold shadow-sm transition cursor-pointer flex items-center justify-center gap-2">
                                <i class="fa-regular fa-credit-card"></i>
                                <span>Lanjutkan Pembayaran Midtrans</span>
                            </button>

                            <button type="button" id="check-midtrans-status-btn"
                                    class="w-full py-2.5 px-4 rounded-xl border border-[#184B20] text-[#184B20] hover:bg-[#ECF8EE] text-xs font-bold transition cursor-pointer flex items-center justify-center gap-2">
                                <i class="fa-solid fa-rotate"></i>
                                <span id="check-status-label">Cek Status Pembayaran</span>
                            </button>
                        </div>

                        @if(!empty($waiting['snap_redirect_url']))
                            <a href="{{ $waiting['snap_redirect_url'] }}" target="_blank" rel="noopener noreferrer"
                               class="block text-center text-[11px] font-semibold text-[#184B20] hover:underline">
                                Buka halaman pembayaran di tab baru &rarr;
                            </a>
                        @endif

                        <div class="bg-[#ECF8EE] border border-[#CDECD3] rounded-xl p-3 text-[11px] text-[#14652A] space-y-1">
                            <p>&bull; Kode Booking: <strong class="text-[#144525]">{{ $waiting['booking_code'] }}</strong> (Spot {{ $waiting['spot_code'] }})</p>
                            <p>&bull; Status pesanan akan otomatis menjadi <strong>Confirmed</strong> segera setelah Midtrans mengonfirmasi pembayaran Anda.</p>
                        </div>
                    </div>
                @else
                    <div class="border border-gray-200 rounded-2xl p-4 space-y-3">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-building-columns text-[#184B20] text-base"></i>
                            <div>
                                <h3 class="text-xs font-extrabold text-gray-900">{{ $payInfo['title'] }}</h3>
                                <p class="text-[11px] text-gray-500">{{ $payInfo['hint'] }}</p>
                            </div>
                        </div>

                        <div class="bg-gray-50 border border-gray-200 rounded-xl p-3 flex items-center justify-between gap-2">
                            <div>
                                <span class="block text-[11px] text-gray-500">{{ $payInfo['provider'] }}</span>
                                <span id="account-number-text" class="text-sm font-extrabold text-gray-900 tracking-wide">{{ $payInfo['account'] }}</span>
                            </div>
                            <button type="button" onclick="copyAccountNumber(this)"
                                    class="px-3 py-1.5 rounded-lg border border-gray-300 bg-white hover:bg-gray-100 text-xs font-semibold text-gray-700 transition cursor-pointer flex items-center gap-1.5">
                                <i class="fa-regular fa-copy"></i>
                                <span>Salin</span>
                            </button>
                        </div>

                        <div class="bg-[#ECF8EE] border border-[#CDECD3] rounded-xl p-3 text-[11px] text-[#14652A] space-y-1">
                            <p>&bull; Pastikan nominal transfer sesuai dengan total pembayaran.</p>
                            <p>&bull; Gunakan kode unik: <strong class="font-extrabold text-[#144525]">{{ $waiting['unique_code'] }}</strong> (Kode Booking: <strong>{{ $waiting['booking_code'] }}</strong>)</p>
                            <p>&bull; Reservasi tempat &amp; sewa peralatan Anda sudah tercatat di menu <strong>Booking Saya</strong>.</p>
                        </div>
                    </div>
                @endif

                {{-- Cara Pembayaran 3 Steps --}}
                <div>
                    <h3 class="text-xs font-extrabold text-gray-900 mb-3">Cara Pembayaran</h3>
                    <div class="grid grid-cols-3 gap-2 text-center text-[10px] text-gray-600">
                        <div class="flex flex-col items-center gap-1.5">
                            <span class="w-5 h-5 rounded-full bg-[#184B20] text-white font-bold flex items-center justify-center text-[10px]">1</span>
                            <i class="fa-solid fa-mobile-screen-button text-lg text-[#184B20]"></i>
                            <span>Buka aplikasi mobile banking</span>
                        </div>
                        <div class="flex flex-col items-center gap-1.5">
                            <span class="w-5 h-5 rounded-full bg-[#184B20] text-white font-bold flex items-center justify-center text-[10px]">2</span>
                            <i class="fa-solid fa-qrcode text-lg text-[#184B20]"></i>
                            <span>Lakukan transfer ke rekening di atas</span>
                        </div>
                        <div class="flex flex-col items-center gap-1.5">
                            <span class="w-5 h-5 rounded-full bg-[#184B20] text-white font-bold flex items-center justify-center text-[10px]">3</span>
                            <i class="fa-regular fa-circle-check text-lg text-[#184B20]"></i>
                            <span>Tunggu konfirmasi pembayaran</span>
                        </div>
                    </div>
                </div>

                {{-- Customer Service Link --}}
                <a href="https://wa.me/6281234567890?text={{ urlencode('Halo Admin CampEase, saya ingin konfirmasi pembayaran untuk kode booking ' . $waiting['booking_code']) }}"
                   target="_blank" rel="noopener noreferrer"
                   class="w-full py-2.5 px-4 rounded-xl bg-[#ECF8EE] hover:bg-[#DCF4E0] text-[#144525] text-xs font-bold flex items-center justify-center gap-2 transition">
                    <i class="fa-regular fa-circle-question"></i>
                    <span>Butuh bantuan? Hubungi Customer Service &rsaquo;</span>
                </a>

                {{-- Kembali ke Aplikasi (Ke Booking Saya) --}}
                <a href="{{ route('booking.index') }}"
                   class="w-full py-3 px-4 rounded-full border-2 border-[#184B20] text-[#184B20] hover:bg-[#184B20] hover:text-white text-xs font-extrabold flex items-center justify-center gap-2 transition">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Kembali ke Aplikasi (Lihat Booking Saya)</span>
                </a>
            </div>
        </div>
    </div>
</div>

@if(!empty($midtransEnabled) && !empty($waiting['snap_token']))
    <script src="{{ $midtransSnapJsUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
@endif

<script>
    function copyAccountNumber(btn) {
        const el = document.getElementById('account-number-text');
        if (!el) return;
        const text = el.textContent.trim();
        navigator.clipboard?.writeText(text);
        const span = btn.querySelector('span');
        span.textContent = 'Disalin!';
        setTimeout(() => { span.textContent = 'Salin'; }, 1500);
    }

    (function startCountdown() {
        const expiresAt = {{ (int) $waiting['expires_at'] }} * 1000;
        const el = document.getElementById('payment-countdown');

        function tick() {
            const diff = Math.max(0, Math.floor((expiresAt - Date.now()) / 1000));
            const h = String(Math.floor(diff / 3600)).padStart(2, '0');
            const m = String(Math.floor((diff % 3600) / 60)).padStart(2, '0');
            const s = String(diff % 60).padStart(2, '0');
            el.textContent = `${h}:${m}:${s}`;
            if (diff > 0) setTimeout(tick, 1000);
        }
        tick();
    })();

    @if(!empty($waiting['snap_token']))
    (function setupMidtransWaiting() {
        const snapToken = @json($waiting['snap_token']);
        const redirectFallback = @json($waiting['snap_redirect_url'] ?? '');
        const orderId = @json($waiting['midtrans_order_id'] ?? $waiting['booking_code']);
        const statusEndpoint = @json(route('midtrans.status'));
        const csrfToken = @json(csrf_token());

        const reopenBtn = document.getElementById('reopen-snap-btn');
        const checkBtn = document.getElementById('check-midtrans-status-btn');
        const checkLabel = document.getElementById('check-status-label');
        const feedback = document.getElementById('midtrans-status-feedback');

        function showFeedback(text, tone) {
            feedback.textContent = text;
            feedback.className = 'rounded-xl px-3 py-2 text-[11px] font-medium ' +
                (tone === 'error'
                    ? 'bg-red-50 border border-red-200 text-red-700'
                    : 'bg-amber-50 border border-amber-200 text-amber-800');
        }

        async function checkStatus(redirectOnPending) {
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
                if (data.status === 'Confirmed' || data.status === 'Cancelled' || redirectOnPending) {
                    window.location.href = data.redirect_url || @json(route('booking.index'));
                    return;
                }
                showFeedback('Pembayaran masih menunggu. Selesaikan pembayaran terlebih dahulu lalu cek kembali.', 'warn');
            } catch (_) {
                showFeedback('Gagal memeriksa status pembayaran. Silakan coba lagi.', 'error');
            } finally {
                checkBtn.disabled = false;
                checkLabel.textContent = 'Cek Status Pembayaran';
            }
        }

        reopenBtn?.addEventListener('click', () => {
            if (typeof window.snap !== 'undefined' && snapToken) {
                window.snap.pay(snapToken, {
                    onSuccess: () => checkStatus(true),
                    onPending: () => checkStatus(false),
                    onError: () => showFeedback('Pembayaran gagal diproses. Silakan coba metode lain.', 'error'),
                    onClose: () => {},
                });
            } else if (redirectFallback) {
                window.location.href = redirectFallback;
            }
        });

        checkBtn?.addEventListener('click', () => checkStatus(false));
    })();
    @endif
</script>
@endsection
