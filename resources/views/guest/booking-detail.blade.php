@extends('layouts.app')

@section('title', 'Detail Reservasi ' . $booking->booking_code . ' - CampEase')

@section('content')
<div class="bg-[#163A2B] text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 mb-1">
                    <span class="px-2.5 py-0.5 rounded-md bg-[#234B36] text-[#D9C9A7] font-mono text-xs font-black">
                        {{ $booking->booking_code }}
                    </span>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $booking->status_badge_class }}">
                        {{ $booking->booking_status }}
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black font-serif">Detail Reservasi & Status Menginap</h1>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" onclick="window.print()" class="py-2 px-3.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-semibold text-white border border-white/20 transition flex items-center gap-1.5">
                    <i class="fa-solid fa-print text-xs"></i>
                    <span>Cetak Bukti</span>
                </button>
                <a href="{{ route('booking.index') }}" class="py-2 px-3.5 rounded-xl bg-[#D9C9A7] hover:bg-[#c9b793] text-xs font-bold text-[#163A2B] transition flex items-center gap-1.5">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                    <span>Daftar Booking</span>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <!-- PROGRESS STATUS TRACKER -->
    <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs mb-8">
        <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-6 text-center sm:text-left">
            Progres Reservasi Anda
        </h3>
        
        @php
            $statuses = ['Menunggu Pembayaran', 'Menunggu Verifikasi', 'Confirmed', 'Checked In', 'Checked Out'];
            $currentStatus = $booking->booking_status;
            $currentIndex = array_search($currentStatus, $statuses);
            if ($currentIndex === false) {
                if ($currentStatus === 'Pending') $currentIndex = 0;
                else $currentIndex = -1; // Cancelled / Rejected
            }
        @endphp

        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
            @foreach($statuses as $idx => $st)
                <div class="flex items-center gap-2.5 p-3 rounded-2xl border {{ $idx <= $currentIndex ? 'bg-emerald-50 border-emerald-200 text-emerald-900 font-bold' : 'bg-gray-50 border-gray-100 text-gray-400' }} text-xs">
                    <div class="w-6 h-6 rounded-full flex items-center justify-center text-[11px] shrink-0 {{ $idx <= $currentIndex ? 'bg-emerald-700 text-white' : 'bg-gray-200 text-gray-500' }}">
                        @if($idx < $currentIndex)
                            <i class="fa-solid fa-check"></i>
                        @else
                            {{ $idx + 1 }}
                        @endif
                    </div>
                    <span class="truncate">{{ $st }}</span>
                </div>
            @endforeach
        </div>

        @if($currentStatus === 'Cancelled')
            <div class="mt-4 p-3 bg-red-50 text-red-800 rounded-xl text-xs flex items-center gap-2 border border-red-100">
                <i class="fa-solid fa-ban"></i>
                <span>Reservasi ini telah dibatalkan.</span>
            </div>
        @elseif($currentStatus === 'Rejected')
            <div class="mt-4 p-3 bg-rose-50 text-rose-800 rounded-xl text-xs flex items-center gap-2 border border-rose-100">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>Reservasi atau pembayaran ditolak oleh petugas.</span>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Left 2 Cols: Details & Extension / Review Forms -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Accommodation & Stay Details -->
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-campground text-[#234B36]"></i>
                    <span>Informasi Unit & Jadwal Menginap</span>
                </h3>

                <div class="flex flex-col sm:flex-row items-start gap-4 pb-4 border-b border-gray-100">
                    <div class="w-full sm:w-36 h-28 rounded-2xl overflow-hidden bg-gray-100 shrink-0">
                        <img src="{{ $booking->accommodation->main_image }}" alt="{{ $booking->accommodation->name }}" class="w-full h-full object-cover">
                    </div>
                    <div>
                        <span class="px-2 py-0.5 rounded-full bg-[#EBF3EE] text-[#234B36] text-[10px] font-bold uppercase">
                            {{ $booking->accommodation->category->name }}
                        </span>
                        <h4 class="text-base font-bold text-gray-900 mt-1">{{ $booking->accommodation->name }}</h4>
                        <p class="text-xs text-gray-500">{{ $booking->accommodation->location->name }} &bull; {{ $booking->accommodation->location->address }}</p>
                        <p class="text-[11px] text-gray-400 mt-1">Kapasitas: {{ $booking->accommodation->capacity }} Orang</p>
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 text-xs">
                    <div>
                        <span class="block text-[10px] uppercase font-bold text-gray-400">Check-in</span>
                        <span class="font-bold text-gray-900 mt-0.5 block">{{ $booking->check_in->format('d M Y') }}</span>
                        <span class="text-[10px] text-gray-500">Mulai {{ $booking->accommodation->check_in_time }} WIB</span>
                    </div>
                    <div>
                        <span class="block text-[10px] uppercase font-bold text-gray-400">Check-out</span>
                        <span class="font-bold text-gray-900 mt-0.5 block">{{ $booking->check_out->format('d M Y') }}</span>
                        <span class="text-[10px] text-gray-500">Maks. {{ $booking->accommodation->check_out_time }} WIB</span>
                    </div>
                    <div>
                        <span class="block text-[10px] uppercase font-bold text-gray-400">Durasi</span>
                        <span class="font-bold text-gray-900 mt-0.5 block">{{ $booking->nights_count }} Malam</span>
                    </div>
                    <div>
                        <span class="block text-[10px] uppercase font-bold text-gray-400">Jumlah Tamu</span>
                        <span class="font-bold text-gray-900 mt-0.5 block">{{ $booking->guest_count }} Orang</span>
                    </div>
                </div>

                @if($booking->notes)
                    <div class="mt-4 pt-4 border-t border-gray-100 text-xs">
                        <span class="block text-[10px] uppercase font-bold text-gray-400">Catatan Khusus Tamu:</span>
                        <p class="text-gray-700 italic mt-0.5">"{{ $booking->notes }}"</p>
                    </div>
                @endif
            </div>

            <!-- Booker Contact Card -->
            <div class="bg-white p-6 rounded-3xl border border-gray-100 shadow-xs">
                <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-id-card text-[#234B36]"></i>
                    <span>Informasi Tamu / Pemesan</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                    <div>
                        <span class="block text-[10px] uppercase font-bold text-gray-400">Nama Lengkap</span>
                        <span class="font-bold text-gray-900 mt-0.5 block">{{ $booking->user->name }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] uppercase font-bold text-gray-400">Email</span>
                        <span class="font-bold text-gray-900 mt-0.5 block">{{ $booking->user->email }}</span>
                    </div>
                    <div>
                        <span class="block text-[10px] uppercase font-bold text-gray-400">WhatsApp / Telepon</span>
                        <span class="font-bold text-gray-900 mt-0.5 block">{{ $booking->user->phone ?? '-' }}</span>
                    </div>
                </div>
            </div>

            <!-- EXTENSION REQUEST SECTION (Available when Confirmed or Checked In) -->
            @if(in_array($booking->booking_status, ['Confirmed', 'Checked In']))
                <div class="bg-white p-6 rounded-3xl border border-emerald-100 shadow-xs">
                    <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
                        <div>
                            <h3 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                                <i class="fa-solid fa-calendar-plus text-[#234B36]"></i>
                                <span>Perpanjang Masa Menginap</span>
                            </h3>
                            <p class="text-xs text-gray-500 mt-0.5">Tambah hari liburanmu di CampEase jika kuota unit masih tersedia.</p>
                        </div>
                        <button type="button" onclick="openModal('extend-modal')" class="py-2 px-3.5 rounded-xl bg-[#234B36] hover:bg-[#163A2B] text-white text-xs font-bold transition flex items-center gap-1.5">
                            <i class="fa-solid fa-plus text-xs"></i>
                            <span>Ajukan Perpanjangan</span>
                        </button>
                    </div>

                    <!-- History of Extension Requests -->
                    @if($booking->extensionRequests->count() > 0)
                        <div class="space-y-3 mt-4">
                            <h4 class="text-xs font-bold uppercase text-gray-400">Riwayat Pengajuan:</h4>
                            @foreach($booking->extensionRequests as $ext)
                                <div class="p-3.5 rounded-2xl border border-gray-100 bg-gray-50 flex items-center justify-between text-xs">
                                    <div>
                                        <p class="font-bold text-gray-900">Perpanjangan hingga {{ $ext->new_check_out->format('d M Y') }}</p>
                                        <p class="text-[11px] text-gray-500">Biaya tambahan: Rp {{ number_format($ext->additional_price, 0, ',', '.') }}</p>
                                    </div>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $ext->status_badge_class }}">
                                        {{ $ext->status }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            <!-- REVIEW SECTION (Available after Checked Out) -->
            @if($booking->booking_status === 'Checked Out')
                <div class="bg-white p-6 rounded-3xl border border-amber-100 shadow-xs">
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-star text-amber-500"></i>
                        <span>Ulasan & Penilaian Menginap</span>
                    </h3>

                    @if($booking->review)
                        <div class="p-4 bg-amber-50/60 rounded-2xl border border-amber-100 text-xs">
                            <div class="flex items-center gap-1 text-amber-500 mb-2">
                                @for($i = 0; $i < $booking->review->rating; $i++)
                                    <i class="fa-solid fa-star"></i>
                                @endfor
                            </div>
                            <p class="text-gray-800 leading-relaxed font-medium">"{{ $booking->review->comment }}"</p>
                            <span class="text-[10px] text-gray-400 mt-2 block">Dikirim {{ $booking->review->created_at->diffForHumans() }}</span>
                        </div>
                    @else
                        <form action="{{ route('booking.review.store', $booking->id) }}" method="POST" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Beri Rating Bintang (1 - 5)</label>
                                <select name="rating" required class="py-2 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 bg-gray-50 outline-hidden">
                                    <option value="5">⭐⭐⭐⭐⭐ 5 Bintang (Luar Biasa)</option>
                                    <option value="4">⭐⭐⭐⭐ 4 Bintang (Sangat Bagus)</option>
                                    <option value="3">⭐⭐⭐ 3 Bintang (Cukup Baik)</option>
                                    <option value="2">⭐⭐ 2 Bintang (Kurang Memuaskan)</option>
                                    <option value="1">⭐ 1 Bintang (Buruk)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 mb-1">Komentar & Pengalaman Anda</label>
                                <textarea name="comment" rows="3" required placeholder="Ceritakan kenyamanan tenda, kebersihan kamar mandi, keindahan view sunrise..."
                                          class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50"></textarea>
                            </div>
                            <button type="submit" class="py-2.5 px-4 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold transition flex items-center gap-2">
                                <i class="fa-solid fa-paper-plane text-xs"></i>
                                <span>Kirim Ulasan Saya</span>
                            </button>
                        </form>
                    @endif
                </div>
            @endif
        </div>

        <!-- Right Col: Payment Card & Bank Details -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Payment Status & Amount -->
            <div class="bg-white p-6 rounded-3xl border border-gray-200 shadow-xl space-y-5">
                <div class="pb-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <span class="block text-[10px] text-gray-400 uppercase font-semibold">Total Tagihan</span>
                        <span class="text-2xl font-black text-[#163A2B]">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold border {{ $booking->payment->status_badge_class ?? 'bg-gray-100 text-gray-800' }}">
                        {{ $booking->payment->payment_status ?? 'Unpaid' }}
                    </span>
                </div>

                <!-- Bank Transfer Account Info -->
                <div class="bg-gray-50 p-4 rounded-2xl border border-gray-200 space-y-3 text-xs">
                    <p class="font-bold text-gray-800 flex items-center gap-1.5">
                        <i class="fa-solid fa-building-columns text-[#234B36]"></i>
                        <span>Rekening Tujuan Pembayaran:</span>
                    </p>
                    <div class="p-3 bg-white rounded-xl border border-gray-100 space-y-1">
                        <span class="text-[10px] uppercase font-bold text-blue-800 block">{{ $booking->payment->payment_method ?? 'Bank Transfer BCA' }}</span>
                        <div class="flex items-center justify-between">
                            <span class="font-mono text-sm font-black text-gray-900 tracking-wider">8830-1928-112</span>
                            <button type="button" onclick="navigator.clipboard.writeText('88301928112'); alert('Nomor rekening berhasil disalin!')" 
                                    class="text-[11px] font-bold text-[#234B36] hover:underline">
                                Salin
                            </button>
                        </div>
                        <span class="text-[10px] text-gray-500 block">a/n CampEase Indonesia</span>
                    </div>
                </div>

                <!-- Proof of Payment Upload Form -->
                @if(in_array($booking->booking_status, ['Pending', 'Menunggu Pembayaran', 'Menunggu Verifikasi']))
                    <div class="pt-2">
                        <h4 class="text-xs font-bold text-gray-900 uppercase tracking-wider mb-2 flex items-center gap-1.5">
                            <i class="fa-solid fa-receipt text-[#234B36]"></i>
                            <span>Upload Bukti Transfer</span>
                        </h4>

                        <form action="{{ route('booking.payment.upload', $booking->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            <div>
                                <input type="file" name="payment_proof" accept="image/*" required
                                       class="w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-[#EBF3EE] file:text-[#234B36] hover:file:bg-[#dbe9e0] cursor-pointer">
                            </div>

                            @if($booking->payment && $booking->payment->payment_proof)
                                <div class="mt-2 p-2 bg-gray-50 rounded-xl border border-gray-100 flex items-center gap-3">
                                    <img src="{{ $booking->payment->payment_proof }}" alt="Bukti Transfer" class="w-12 h-12 rounded-lg object-cover">
                                    <div class="overflow-hidden">
                                        <p class="text-[11px] font-bold text-gray-800 truncate">Bukti Terunggah</p>
                                        <a href="{{ $booking->payment->payment_proof }}" target="_blank" class="text-[10px] text-[#234B36] hover:underline font-semibold">
                                            Lihat Foto Penuh &rarr;
                                        </a>
                                    </div>
                                </div>
                            @endif

                            <button type="submit" class="w-full py-3 px-4 rounded-xl text-xs font-bold uppercase tracking-wider text-white bg-[#234B36] hover:bg-[#163A2B] shadow-md transition duration-200 flex items-center justify-center gap-2">
                                <i class="fa-solid fa-cloud-arrow-up text-xs"></i>
                                <span>{{ $booking->payment && $booking->payment->payment_proof ? 'Ganti Bukti Transfer' : 'Kirim Bukti Pembayaran' }}</span>
                            </button>
                        </form>
                    </div>
                @else
                    <!-- Verified State -->
                    <div class="p-3 bg-emerald-50 rounded-2xl border border-emerald-200 text-emerald-900 text-xs flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-emerald-700 text-white flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <div>
                            <p class="font-bold">Pembayaran Sah Terverifikasi</p>
                            <p class="text-[11px] text-emerald-700">Tunjukkan kode booking ini kepada petugas saat tiba di pos.</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Cancel Button if allowed -->
            @if(in_array($booking->booking_status, ['Pending', 'Menunggu Pembayaran']))
                <form action="{{ route('booking.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan reservasi ini?')">
                    @csrf
                    <button type="submit" class="w-full py-3 px-4 rounded-2xl border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-bold transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-ban"></i>
                        <span>Batalkan Reservasi Ini</span>
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>

<!-- EXTENSION MODAL -->
<div id="extend-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black/60 backdrop-blur-xs">
    <div class="bg-white rounded-3xl max-w-md w-full mx-4 overflow-hidden shadow-2xl border border-gray-100">
        <form action="{{ route('booking.extend', $booking->id) }}" method="POST">
            @csrf
            <div class="p-6">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
                    <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                        <i class="fa-solid fa-calendar-plus text-[#234B36]"></i>
                        <span>Perpanjang Masa Menginap</span>
                    </h3>
                    <button type="button" onclick="closeModal('extend-modal')" class="text-gray-400 hover:text-gray-600 p-1">
                        <i class="fa-solid fa-xmark text-base"></i>
                    </button>
                </div>

                <div class="space-y-4 text-xs">
                    <div>
                        <span class="block font-bold text-gray-700 mb-1">Check-out Saat Ini:</span>
                        <p class="font-semibold text-gray-900 bg-gray-50 p-2.5 rounded-xl border border-gray-100">
                            {{ $booking->check_out->format('d M Y') }}
                        </p>
                    </div>

                    <div>
                        <label for="new_check_out" class="block font-bold text-gray-700 mb-1">Pilih Tanggal Check-out Baru <span class="text-rose-500">*</span></label>
                        <input type="date" name="new_check_out" id="new_check_out" required
                               min="{{ $booking->check_out->copy()->addDay()->format('Y-m-d') }}"
                               value="{{ $booking->check_out->copy()->addDay()->format('Y-m-d') }}"
                               class="w-full py-2.5 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 focus:border-[#234B36] outline-hidden bg-gray-50">
                        <p class="text-[10px] text-gray-400 mt-1">Tarif per malam tambahan: Rp {{ number_format($booking->accommodation->price_per_night, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3 border-t border-gray-100">
                <button type="button" onclick="closeModal('extend-modal')" class="py-2 px-4 rounded-xl text-xs font-semibold text-gray-600 hover:bg-gray-100">
                    Batal
                </button>
                <button type="submit" class="py-2 px-4 rounded-xl text-xs font-bold text-white bg-[#234B36] hover:bg-[#163A2B] transition">
                    Kirim Permintaan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
