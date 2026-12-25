@extends('layouts.admin')

@section('title', 'Kelola Denah Area Glamping - CampEase')
@section('page_title', 'Kelola Denah Area Glamping')

@section('content')
    <!-- Header Info Card -->
    <div class="bg-white border border-[#eef0f1] rounded-[18px] px-6 py-5 shadow-[0_1px_6px_rgba(0,0,0,0.04)] mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="text-[18px] font-bold text-[#1a2b26]">Manajemen Area &amp; Kavling Glamping Interaktif</h2>
            <p class="text-[13px] text-[#64748b] mt-0.5">
                Klik kavling mana saja untuk mengubah status, tarif per malam, atau melakukan booking langsung.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3 text-xs font-bold">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#e6fbf1] text-[#0b6b45] border border-[#8de2bb]">
                Tersedia
            </span>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#ffe9eb] text-[#b4233a] border border-[#f7bcc2]">
                Terisi
            </span>
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#fff9de] text-[#8a5a06] border border-[#f2dd8d]">
                Perawatan
            </span>
        </div>
    </div>

    @if($areas->isEmpty())
        <div class="bg-white border border-[#eef0f1] rounded-[18px] p-10 text-center">
            <p class="text-base font-bold text-[#0f172a]">Belum ada kavling ditemukan</p>
            <p class="text-sm text-[#64748b] mt-1">
                @if($search)
                    Tidak ada kavling atau penyewa yang cocok dengan pencarian "{{ $search }}".
                @else
                    Jalankan seeder untuk menginisialisasi denah Area Camping A sampai E.
                @endif
            </p>
        </div>
    @else
        <div class="space-y-6">
            @foreach($areas as $area)
                <section class="bg-white border border-[#eef0f1] rounded-[18px] p-6 shadow-[0_1px_6px_rgba(0,0,0,0.03)]">
                    <div class="flex items-center justify-between pb-4 border-b border-[#eef0f0] mb-5">
                        <h3 class="text-[16px] font-bold text-[#1a2b26]">{{ $area['area_name'] }}</h3>
                        <span class="text-[13px] font-semibold text-[#475569]">{{ $area['ready_count'] }} Kavling Ready</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                        @foreach($area['spots'] as $spot)
                            @php
                                $cardClasses = match($spot->status) {
                                    'occupied' => 'bg-[#ffe9eb] border-[#f7bcc2] hover:border-[#e11d48]',
                                    'maintenance' => 'bg-[#fff9de] border-[#f2dd8d] hover:border-[#d97706]',
                                    default => 'bg-[#e6fbf1] border-[#8de2bb] hover:border-[#059669]',
                                };
                                $codeColor = match($spot->status) {
                                    'occupied' => 'text-[#7f1d2d]',
                                    'maintenance' => 'text-[#7a4a06]',
                                    default => 'text-[#0b5d3b]',
                                };
                                $pillClasses = match($spot->status) {
                                    'occupied' => 'bg-[#fbc9ce] text-[#9f1239]',
                                    'maintenance' => 'bg-[#fde68a] text-[#8a5a06]',
                                    default => 'bg-[#a6edca] text-[#0b6b45]',
                                };
                                $pillLabel = match($spot->status) {
                                    'occupied' => 'TERISI',
                                    'maintenance' => 'PERAWATAN',
                                    default => 'TERSEDIA',
                                };
                            @endphp

                            <button type="button"
                                onclick="openPlotModal(this)"
                                data-spot-id="{{ $spot->id }}"
                                data-spot-code="{{ $spot->code }}"
                                data-area-name="{{ $spot->area_name }}"
                                data-status="{{ $spot->status }}"
                                data-price="{{ (int) $spot->price_per_night }}"
                                data-guest="{{ $spot->current_guest_name ?? '' }}"
                                data-notes="{{ $spot->notes ?? '' }}"
                                data-update-url="{{ route('admin.plots.update', $spot->id) }}"
                                data-book-url="{{ route('admin.plots.book', $spot->id) }}"
                                class="text-left rounded-[12px] border p-4 min-h-[108px] transition shadow-2xs {{ $cardClasses }}">
                                <div class="flex items-center justify-between gap-2 mb-2.5">
                                    <span class="text-[16px] font-bold {{ $codeColor }}">{{ $spot->code }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold tracking-wide {{ $pillClasses }}">
                                        {{ $pillLabel }}
                                    </span>
                                </div>
                                <p class="text-[12px] text-[#475569] truncate">
                                    Penyewa: <span class="font-semibold">{{ $spot->current_guest_name ?: '-' }}</span>
                                </p>
                                <p class="text-[13px] font-bold text-[#1a2b26] mt-1.5">
                                    Rp {{ number_format((float) $spot->price_per_night, 0, ',', '.') }}/malam
                                </p>
                            </button>
                        @endforeach
                    </div>
                </section>
            @endforeach
        </div>
    @endif
@endsection

@push('modals')
    <!-- Modal Kelola Kavling / Booking Langsung -->
    <div id="plot-manage-modal"
        data-admin-modal
        role="dialog"
        aria-modal="true"
        aria-labelledby="plot-modal-title"
        class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-slate-900/50">
        <div class="bg-white w-full max-w-[520px] rounded-[24px] shadow-2xl border border-[#eaf0ec] overflow-hidden"
            onclick="event.stopPropagation()">
            <div class="flex items-center justify-between px-6 py-5 border-b border-[#f1f5f9]">
                <div>
                    <h2 id="plot-modal-title" class="text-[18px] font-bold text-[#0f172a]">Kelola Kavling</h2>
                    <p id="plot-modal-subtitle" class="text-xs text-[#64748b] mt-0.5">-</p>
                </div>
                <button type="button"
                    onclick="closeAdminModal('plot-manage-modal')"
                    aria-label="Tutup modal kavling"
                    class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-xl text-[#64748b] hover:text-[#0f172a] hover:bg-[#f1f5f9] transition">
                    <i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i>
                </button>
            </div>

            <!-- Modal Internal Tabs -->
            <div class="px-6 pt-4 flex gap-2 border-b border-[#f1f5f9]">
                <button type="button" id="plot-tab-btn-edit" onclick="switchPlotModalTab('edit')"
                    class="pb-3 px-2 border-b-2 border-[#0b3b2a] text-sm font-bold text-[#0b3b2a]">
                    Ubah Status &amp; Tarif
                </button>
                <button type="button" id="plot-tab-btn-book" onclick="switchPlotModalTab('book')"
                    class="pb-3 px-2 border-b-2 border-transparent text-sm font-semibold text-[#64748b] hover:text-[#0f172a]">
                    Booking Langsung
                </button>
            </div>

            <!-- Form 1: Update Status & Tarif -->
            <form id="plot-update-form" method="POST" action="" class="p-6 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="plot-status" class="block text-xs font-bold text-[#0f172a] mb-1.5">Status Kavling</label>
                    <select id="plot-status" name="status" class="w-full h-[44px] px-3.5 rounded-[12px] border border-[#cbd5e1] text-sm font-medium text-[#0f172a]">
                        <option value="available">Tersedia</option>
                        <option value="occupied">Terisi</option>
                        <option value="maintenance">Perawatan</option>
                    </select>
                </div>

                <div>
                    <label for="plot-price" class="block text-xs font-bold text-[#0f172a] mb-1.5">Tarif per Malam (Rp)</label>
                    <input id="plot-price" type="number" min="0" step="1000" name="price_per_night" required
                        class="w-full h-[44px] px-3.5 rounded-[12px] border border-[#cbd5e1] text-sm font-medium text-[#0f172a]">
                </div>

                <div>
                    <label for="plot-guest" class="block text-xs font-bold text-[#0f172a] mb-1.5">Nama Penyewa (Jika Terisi)</label>
                    <input id="plot-guest" type="text" name="current_guest_name" placeholder="Kosongkan jika tersedia"
                        class="w-full h-[44px] px-3.5 rounded-[12px] border border-[#cbd5e1] text-sm text-[#0f172a]">
                </div>

                <div>
                    <label for="plot-notes" class="block text-xs font-bold text-[#0f172a] mb-1.5">Catatan Area</label>
                    <input id="plot-notes" type="text" name="notes" placeholder="Catatan perawatan atau info kavling"
                        class="w-full h-[44px] px-3.5 rounded-[12px] border border-[#cbd5e1] text-sm text-[#0f172a]">
                </div>

                <button type="submit" class="w-full min-h-[46px] rounded-[12px] bg-[#0b3b2a] hover:bg-[#14532d] text-white text-sm font-bold transition">
                    Simpan Perubahan Kavling
                </button>
            </form>

            <!-- Form 2: Direct Walk-in Booking -->
            <form id="plot-book-form" method="POST" action="" class="p-6 space-y-4 hidden">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="book-customer-name" class="block text-xs font-bold text-[#0f172a] mb-1.5">Nama Lengkap *</label>
                        <input id="book-customer-name" type="text" name="customer_name" required placeholder="Nama penyewa"
                            class="w-full h-[44px] px-3.5 rounded-[12px] border border-[#cbd5e1] text-sm text-[#0f172a]">
                    </div>
                    <div>
                        <label for="book-whatsapp" class="block text-xs font-bold text-[#0f172a] mb-1.5">No. WhatsApp *</label>
                        <input id="book-whatsapp" type="text" name="whatsapp_number" required placeholder="08xxxxxxxxxx"
                            class="w-full h-[44px] px-3.5 rounded-[12px] border border-[#cbd5e1] text-sm text-[#0f172a]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="book-checkin" class="block text-xs font-bold text-[#0f172a] mb-1.5">Check-In *</label>
                        <input id="book-checkin" type="date" name="check_in" value="{{ date('Y-m-d') }}" required
                            class="w-full h-[44px] px-3.5 rounded-[12px] border border-[#cbd5e1] text-sm text-[#0f172a]">
                    </div>
                    <div>
                        <label for="book-checkout" class="block text-xs font-bold text-[#0f172a] mb-1.5">Check-Out *</label>
                        <input id="book-checkout" type="date" name="check_out" value="{{ date('Y-m-d', strtotime('+1 day')) }}" required
                            class="w-full h-[44px] px-3.5 rounded-[12px] border border-[#cbd5e1] text-sm text-[#0f172a]">
                    </div>
                </div>

                <div>
                    <label for="book-guests" class="block text-xs font-bold text-[#0f172a] mb-1.5">Jumlah Pengunjung *</label>
                    <input id="book-guests" type="number" min="1" max="10" name="guest_count" value="2" required
                        class="w-full h-[44px] px-3.5 rounded-[12px] border border-[#cbd5e1] text-sm text-[#0f172a]">
                </div>

                <button type="submit" class="w-full min-h-[46px] rounded-[12px] bg-[#059669] hover:bg-[#047857] text-white text-sm font-bold transition">
                    Konfirmasi Booking Langsung
                </button>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
<script>
    function openPlotModal(buttonEl) {
        const code = buttonEl.dataset.spotCode;
        const areaName = buttonEl.dataset.areaName;

        document.getElementById('plot-modal-title').textContent = `Kavling ${code}`;
        document.getElementById('plot-modal-subtitle').textContent = areaName;

        const updateForm = document.getElementById('plot-update-form');
        const bookForm = document.getElementById('plot-book-form');
        updateForm.action = buttonEl.dataset.updateUrl;
        bookForm.action = buttonEl.dataset.bookUrl;

        document.getElementById('plot-status').value = buttonEl.dataset.status || 'available';
        document.getElementById('plot-price').value = buttonEl.dataset.price || 100000;
        document.getElementById('plot-guest').value = buttonEl.dataset.guest || '';
        document.getElementById('plot-notes').value = buttonEl.dataset.notes || '';

        switchPlotModalTab('edit');
        openAdminModal('plot-manage-modal', buttonEl);
    }

    function switchPlotModalTab(tab) {
        const editForm = document.getElementById('plot-update-form');
        const bookForm = document.getElementById('plot-book-form');
        const btnEdit = document.getElementById('plot-tab-btn-edit');
        const btnBook = document.getElementById('plot-tab-btn-book');

        const isEdit = tab === 'edit';
        editForm.classList.toggle('hidden', !isEdit);
        bookForm.classList.toggle('hidden', isEdit);

        btnEdit.className = isEdit
            ? 'pb-3 px-2 border-b-2 border-[#0b3b2a] text-sm font-bold text-[#0b3b2a]'
            : 'pb-3 px-2 border-b-2 border-transparent text-sm font-semibold text-[#64748b] hover:text-[#0f172a]';
        btnBook.className = !isEdit
            ? 'pb-3 px-2 border-b-2 border-[#0b3b2a] text-sm font-bold text-[#0b3b2a]'
            : 'pb-3 px-2 border-b-2 border-transparent text-sm font-semibold text-[#64748b] hover:text-[#0f172a]';
    }

    document.getElementById('plot-manage-modal')?.addEventListener('click', function () {
        closeAdminModal('plot-manage-modal');
    });
</script>
@endpush
