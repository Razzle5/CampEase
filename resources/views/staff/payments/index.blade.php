@extends('layouts.staff')

@section('title', 'Verifikasi Pembayaran - Petugas CampEase')
@section('page_title', 'Verifikasi Pembayaran Manual')
@section('page_subtitle', 'Tinjau bukti transfer bank dan setujui atau tolak pembayaran')

@section('content')
<div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
    <!-- Top Filter Bar -->
    <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form action="{{ route('staff.payments.index') }}" method="GET" class="flex items-center gap-3">
            <select name="status" onchange="this.form.submit()" class="py-2 px-3 text-xs rounded-xl border border-gray-200 text-gray-700 bg-gray-50/50 outline-hidden font-semibold">
                <option value="">Semua Status Pembayaran</option>
                <option value="Waiting Verification" {{ request('status') === 'Waiting Verification' ? 'selected' : '' }}>Menunggu Verifikasi (Perlu Ditindak)</option>
                <option value="Paid" {{ request('status') === 'Paid' ? 'selected' : '' }}>Lunas (Paid)</option>
                <option value="Unpaid" {{ request('status') === 'Unpaid' ? 'selected' : '' }}>Belum Bayar (Unpaid)</option>
                <option value="Rejected" {{ request('status') === 'Rejected' ? 'selected' : '' }}>Ditolak (Rejected)</option>
            </select>
            @if(request('status'))
                <a href="{{ route('staff.payments.index') }}" class="text-xs text-rose-600 hover:underline">
                    Reset
                </a>
            @endif
        </form>

        <span class="text-xs text-gray-500">Total: <strong>{{ $payments->total() }}</strong> transaksi</span>
    </div>

    <!-- Payments Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50/70 text-gray-500 font-bold uppercase text-[10px] border-b border-gray-100">
                <tr>
                    <th class="py-3 px-6">Bukti Transfer</th>
                    <th class="py-3 px-6">Kode Booking</th>
                    <th class="py-3 px-6">Nama Tamu</th>
                    <th class="py-3 px-6">Metode & Jumlah</th>
                    <th class="py-3 px-6">Status Pembayaran</th>
                    <th class="py-3 px-6">Diverifikasi Oleh</th>
                    <th class="py-3 px-6 text-right">Tindakan Petugas</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($payments as $p)
                    <tr class="hover:bg-gray-50/50 transition">
                        <!-- Proof Thumbnail -->
                        <td class="py-4 px-6">
                            @if($p->payment_proof)
                                <a href="{{ $p->payment_proof }}" target="_blank" class="block w-14 h-14 rounded-xl overflow-hidden bg-gray-100 border border-gray-200 hover:scale-105 transition" title="Lihat foto bukti">
                                    <img src="{{ $p->payment_proof }}" alt="Bukti" class="w-full h-full object-cover">
                                </a>
                            @else
                                <span class="text-[10px] text-gray-400 italic">Belum diunggah</span>
                            @endif
                        </td>

                        <!-- Code -->
                        <td class="py-4 px-6 font-mono font-bold text-gray-900">
                            <a href="{{ route('staff.bookings.show', $p->booking_id) }}" class="hover:text-[#234B36] hover:underline">
                                {{ $p->booking->booking_code ?? '-' }}
                            </a>
                        </td>

                        <!-- Guest -->
                        <td class="py-4 px-6">
                            <span class="font-bold text-gray-900 block">{{ $p->booking->user->name ?? '-' }}</span>
                            <span class="text-[10px] text-gray-400">{{ $p->booking->user->phone ?? '' }}</span>
                        </td>

                        <!-- Amount & Method -->
                        <td class="py-4 px-6">
                            <span class="font-black text-[#234B36] text-sm block">Rp {{ number_format($p->payment_amount, 0, ',', '.') }}</span>
                            <span class="text-[10px] text-gray-500">{{ $p->payment_method }}</span>
                        </td>

                        <!-- Status Badge -->
                        <td class="py-4 px-6">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold border {{ $p->status_badge_class }}">
                                {{ $p->payment_status }}
                            </span>
                        </td>

                        <!-- Verified By -->
                        <td class="py-4 px-6 text-gray-600">
                            @if($p->verifier)
                                <span class="font-semibold block text-gray-800">{{ $p->verifier->name }}</span>
                                <span class="text-[10px] text-gray-400">{{ $p->verified_at ? $p->verified_at->format('d/m/Y H:i') : '' }}</span>
                            @else
                                <span class="text-[10px] text-gray-400">-</span>
                            @endif
                        </td>

                        <!-- Verification Actions -->
                        <td class="py-4 px-6 text-right">
                            @if($p->payment_status === 'Waiting Verification' || $p->payment_status === 'Unpaid')
                                <div class="inline-flex items-center gap-1.5">
                                    <form action="{{ route('staff.payments.verify', $p->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="payment_status" value="Paid">
                                        <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menyetujui pembayaran ini sebagai Lunas?')"
                                                class="py-1.5 px-3 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold transition flex items-center gap-1">
                                            <i class="fa-solid fa-check text-[10px]"></i>
                                            <span>Setujui</span>
                                        </button>
                                    </form>

                                    <button type="button" onclick="openRejectModal('{{ $p->id }}', '{{ $p->booking->booking_code ?? '' }}')"
                                            class="py-1.5 px-3 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-[11px] font-bold transition border border-rose-200">
                                        Tolak
                                    </button>
                                </div>
                            @else
                                <span class="text-[11px] text-gray-400">Selesai</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="py-10 text-center text-gray-400 text-xs">
                            Tidak ada data transaksi pembayaran yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-6 border-t border-gray-100">
        {{ $payments->links() }}
    </div>
</div>

<!-- REJECT PAYMENT MODAL -->
<div id="reject-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black/60 backdrop-blur-xs">
    <div class="bg-white rounded-3xl max-w-md w-full mx-4 overflow-hidden shadow-2xl border border-gray-100">
        <form id="reject-form" action="" method="POST">
            @csrf
            <input type="hidden" name="payment_status" value="Rejected">
            <div class="p-6">
                <div class="flex items-center justify-between pb-3 border-b border-gray-100 mb-4">
                    <h3 class="text-base font-bold text-gray-900 flex items-center gap-2">
                        <i class="fa-solid fa-circle-xmark text-rose-600"></i>
                        <span>Tolak Pembayaran</span>
                    </h3>
                    <button type="button" onclick="closeModal('reject-modal')" class="text-gray-400 hover:text-gray-600 p-1">
                        <i class="fa-solid fa-xmark text-base"></i>
                    </button>
                </div>

                <div class="space-y-3 text-xs">
                    <p class="text-gray-600" id="reject-modal-desc">
                        Tolak pembayaran untuk booking:
                    </p>
                    <div>
                        <label class="block font-bold text-gray-700 mb-1">Alasan Penolakan <span class="text-rose-500">*</span></label>
                        <textarea name="rejection_reason" required rows="3" placeholder="Contoh: Bukti transfer tidak jelas / nominal transfer tidak sesuai..."
                                  class="w-full py-2 px-3 rounded-xl border border-gray-200 text-xs text-gray-800 focus:border-rose-600 outline-hidden bg-gray-50"></textarea>
                    </div>
                </div>
            </div>

            <div class="bg-gray-50 px-6 py-4 flex justify-end gap-3 border-t border-gray-100">
                <button type="button" onclick="closeModal('reject-modal')" class="py-2 px-4 rounded-xl text-xs font-semibold text-gray-600 hover:bg-gray-100">
                    Batal
                </button>
                <button type="submit" class="py-2 px-4 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 transition">
                    Tolak Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openRejectModal(paymentId, bookingCode) {
        const form = document.getElementById('reject-form');
        form.action = `/staff/payments/${paymentId}/verify`;
        document.getElementById('reject-modal-desc').textContent = `Tolak bukti pembayaran untuk reservasi ${bookingCode}:`;
        openModal('reject-modal');
    }
</script>
@endsection
