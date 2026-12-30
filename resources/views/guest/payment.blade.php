@extends('layouts.app')

@section('title', 'Form Pembayaran - CampEase')

@section('content')
@php
    $defaultMethodKey = 'other_qris';
    $defaultMethodName = 'QRIS';
    $allMethodCount = 0;
    if (! empty($midtransEnabled) && ! empty($paymentMethodGroups)) {
        foreach ($paymentMethodGroups as $grp) {
            $allMethodCount += count($grp['methods']);
        }
    }
@endphp

<div class="min-h-screen py-6 sm:py-10 bg-[#F3F6F3]">
    <div class="max-w-5xl mx-auto px-4">
        {{-- Top Step Header --}}
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <a href="{{ route('guest.booking') }}"
                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#184B20] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#184B20] rounded mb-1.5">
                    <i class="fa-solid fa-arrow-left text-[11px]"></i>
                    <span>Kembali ke Booking</span>
                </a>
                <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Selesaikan Pembayaran</h1>
                <p class="text-sm text-gray-600 mt-0.5">Pilih metode pembayaran favorit Anda, lalu konfirmasi di jendela aman Midtrans.</p>
            </div>
            @if(! empty($midtransEnabled))
                <span class="self-start sm:self-center inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold {{ ! empty($midtransIsProduction) ? 'bg-[#ECF8EE] text-[#144525] border border-[#BFE7C7]' : 'bg-amber-100 text-amber-900 border border-amber-300' }}">
                    <i class="fa-solid fa-shield-halved text-[11px]"></i>
                    <span>{{ ! empty($midtransIsProduction) ? 'Dilindungi Midtrans' : 'Mode Midtrans Sandbox' }}</span>
                </span>
            @endif
        </div>

        <form id="payment-form" action="{{ route('guest.payment.process') }}" method="POST"
              class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            @csrf

            {{-- Left Column: Payment Method Selector --}}
            <div class="lg:col-span-7 bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-xs">
                <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-extrabold text-gray-900">Pilih Metode Pembayaran</h2>
                        @if(! empty($midtransEnabled))
                            <p class="text-xs text-gray-600 mt-0.5">{{ $allMethodCount }} pilihan pembayaran aktif tersedia</p>
                        @else
                            <p class="text-xs text-gray-600 mt-0.5">Pilih metode pembayaran yang Anda inginkan</p>
                        @endif
                    </div>
                    <i class="fa-regular fa-credit-card text-[#184B20] text-lg" aria-hidden="true"></i>
                </div>

                @if(! empty($midtransEnabled) && ! empty($paymentMethodGroups))
                    <div class="divide-y divide-gray-200" id="payment-methods-list" role="radiogroup" aria-label="Metode pembayaran Midtrans">
                        @foreach($paymentMethodGroups as $group)
                            <section class="px-5 py-4">
                                <div class="mb-3">
                                    <h3 class="text-sm font-bold text-gray-900">{{ $group['title'] }}</h3>
                                    <p class="text-xs text-gray-600">{{ $group['description'] }}</p>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                    @foreach($group['methods'] as $method)
                                        @php $isChecked = $method['key'] === $defaultMethodKey; @endphp
                                        <label class="pay-method-opt group relative flex items-center gap-3 p-3 rounded-xl border cursor-pointer transition select-none focus-within:ring-2 focus-within:ring-[#184B20] focus-within:ring-offset-1 {{ $isChecked ? 'border-[#184B20] bg-[#ECF8EE]' : 'border-gray-200 bg-white hover:border-[#184B20]/50 hover:bg-gray-50' }}"
                                               data-method-name="{{ $method['name'] }}"
                                               data-method-logo="{{ $method['logo'] }}">
                                            <input type="radio"
                                                   name="payment_method"
                                                   value="{{ $method['key'] }}"
                                                   data-method-name="{{ $method['name'] }}"
                                                   data-method-logo="{{ $method['logo'] }}"
                                                   {{ $isChecked ? 'checked' : '' }}
                                                   class="sr-only">

                                            <span class="shrink-0 w-14 h-9 rounded-lg bg-white border border-gray-200 px-1.5 py-1 flex items-center justify-center gap-1 overflow-hidden">
                                                @if(! empty($method['logos']))
                                                    @foreach($method['logos'] as $logoSrc)
                                                        <img src="{{ $logoSrc }}" alt="{{ $method['name'] }}" class="max-h-5 max-w-[46%] w-auto h-auto object-contain" loading="lazy">
                                                    @endforeach
                                                @else
                                                    <img src="{{ $method['logo'] }}" alt="{{ $method['name'] }}" class="max-h-6 max-w-full w-auto h-auto object-contain" loading="lazy">
                                                @endif
                                            </span>

                                            <span class="min-w-0 flex-1">
                                                <span class="flex items-center gap-1.5">
                                                    <span class="text-xs font-bold text-gray-900 truncate">{{ $method['name'] }}</span>
                                                    @if(! empty($method['tag']))
                                                        <span class="shrink-0 px-1.5 py-0.5 rounded bg-[#184B20] text-white text-[10px] font-bold leading-none">{{ $method['tag'] }}</span>
                                                    @endif
                                                </span>
                                                <span class="block text-[11px] text-gray-600 truncate mt-0.5">{{ $method['subtitle'] }}</span>
                                            </span>

                                            <span class="pay-check shrink-0 w-5 h-5 rounded-full border-2 flex items-center justify-center transition {{ $isChecked ? 'border-[#184B20] bg-[#184B20] text-white' : 'border-gray-400 bg-white text-transparent' }}" aria-hidden="true">
                                                <i class="fa-solid fa-check text-[10px]"></i>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </section>
                        @endforeach

                        {{-- Optional: Show all methods directly inside Snap popup --}}
                        <section class="px-5 py-3.5 bg-gray-50/70">
                            <label class="pay-method-opt flex items-center gap-3 p-3 rounded-xl border border-gray-200 bg-white hover:border-[#184B20]/50 cursor-pointer transition select-none focus-within:ring-2 focus-within:ring-[#184B20] focus-within:ring-offset-1"
                                   data-method-name="Semua Metode (Midtrans Snap)"
                                   data-method-logo="/images/payments/midtrans.svg">
                                <input type="radio"
                                       name="payment_method"
                                       value="midtrans_snap"
                                       data-method-name="Semua Metode (Midtrans Snap)"
                                       data-method-logo="/images/payments/midtrans.svg"
                                       class="sr-only">
                                <span class="shrink-0 w-14 h-9 rounded-lg bg-white border border-gray-200 px-1.5 py-1 flex items-center justify-center">
                                    <img src="/images/payments/midtrans.svg" alt="Midtrans" class="max-h-6 max-w-full w-auto h-auto object-contain" loading="lazy">
                                </span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-xs font-bold text-gray-900">Buka Semua Pilihan di Midtrans</span>
                                    <span class="block text-[11px] text-gray-600">Pilih ulang metode langsung di popup pembayaran Midtrans</span>
                                </span>
                                <span class="pay-check shrink-0 w-5 h-5 rounded-full border-2 border-gray-400 bg-white text-transparent flex items-center justify-center transition" aria-hidden="true">
                                    <i class="fa-solid fa-check text-[10px]"></i>
                                </span>
                            </label>
                        </section>
                    </div>
                @else
                    <div class="p-5 space-y-2.5" id="payment-methods-list" role="radiogroup" aria-label="Metode pembayaran">
                        @php
                            $fallbackMethods = [
                                ['key' => 'transfer_bank', 'name' => 'Transfer Bank', 'subtitle' => 'BCA, BNI, BRI, Mandiri, dll.', 'badge' => 'BANK', 'bg' => 'bg-[#003D79]'],
                                ['key' => 'e_wallet', 'name' => 'E-Wallet', 'subtitle' => 'GoPay, OVO, DANA, ShopeePay', 'badge' => 'PAY', 'bg' => 'bg-[#0081A0]'],
                                ['key' => 'virtual_account', 'name' => 'Virtual Account', 'subtitle' => 'BCA Virtual Account, BNI VA, dll.', 'badge' => 'VA', 'bg' => 'bg-slate-700'],
                                ['key' => 'qris', 'name' => 'QRIS', 'subtitle' => 'Scan QR untuk pembayaran', 'badge' => 'QRIS', 'bg' => 'bg-gray-900'],
                            ];
                        @endphp
                        @foreach($fallbackMethods as $idx => $fm)
                            <label class="pay-method-opt flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer transition select-none focus-within:ring-2 focus-within:ring-[#184B20] {{ $idx === 0 ? 'border-[#184B20] bg-[#ECF8EE]' : 'border-gray-200 bg-white hover:border-[#184B20]/50' }}"
                                   data-method-name="{{ $fm['name'] }}">
                                <input type="radio" name="payment_method" value="{{ $fm['key'] }}" data-method-name="{{ $fm['name'] }}" {{ $idx === 0 ? 'checked' : '' }} class="sr-only">
                                <span class="shrink-0 w-12 h-8 rounded-lg {{ $fm['bg'] }} text-white text-[10px] font-black flex items-center justify-center">{{ $fm['badge'] }}</span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-xs font-bold text-gray-900">{{ $fm['name'] }}</span>
                                    <span class="block text-[11px] text-gray-600">{{ $fm['subtitle'] }}</span>
                                </span>
                                <span class="pay-check shrink-0 w-5 h-5 rounded-full border-2 flex items-center justify-center {{ $idx === 0 ? 'border-[#184B20] bg-[#184B20] text-white' : 'border-gray-400 bg-white text-transparent' }}" aria-hidden="true">
                                    <i class="fa-solid fa-check text-[10px]"></i>
                                </span>
                            </label>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Right Column: Sticky Order Summary & Pay Action --}}
            <aside class="lg:col-span-5 lg:sticky lg:top-24 bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm">
                <div class="bg-[#1B4A24] text-white px-5 py-4 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-extrabold leading-tight">Ringkasan Pesanan</h2>
                        <p class="text-[11px] text-emerald-100 mt-0.5">{{ $checkout['pickup_date'] }} &ndash; {{ $checkout['return_date'] }} ({{ $checkout['nights'] }} malam)</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-lg bg-white/15 text-xs font-bold shrink-0">{{ $checkout['spot_code'] }}</span>
                </div>

                <div class="p-5 space-y-4 text-xs">
                    {{-- Pemesan --}}
                    <div class="flex items-center justify-between pb-3 border-b border-gray-200">
                        <span class="text-gray-600">Pemesan</span>
                        <div class="text-right">
                            <p class="font-bold text-gray-900">{{ $checkout['customer_name'] }}</p>
                            <p class="text-[11px] text-gray-600">WA {{ $checkout['whatsapp_number'] }}</p>
                        </div>
                    </div>

                    {{-- Reservasi Tempat Camping --}}
                    <div class="space-y-2 pb-3 border-b border-gray-200">
                        <p class="font-bold text-gray-900 flex items-center gap-2">
                            <i class="fa-solid fa-campground text-[#184B20]" aria-hidden="true"></i>
                            <span>Reservasi Tempat Camping</span>
                        </p>
                        <div class="space-y-1.5 text-[11px]">
                            <div class="flex justify-between gap-2">
                                <span class="text-gray-700">{{ $checkout['area_name'] }} ({{ $checkout['spot_code'] }}) &times; {{ $checkout['nights'] }} mlm</span>
                                <span class="font-bold text-gray-900 tabular-nums shrink-0">Rp{{ number_format($checkout['spot_total'], 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between gap-2">
                                <span class="text-gray-700">Pengunjung ({{ $checkout['guest_count'] }} org &times; {{ $checkout['nights'] }} mlm)</span>
                                <span class="font-bold text-gray-900 tabular-nums shrink-0">Rp{{ number_format($checkout['guest_total'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Penyewaan Peralatan --}}
                    <div class="space-y-2 pb-3 border-b border-gray-200">
                        <p class="font-bold text-gray-900 flex items-center gap-2">
                            <i class="fa-solid fa-toolbox text-[#184B20]" aria-hidden="true"></i>
                            <span>Penyewaan Peralatan</span>
                        </p>
                        @if(count($checkout['items']) > 0)
                            <div class="space-y-1.5 text-[11px]">
                                @foreach($checkout['items'] as $item)
                                    <div class="flex justify-between gap-2">
                                        <span class="text-gray-700">{{ $item['name'] }} ({{ $item['qty'] }} &times; {{ $checkout['nights'] }} mlm)</span>
                                        <span class="font-bold text-gray-900 tabular-nums shrink-0">Rp{{ number_format($item['price'] * $item['qty'] * $checkout['nights'], 0, ',', '.') }}</span>
                                    </div>
                                @endforeach
                                <div class="flex justify-between gap-2">
                                    <span class="text-gray-700">Pengantaran ({{ $checkout['pickup_method'] === 'delivery' ? 'Antar ke Area' : 'Basecamp' }})</span>
                                    <span class="font-bold tabular-nums shrink-0 {{ $checkout['delivery_fee'] > 0 ? 'text-gray-900' : 'text-[#14652A]' }}">
                                        {{ $checkout['delivery_fee'] > 0 ? 'Rp'.number_format($checkout['delivery_fee'], 0, ',', '.') : 'Gratis' }}
                                    </span>
                                </div>
                            </div>
                        @else
                            <p class="text-[11px] text-gray-600">Tanpa sewa peralatan tambahan (reservasi tempat camping saja).</p>
                        @endif
                    </div>

                    {{-- Selected Method Indicator --}}
                    <div class="flex items-center justify-between gap-2 py-2.5 px-3 rounded-xl bg-[#ECF8EE] border border-[#BFE7C7]">
                        <span class="text-[11px] font-semibold text-[#144525]">Metode dipilih</span>
                        <span class="inline-flex items-center gap-2 min-w-0">
                            @if(! empty($midtransEnabled))
                                <span class="shrink-0 w-10 h-6 rounded bg-white border border-[#BFE7C7] px-1 flex items-center justify-center">
                                    <img id="selected-method-logo" src="/images/payments/qris.png" alt="Logo metode dipilih" class="max-h-4 max-w-full w-auto h-auto object-contain">
                                </span>
                            @endif
                            <span id="selected-method-summary" class="text-xs font-extrabold text-[#144525] text-right truncate">
                                {{ ! empty($midtransEnabled) ? $defaultMethodName : 'Transfer Bank' }}
                            </span>
                        </span>
                    </div>

                    {{-- Total --}}
                    <div class="flex items-center justify-between pt-1">
                        <span class="text-sm font-extrabold text-gray-900">Total Pembayaran</span>
                        <span class="text-xl font-black text-[#144525] tabular-nums">
                            Rp{{ number_format($checkout['grand_total'], 0, ',', '.') }}
                        </span>
                    </div>

                    <div id="payment-error-box" role="alert" class="hidden bg-red-50 border border-red-200 rounded-xl px-3.5 py-2.5 text-xs text-red-800 font-medium"></div>

                    <button type="submit" id="pay-submit-btn"
                            class="w-full py-3.5 px-4 rounded-xl bg-[#184B20] hover:bg-[#113617] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#184B20] disabled:opacity-60 disabled:cursor-not-allowed text-white text-sm font-bold shadow-sm transition cursor-pointer flex items-center justify-center gap-2">
                        <i class="fa-solid fa-lock text-xs" aria-hidden="true"></i>
                        <span id="pay-submit-label">Bayar Sekarang &rarr;</span>
                    </button>

                    <p class="text-[11px] text-gray-600 text-center leading-relaxed">
                        Status pesanan otomatis menjadi <strong>Confirmed</strong> segera setelah pembayaran diverifikasi oleh Midtrans.
                    </p>
                </div>
            </aside>
        </form>
    </div>
</div>

@if(! empty($midtransEnabled))
    <script src="{{ $midtransSnapJsUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
@endif

<script>
    (function setupMethodSelection() {
        const radios = document.querySelectorAll('.pay-method-opt input[type="radio"]');
        const summaryEl = document.getElementById('selected-method-summary');
        const summaryLogoEl = document.getElementById('selected-method-logo');

        function applySelection(activeRadio) {
            document.querySelectorAll('.pay-method-opt').forEach(lbl => {
                lbl.classList.remove('border-[#184B20]', 'bg-[#ECF8EE]');
                lbl.classList.add('border-gray-200', 'bg-white');
                const check = lbl.querySelector('.pay-check');
                if (check) {
                    check.classList.remove('border-[#184B20]', 'bg-[#184B20]', 'text-white');
                    check.classList.add('border-gray-400', 'bg-white', 'text-transparent');
                }
            });

            const activeLbl = activeRadio.closest('.pay-method-opt');
            if (!activeLbl) return;

            activeLbl.classList.remove('border-gray-200', 'bg-white');
            activeLbl.classList.add('border-[#184B20]', 'bg-[#ECF8EE]');
            const check = activeLbl.querySelector('.pay-check');
            if (check) {
                check.classList.remove('border-gray-400', 'bg-white', 'text-transparent');
                check.classList.add('border-[#184B20]', 'bg-[#184B20]', 'text-white');
            }

            if (summaryEl) {
                summaryEl.textContent = activeRadio.dataset.methodName || activeLbl.dataset.methodName || 'Midtrans Snap';
            }
            const nextLogo = activeRadio.dataset.methodLogo || activeLbl.dataset.methodLogo;
            if (summaryLogoEl && nextLogo) {
                summaryLogoEl.src = nextLogo;
                summaryLogoEl.alt = activeRadio.dataset.methodName || 'Logo metode dipilih';
            }
        }

        radios.forEach(radio => {
            radio.addEventListener('change', () => applySelection(radio));
        });

        const checked = document.querySelector('.pay-method-opt input[type="radio"]:checked');
        if (checked) applySelection(checked);
    })();

    @if(! empty($midtransEnabled))
    (function setupMidtransSnap() {
        const form = document.getElementById('payment-form');
        const submitBtn = document.getElementById('pay-submit-btn');
        const submitLabel = document.getElementById('pay-submit-label');
        const errorBox = document.getElementById('payment-error-box');
        const statusEndpoint = @json(route('midtrans.status'));
        const csrfToken = @json(csrf_token());

        function showError(msg) {
            errorBox.textContent = msg;
            errorBox.classList.remove('hidden');
        }

        function setBusy(busy) {
            submitBtn.disabled = busy;
            submitLabel.textContent = busy ? 'Menyiapkan pembayaran...' : 'Bayar Sekarang \u2192';
        }

        async function syncOrderStatus(orderId, fallbackUrl) {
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
                window.location.href = data.redirect_url || fallbackUrl;
            } catch (_) {
                window.location.href = fallbackUrl;
            }
        }

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            errorBox.classList.add('hidden');
            setBusy(true);

            const selectedRadio = form.querySelector('input[name="payment_method"]:checked');
            const selectedMethod = selectedRadio ? selectedRadio.value : 'other_qris';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify({ payment_method: selectedMethod }),
                });

                const data = await response.json();
                if (!response.ok || !data.ok) {
                    if (data.redirect_url) {
                        window.location.href = data.redirect_url;
                        return;
                    }
                    showError(data.message || 'Gagal memproses pembayaran. Silakan coba lagi.');
                    setBusy(false);
                    return;
                }

                if (typeof window.snap !== 'undefined' && data.snap_token) {
                    window.snap.pay(data.snap_token, {
                        onSuccess: () => syncOrderStatus(data.order_id, data.waiting_url),
                        onPending: () => syncOrderStatus(data.order_id, data.waiting_url),
                        onError: () => {
                            window.location.href = data.waiting_url;
                        },
                        onClose: () => {
                            window.location.href = data.waiting_url;
                        },
                    });
                    setBusy(false);
                    return;
                }

                window.location.href = data.snap_redirect_url || data.waiting_url;
            } catch (_) {
                showError('Koneksi ke server pembayaran terputus. Silakan coba lagi.');
                setBusy(false);
            }
        });
    })();
    @endif
</script>
@endsection
