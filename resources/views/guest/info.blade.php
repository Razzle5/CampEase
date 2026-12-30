@extends('layouts.app')

@section('title', 'Kebijakan, FAQ & Bantuan - CampEase')

@section('content')
<div class="bg-[#163A2B] text-white py-12">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-widest text-emerald-200">Informasi &amp; Bantuan</p>
        <h1 class="text-2xl sm:text-4xl font-black tracking-tight mt-2">Kebijakan Reservasi, FAQ &amp; Kontak CS</h1>
        <p class="text-sm text-emerald-100 mt-3 max-w-2xl leading-relaxed">
            Panduan pembatalan dan refund, aturan berkemah di Gunung Lestari Camping Ground, serta layanan Customer Service aktif.
        </p>
        <div class="flex flex-wrap gap-2.5 mt-6 text-xs font-bold">
            <a href="#refund" class="px-4 py-2 rounded-full bg-white/15 hover:bg-white/25 border border-white/20 transition">Pembatalan &amp; Refund</a>
            <a href="#aturan" class="px-4 py-2 rounded-full bg-white/15 hover:bg-white/25 border border-white/20 transition">Aturan Camping</a>
            <a href="#faq" class="px-4 py-2 rounded-full bg-white/15 hover:bg-white/25 border border-white/20 transition">FAQ</a>
            <a href="#kontak-cs" class="px-4 py-2 rounded-full bg-[#4ADE80] text-[#0A1F12] hover:bg-[#22C55E] transition">Hubungi WhatsApp CS</a>
        </div>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">
    <section id="refund" class="bg-white rounded-2xl border border-[#D4DFD8] p-6 sm:p-8 shadow-xs scroll-mt-24">
        <h2 class="text-xl font-extrabold text-[#163A2B]">Syarat Pembatalan &amp; Refund</h2>
        <p class="text-sm text-[#526058] mt-1">Berlaku untuk seluruh reservasi kavling camping dan sewa peralatan CampEase.</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6 text-sm">
            <div class="p-4 rounded-xl bg-[#ECF8EE] border border-[#BFE7C7]">
                <p class="text-xs font-bold text-[#144525] uppercase">Lebih dari H-3 Check-In</p>
                <p class="text-xl font-black text-[#163A2B] mt-1">Refund 100%</p>
                <p class="text-xs text-[#144525] mt-1.5 leading-relaxed">Dana dikembalikan penuh atau dapat dijadwalkan ulang tanpa biaya tambahan.</p>
            </div>
            <div class="p-4 rounded-xl bg-amber-50 border border-amber-200">
                <p class="text-xs font-bold text-amber-900 uppercase">H-3 s/d H-1 Check-In</p>
                <p class="text-xl font-black text-amber-900 mt-1">Refund 50%</p>
                <p class="text-xs text-amber-900 mt-1.5 leading-relaxed">Atau ubah jadwal (reschedule) 1 kali maksimal untuk 30 hari ke depan sesuai ketersediaan.</p>
            </div>
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200">
                <p class="text-xs font-bold text-rose-900 uppercase">Kurang dari 24 Jam</p>
                <p class="text-xl font-black text-rose-900 mt-1">Non-Refundable</p>
                <p class="text-xs text-rose-900 mt-1.5 leading-relaxed">Pembatalan mendadak atau tidak hadir (no-show) tidak dapat dikembalikan.</p>
            </div>
        </div>

        <ul class="mt-6 space-y-2.5 text-sm text-gray-700 list-disc pl-5 leading-relaxed">
            <li><strong>Cuaca ekstrem / force majeure:</strong> penutupan kawasan resmi oleh pengelola memberi hak reschedule gratis tanpa potongan.</li>
            <li><strong>Pesanan Pending kedaluwarsa:</strong> pesanan yang belum dibayar melewati batas waktu 20 menit otomatis dibatalkan agar kavling kembali tersedia.</li>
            <li><strong>Prosedur pengajuan:</strong> hubungi WhatsApp CS dengan menyertakan kode booking (mis. `CMP-XXXXXX`), nama pemesan, dan nomor rekening tujuan refund.</li>
            <li><strong>Waktu proses:</strong> pengembalian dana diproses 1-3 hari kerja setelah diverifikasi petugas.</li>
        </ul>
    </section>

    <section id="aturan" class="bg-white rounded-2xl border border-[#D4DFD8] p-6 sm:p-8 shadow-xs scroll-mt-24">
        <h2 class="text-xl font-extrabold text-[#163A2B]">Aturan Camping Gunung Lestari</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-5 text-sm text-gray-700 leading-relaxed">
            <div>
                <h3 class="font-bold text-gray-900">Jam Check-In &amp; Check-Out</h3>
                <p class="text-xs text-[#526058] mt-1">Check-in mulai pukul 14.00 WIB dan check-out maksimal pukul 12.00 WIB. Tunjukkan QR Check-In atau struk PNG di Basecamp Utama.</p>
            </div>
            <div>
                <h3 class="font-bold text-gray-900">Kapasitas Tenda</h3>
                <p class="text-xs text-[#526058] mt-1">Maksimal 3 orang dewasa dalam satu tenda (dengan opsi tambahan anak-anak) demi kenyamanan dan keamanan area.</p>
            </div>
            <div>
                <h3 class="font-bold text-gray-900">Kebersihan &amp; Api Unggun</h3>
                <p class="text-xs text-[#526058] mt-1">Wajib membawa turun atau membuang sampah pada titik yang disediakan. Api unggun hanya boleh dinyalakan pada tungku resmi.</p>
            </div>
            <div>
                <h3 class="font-bold text-gray-900">Jam Tenang &amp; Peralatan Sewa</h3>
                <p class="text-xs text-[#526058] mt-1">Jam tenang dimulai pukul 22.00 WIB. Peralatan sewa wajib dikembalikan dalam kondisi lengkap; kerusakan atau kehilangan dikenakan biaya sesuai inspeksi petugas.</p>
            </div>
        </div>
    </section>

    <section id="faq" class="bg-white rounded-2xl border border-[#D4DFD8] p-6 sm:p-8 shadow-xs scroll-mt-24">
        <h2 class="text-xl font-extrabold text-[#163A2B]">Pertanyaan yang Sering Diajukan (FAQ)</h2>
        <div class="mt-5 divide-y divide-gray-200">
            <details class="py-4 group">
                <summary class="font-bold text-sm text-gray-900 cursor-pointer flex items-center justify-between gap-4">
                    <span>Apakah bisa booking tempat camping tanpa menyewa peralatan?</span>
                    <i class="fa-solid fa-chevron-down text-xs text-[#526058] group-open:rotate-180 transition" aria-hidden="true"></i>
                </summary>
                <p class="text-xs text-[#526058] mt-2 leading-relaxed">Bisa. Pada halaman Booking, langkah memilih alat sewa bersifat opsional. Jika sudah membawa perlengkapan sendiri, langsung klik "Lanjut ke Pembayaran" tanpa biaya pengantaran.</p>
            </details>
            <details class="py-4 group">
                <summary class="font-bold text-sm text-gray-900 cursor-pointer flex items-center justify-between gap-4">
                    <span>Bagaimana cara memastikan reservasi saya sudah lunas?</span>
                    <i class="fa-solid fa-chevron-down text-xs text-[#526058] group-open:rotate-180 transition" aria-hidden="true"></i>
                </summary>
                <p class="text-xs text-[#526058] mt-2 leading-relaxed">Setelah pembayaran dikonfirmasi Midtrans, status di menu Booking Saya otomatis berubah menjadi Confirmed, Anda menerima email berisi QR Check-In, dan struk Bukti Transaksi PNG tersedia di halaman Detail Reservasi.</p>
            </details>
            <details class="py-4 group">
                <summary class="font-bold text-sm text-gray-900 cursor-pointer flex items-center justify-between gap-4">
                    <span>Apa yang terjadi jika saya memesan tanggal yang berbeda dengan tamu lain?</span>
                    <i class="fa-solid fa-chevron-down text-xs text-[#526058] group-open:rotate-180 transition" aria-hidden="true"></i>
                </summary>
                <p class="text-xs text-[#526058] mt-2 leading-relaxed">Ketersediaan kavling dan stok alat dihitung per rentang tanggal. Kavling yang sudah dipesan bulan depan tetap bisa Anda pesan untuk minggu ini, dan pergantian tamu di hari yang sama diperbolehkan.</p>
            </details>
            <details class="py-4 group">
                <summary class="font-bold text-sm text-gray-900 cursor-pointer flex items-center justify-between gap-4">
                    <span>Apakah metode pembayaran bisa dilakukan secara langsung di lokasi?</span>
                    <i class="fa-solid fa-chevron-down text-xs text-[#526058] group-open:rotate-180 transition" aria-hidden="true"></i>
                </summary>
                <p class="text-xs text-[#526058] mt-2 leading-relaxed">Pemesanan online wajib diselesaikan melalui Midtrans (QRIS, E-Wallet, Virtual Account, Kartu, Alfamart, atau Indomaret). Untuk walk-in langsung, silakan datang ke Basecamp Utama selama kavling tersedia.</p>
            </details>
        </div>
    </section>

    <section id="kontak-cs" class="bg-[#163A2B] text-white rounded-2xl p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6 scroll-mt-24">
        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-emerald-200">Layanan Pelanggan Aktif</p>
            <h2 class="text-xl sm:text-2xl font-black mt-1">Butuh Bantuan Reservasi atau Refund?</h2>
            <p class="text-xs text-emerald-100 mt-2 max-w-xl leading-relaxed">
                Tim Basecamp Gunung Lestari siap membantu setiap hari pukul 07.00 - 22.00 WIB melalui WhatsApp atau email resmi support@campease.my.id.
            </p>
        </div>
        <div class="flex flex-col sm:flex-row gap-3 shrink-0">
            <a href="https://wa.me/6281234567890?text={{ urlencode('Halo Admin CampEase, saya ingin bertanya tentang reservasi / kebijakan refund.') }}"
               target="_blank" rel="noopener noreferrer"
               class="min-h-[44px] px-5 py-2.5 rounded-xl bg-[#4ADE80] hover:bg-[#22C55E] text-[#0A1F12] text-sm font-extrabold inline-flex items-center justify-center gap-2 transition">
                <i class="fa-brands fa-whatsapp text-base" aria-hidden="true"></i>
                <span>Chat WhatsApp CS</span>
            </a>
            <a href="mailto:support@campease.my.id"
               class="min-h-[44px] px-5 py-2.5 rounded-xl border border-white/30 hover:bg-white/10 text-white text-sm font-bold inline-flex items-center justify-center gap-2 transition">
                <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                <span>Kirim Email</span>
            </a>
        </div>
    </section>
</div>
@endsection
