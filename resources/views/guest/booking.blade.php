@extends('layouts.app')

@section('title', 'Form Pemesanan - ' . $accommodation->name)

@section('content')
<div class="bg-[#163A2B] text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="text-xs font-bold uppercase tracking-wider text-[#D9C9A7]">Reservasi Akomodasi</span>
        <h1 class="text-2xl sm:text-3xl font-black font-serif mt-1">Konfirmasi Reservasi & Pemesanan</h1>
        <p class="text-xs text-emerald-100/80 mt-1">Periksa kembali detail tanggal dan informasi kontak sebelum mengonfirmasi booking.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <form action="{{ route('booking.store', $accommodation->slug) }}" method="POST" id="main-booking-form">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left 2 Cols: Booker Info & Payment Selection -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Unit Card Summary -->
                <div class="bg-white p-5 rounded-3xl border border-gray-100 shadow-xs flex flex-col sm:flex-row items-center gap-5">
                    <div class="w-full sm:w-40 h-28 rounded-2xl overflow-hidden bg-gray-100 shrink-0">
                        <img src="{{ $accommodation->main_image }}" alt="{{ $accommodation->name }}" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-1 text-center sm:text-left">
                        <span class="px-2.5 py-0.5 rounded-full bg-[#EBF3EE] text-[#234B36] text-[10px] font-bold uppercase">
                            {{ $accommodation->category->name }}
                        </span>
                        <h2 class="text-base font-bold text-gray-900 mt-1">{{ $accommodation->name }}</h2>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $accommodation->location->name }} &bull; {{ $accommodation->location->address }}</p>
                        <div class="mt-2 text-xs text-gray-600 flex items-center justify-center sm:justify-start gap-3">
                            <span><i class="fa-solid fa-user-group text-gray-400 mr-1"></i> Maks. {{ $accommodation->capacity }} Tamu</span>
                            <span><i class="fa-solid fa-clock text-gray-400 mr-1"></i> In: {{ $accommodation->check_in_time }} / Out: {{ $accommodation->check_out_time }}</span>
                        </div>
                    </div>
                </div>

                <!-- Date & Guest Adjustments -->
                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs">
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-calendar-check text-[#234B36]"></i>
                        <span>1. Jadwal Menginap & Tamu</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal Check-in</label>
                            <input type="date" name="check_in" id="book-check-in" value="{{ old('check_in', $checkIn) }}" min="{{ date('Y-m-d') }}" required
                                   class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Tanggal Check-out</label>
                            <input type="date" name="check_out" id="book-check-out" value="{{ old('check_out', $checkOut) }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}" required
                                   class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Jumlah Tamu</label>
                            <select name="guest_count" class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
                                @for($i = 1; $i <= $accommodation->capacity; $i++)
                                    <option value="{{ $i }}" {{ old('guest_count', $guests) == $i ? 'selected' : '' }}>
                                        {{ $i }} Tamu
                                    </option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    @if($isAvailable)
                        <div class="mt-4 p-3 bg-emerald-50 rounded-xl border border-emerald-100 text-emerald-800 text-xs flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-600"></i>
                            <span>Unit tersedia untuk tanggal pilihan ini (tersedia {{ $availableUnits }} unit).</span>
                        </div>
                    @else
                        <div class="mt-4 p-3 bg-rose-50 rounded-xl border border-rose-100 text-rose-800 text-xs flex items-center gap-2">
                            <i class="fa-solid fa-circle-xmark text-rose-600"></i>
                            <span>Unit tidak tersedia pada tanggal tersebut. Silakan ubah tanggal check-in/out.</span>
                        </div>
                    @endif
                </div>

                <!-- Booker Contact Info -->
                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs">
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-user-pen text-[#234B36]"></i>
                        <span>2. Data Pemesan</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nama Lengkap</label>
                            <input type="text" value="{{ Auth::user()->name }}" disabled
                                   class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-500 bg-gray-100 outline-hidden">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-1">Alamat Email</label>
                            <input type="email" value="{{ Auth::user()->email }}" disabled
                                   class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-500 bg-gray-100 outline-hidden">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-gray-700 mb-1">Nomor WhatsApp / HP Aktif <span class="text-rose-500">*</span></label>
                            <input type="tel" name="phone" value="{{ old('phone', Auth::user()->phone) }}" required
                                   placeholder="Contoh: 081234567890"
                                   class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
                            <p class="text-[10px] text-gray-400 mt-1">Petugas lapangan akan menghubungi nomor ini untuk koordinasi kedatangan.</p>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-bold text-gray-700 mb-1">Catatan Tambahan (Opsional)</label>
                            <textarea name="notes" rows="2" placeholder="Contoh: Perkiraan tiba jam 15.00 WIB, mohon siapkan paket kayu bakar..."
                                      class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Payment Method Selection -->
                <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs">
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-credit-card text-[#234B36]"></i>
                        <span>3. Metode Pembayaran Transfer Bank Manual</span>
                    </h3>

                    <div class="space-y-3">
                        <label class="p-4 rounded-2xl border border-gray-200 hover:border-[#234B36] flex items-center justify-between cursor-pointer transition bg-gray-50/50">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="payment_method" value="Bank Transfer BCA" {{ old('payment_method', 'Bank Transfer BCA') == 'Bank Transfer BCA' ? 'checked' : '' }}
                                       class="text-[#234B36] focus:ring-[#234B36]">
                                <div>
                                    <span class="text-xs font-bold text-gray-900 block">Bank Central Asia (BCA)</span>
                                    <span class="text-[11px] text-gray-500">No. Rek: 8830-1928-112 a/n CampEase Indonesia</span>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-blue-800 bg-blue-50 px-2 py-1 rounded">BCA</span>
                        </label>

                        <label class="p-4 rounded-2xl border border-gray-200 hover:border-[#234B36] flex items-center justify-between cursor-pointer transition bg-gray-50/50">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="payment_method" value="Bank Transfer Mandiri" {{ old('payment_method') == 'Bank Transfer Mandiri' ? 'checked' : '' }}
                                       class="text-[#234B36] focus:ring-[#234B36]">
                                <div>
                                    <span class="text-xs font-bold text-gray-900 block">Bank Mandiri</span>
                                    <span class="text-[11px] text-gray-500">No. Rek: 131-00-9821-334 a/n CampEase Indonesia</span>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-amber-800 bg-amber-50 px-2 py-1 rounded">MANDIRI</span>
                        </label>

                        <label class="p-4 rounded-2xl border border-gray-200 hover:border-[#234B36] flex items-center justify-between cursor-pointer transition bg-gray-50/50">
                            <div class="flex items-center gap-3">
                                <input type="radio" name="payment_method" value="Bank Transfer BRI" {{ old('payment_method') == 'Bank Transfer BRI' ? 'checked' : '' }}
                                       class="text-[#234B36] focus:ring-[#234B36]">
                                <div>
                                    <span class="text-xs font-bold text-gray-900 block">Bank Rakyat Indonesia (BRI)</span>
                                    <span class="text-[11px] text-gray-500">No. Rek: 0341-01-0021-998 a/n CampEase Indonesia</span>
                                </div>
                            </div>
                            <span class="text-xs font-bold text-blue-700 bg-blue-50 px-2 py-1 rounded">BRI</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Right Col: Price Breakdown & Confirmation Button -->
            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-3xl border border-gray-200 shadow-xl sticky top-28 space-y-5">
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider pb-3 border-b border-gray-100">
                        Rincian Biaya Reservasi
                    </h3>

                    <div class="space-y-3 text-xs text-gray-600">
                        <div class="flex justify-between">
                            <span>Harga per malam:</span>
                            <span class="font-semibold text-gray-900">Rp {{ number_format($accommodation->price_per_night, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Durasi Menginap:</span>
                            <span class="font-semibold text-gray-900" id="book-nights-text">{{ $nights }} Malam</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Pajak & Pelayanan Lapangan:</span>
                            <span class="text-emerald-700 font-semibold">Termasuk (Gratis)</span>
                        </div>

                        <div class="pt-4 border-t border-gray-100 flex justify-between items-baseline">
                            <span class="text-sm font-bold text-gray-900">Total Tagihan:</span>
                            <span class="text-xl font-black text-[#163A2B]" id="book-total-text">
                                Rp {{ number_format($totalPrice, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-4 px-4 rounded-xl text-xs font-bold uppercase tracking-wider text-white bg-[#234B36] hover:bg-[#163A2B] shadow-md shadow-emerald-950/20 hover:shadow-lg transition duration-200 flex items-center justify-center gap-2">
                            <i class="fa-solid fa-lock text-xs text-[#D9C9A7]"></i>
                            <span>Konfirmasi & Buat Booking</span>
                        </button>
                    </div>

                    <div class="text-[11px] text-gray-500 space-y-1.5 pt-2">
                        <p class="flex items-center gap-1.5">
                            <i class="fa-solid fa-shield-check text-emerald-600"></i>
                            <span>Kode booking unik akan dibuat otomatis.</span>
                        </p>
                        <p class="flex items-center gap-1.5">
                            <i class="fa-solid fa-clock text-amber-600"></i>
                            <span>Batas waktu pembayaran 1x24 jam setelah booking.</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const pricePerNight = {{ $accommodation->price_per_night }};
        const checkIn = document.getElementById('book-check-in');
        const checkOut = document.getElementById('book-check-out');
        const nightsText = document.getElementById('book-nights-text');
        const totalText = document.getElementById('book-total-text');

        function recalc() {
            if (!checkIn.value || !checkOut.value) return;
            const d1 = new Date(checkIn.value);
            const d2 = new Date(checkOut.value);

            if (d2 <= d1) {
                const next = new Date(d1);
                next.setDate(next.getDate() + 1);
                checkOut.value = next.toISOString().split('T')[0];
            }

            const diff = Math.ceil(Math.abs(new Date(checkOut.value) - new Date(checkIn.value)) / (1000 * 60 * 60 * 24)) || 1;
            nightsText.textContent = diff + ' Malam';
            const total = diff * pricePerNight;
            totalText.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        checkIn.addEventListener('change', recalc);
        checkOut.addEventListener('change', recalc);
    });
</script>
@endsection
