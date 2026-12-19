@extends('layouts.app')

@section('title', 'Form Pembayaran - CampEase')

@section('content')
<div class="min-h-screen py-8 sm:py-10 bg-[#0D2914]/5">
    <div class="max-w-xl mx-auto px-4">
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
                {{-- Form Pembayaran Title + User Info --}}
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-[#3BB55D] text-white flex items-center justify-center shrink-0 shadow-xs">
                            <i class="fa-solid fa-check text-base"></i>
                        </div>
                        <div>
                            <h2 class="text-base sm:text-lg font-extrabold text-gray-900">Form Pembayaran</h2>
                            <p class="text-[11px] text-gray-500">Selesaikan pembayaran untuk konfirmasi reservasi Anda</p>
                        </div>
                    </div>
                    <div class="text-right text-[11px] shrink-0">
                        <p class="font-bold text-gray-900">{{ $checkout['customer_name'] }}</p>
                        <p class="text-gray-500">WA {{ $checkout['whatsapp_number'] }}</p>
                    </div>
                </div>

                {{-- Ringkasan Pesanan Box --}}
                <div class="bg-[#ECF8EE] border border-[#BFE7C7] rounded-2xl p-4 space-y-3 text-xs">
                    <div class="flex items-center gap-2 font-bold text-[#144525] text-sm">
                        <i class="fa-regular fa-circle-dot"></i>
                        <span>Ringkasan Pesanan</span>
                    </div>

                    {{-- Reservasi Tempat Camping --}}
                    <div class="space-y-1.5 pl-1">
                        <div class="flex items-center gap-2 font-bold text-gray-900">
                            <span class="text-[#185225]"><i class="fa-solid fa-campground"></i></span>
                            <span>Reservasi Tempat Camping</span>
                        </div>
                        <div class="pl-6 space-y-1 text-[11px]">
                            <div class="grid grid-cols-12 items-center gap-1">
                                <span class="col-span-5 text-gray-600">Zona {{ $checkout['area_name'] }} ({{ $checkout['spot_code'] }})</span>
                                <span class="col-span-4 text-gray-500">Rp{{ number_format($checkout['zone_price_per_night'], 0, ',', '.') }} &times; {{ $checkout['nights'] }} malam</span>
                                <span class="col-span-3 text-right font-bold text-gray-900">Rp{{ number_format($checkout['spot_total'], 0, ',', '.') }}</span>
                            </div>
                            <div class="grid grid-cols-12 items-center gap-1">
                                <span class="col-span-5 text-gray-600">Pengunjung ({{ $checkout['guest_count'] }} orang)</span>
                                <span class="col-span-4 text-gray-500">Rp{{ number_format($checkout['guest_fee_per_person'], 0, ',', '.') }} &times; {{ $checkout['guest_count'] }} &times; {{ $checkout['nights'] }} malam</span>
                                <span class="col-span-3 text-right font-bold text-gray-900">Rp{{ number_format($checkout['guest_total'], 0, ',', '.') }}</span>
                            </div>
                            <div class="pt-1.5 border-t border-[#CDECD3] flex justify-between font-bold text-gray-800">
                                <span>Subtotal Reservasi</span>
                                <span class="text-[#14652A]">Rp{{ number_format($checkout['zone_total'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Penyewaan Peralatan --}}
                    <div class="space-y-1.5 pl-1 pt-1 border-t border-[#CDECD3]">
                        <div class="flex items-center gap-2 font-bold text-gray-900">
                            <span class="text-[#185225]"><i class="fa-solid fa-toolbox"></i></span>
                            <span>Penyewaan Peralatan</span>
                        </div>
                        <div class="pl-6 space-y-1 text-[11px]">
                            @foreach($checkout['items'] as $item)
                                <div class="grid grid-cols-12 items-center gap-1">
                                    <span class="col-span-5 text-gray-600">{{ $item['name'] }}</span>
                                    <span class="col-span-4 text-gray-500">Rp{{ number_format($item['price'], 0, ',', '.') }} &times; {{ $item['qty'] }} &times; {{ $checkout['nights'] }} malam</span>
                                    <span class="col-span-3 text-right font-bold text-gray-900">Rp{{ number_format($item['price'] * $item['qty'] * $checkout['nights'], 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                            <div class="grid grid-cols-12 items-center gap-1">
                                <span class="col-span-9 text-gray-600">Biaya Pengantaran ({{ $checkout['pickup_method'] === 'delivery' ? 'Antar ke Area' : 'Basecamp' }})</span>
                                <span class="col-span-3 text-right font-bold {{ $checkout['delivery_fee'] > 0 ? 'text-gray-900' : 'text-[#14652A]' }}">
                                    {{ $checkout['delivery_fee'] > 0 ? 'Rp' . number_format($checkout['delivery_fee'], 0, ',', '.') : 'Gratis' }}
                                </span>
                            </div>
                            <div class="pt-1.5 border-t border-[#CDECD3] flex justify-between font-bold text-gray-800">
                                <span>Subtotal Penyewaan</span>
                                <span class="text-[#14652A]">Rp{{ number_format($checkout['rental_subtotal'], 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Total Pembayaran --}}
                    <div class="bg-[#DFF4E3] rounded-xl px-3.5 py-2.5 flex items-center justify-between">
                        <span class="text-sm font-extrabold text-[#144525] flex items-center gap-2">
                            <i class="fa-solid fa-receipt"></i>
                            <span>Total Pembayaran</span>
                        </span>
                        <span class="text-lg font-black text-[#144525]">
                            Rp{{ number_format($checkout['grand_total'], 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                {{-- Metode Pembayaran Form --}}
                <form action="{{ route('guest.payment.process') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="border border-gray-200 rounded-2xl p-4 space-y-2.5">
                        <div class="flex items-center gap-2 font-bold text-gray-900 text-sm">
                            <i class="fa-regular fa-credit-card text-gray-700"></i>
                            <span>Metode Pembayaran</span>
                        </div>
                        <p class="text-[11px] text-gray-500">Pilih metode pembayaran yang Anda inginkan</p>

                        <div class="space-y-2 pt-1" id="payment-methods-list">
                            <label class="pay-method-opt flex items-center justify-between p-3 rounded-xl border-2 border-[#2D8A4E] bg-[#F2FBF4] cursor-pointer transition">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="payment_method" value="transfer_bank" checked class="text-[#185225] focus:ring-[#185225]">
                                    <div class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center">
                                        <i class="fa-solid fa-building-columns text-sm"></i>
                                    </div>
                                    <div>
                                        <span class="text-xs font-bold text-gray-900 block">Transfer Bank</span>
                                        <span class="text-[10px] text-gray-500">BCA, BNI, BRI, Mandiri, dll.</span>
                                    </div>
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-bold">Recommended</span>
                            </label>

                            <label class="pay-method-opt flex items-center justify-between p-3 rounded-xl border border-gray-200 hover:border-gray-300 cursor-pointer transition">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="payment_method" value="e_wallet" class="text-[#185225] focus:ring-[#185225]">
                                    <div class="w-8 h-8 rounded-lg bg-amber-50 text-amber-500 flex items-center justify-center">
                                        <i class="fa-solid fa-wallet text-sm"></i>
                                    </div>
                                    <div>
                                        <span class="text-xs font-bold text-gray-900 block">E-Wallet</span>
                                        <span class="text-[10px] text-gray-500">GoPay, OVO, DANA, ShopeePay</span>
                                    </div>
                                </div>
                                <i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
                            </label>

                            <label class="pay-method-opt flex items-center justify-between p-3 rounded-xl border border-gray-200 hover:border-gray-300 cursor-pointer transition">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="payment_method" value="virtual_account" class="text-[#185225] focus:ring-[#185225]">
                                    <div class="w-8 h-8 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center">
                                        <i class="fa-solid fa-money-check text-sm"></i>
                                    </div>
                                    <div>
                                        <span class="text-xs font-bold text-gray-900 block">Virtual Account</span>
                                        <span class="text-[10px] text-gray-500">BCA Virtual Account, BNI VA, dll.</span>
                                    </div>
                                </div>
                                <i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
                            </label>

                            <label class="pay-method-opt flex items-center justify-between p-3 rounded-xl border border-gray-200 hover:border-gray-300 cursor-pointer transition">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="payment_method" value="qris" class="text-[#185225] focus:ring-[#185225]">
                                    <div class="w-8 h-8 rounded-lg bg-gray-100 text-gray-800 flex items-center justify-center">
                                        <i class="fa-solid fa-qrcode text-sm"></i>
                                    </div>
                                    <div>
                                        <span class="text-xs font-bold text-gray-900 block">QRIS</span>
                                        <span class="text-[10px] text-gray-500">Scan QR untuk pembayaran</span>
                                    </div>
                                </div>
                                <i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
                            </label>
                        </div>
                    </div>

                    <div class="bg-[#ECF8EE] border border-[#C6EBD0] rounded-xl px-3.5 py-2.5 text-[11px] text-[#14652A] flex items-center gap-2">
                        <i class="fa-solid fa-circle-info"></i>
                        <span>Pastikan data pesanan sudah benar sebelum melakukan pembayaran.</span>
                    </div>

                    <button type="submit"
                            class="w-full py-3.5 px-4 rounded-xl bg-[#184B20] hover:bg-[#113617] text-white text-sm font-bold shadow-md transition cursor-pointer flex items-center justify-center gap-2">
                        <i class="fa-regular fa-credit-card"></i>
                        <span>Bayar Sekarang &rarr;</span>
                    </button>

                    <a href="{{ route('guest.booking') }}"
                       class="block w-full py-2.5 text-center text-xs font-semibold text-gray-500 hover:text-gray-800 transition">
                        &larr; Kembali Ubah Pesanan / Alat
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.pay-method-opt input[type="radio"]').forEach(radio => {
        radio.addEventListener('change', () => {
            document.querySelectorAll('.pay-method-opt').forEach(lbl => {
                lbl.classList.remove('border-2', 'border-[#2D8A4E]', 'bg-[#F2FBF4]');
                lbl.classList.add('border', 'border-gray-200');
            });
            const activeLbl = radio.closest('.pay-method-opt');
            activeLbl.classList.remove('border', 'border-gray-200');
            activeLbl.classList.add('border-2', 'border-[#2D8A4E]', 'bg-[#F2FBF4]');
        });
    });
</script>
@endsection
