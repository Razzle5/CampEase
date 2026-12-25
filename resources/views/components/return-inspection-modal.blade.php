<!-- Modal Form Inspeksi Pengembalian Barang (Figma: image 1) -->
<div id="return-inspection-modal"
    data-admin-modal
    role="dialog"
    aria-modal="true"
    aria-labelledby="inspection-modal-title"
    class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-slate-900/50">
    <div class="bg-white w-full max-w-[540px] rounded-[24px] shadow-2xl border border-[#eaf0ec] overflow-hidden"
        onclick="event.stopPropagation()">
        <div class="flex items-center justify-between px-6 py-5 border-b border-[#f1f5f9]">
            <h2 id="inspection-modal-title" class="text-[20px] font-bold text-[#0f172a] tracking-tight">
                Form Inspeksi Pengembalian Barang
            </h2>
            <button type="button"
                onclick="closeAdminModal('return-inspection-modal')"
                aria-label="Tutup form inspeksi"
                class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-xl text-[#64748b] hover:text-[#0f172a] hover:bg-[#f1f5f9] transition">
                <i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i>
            </button>
        </div>

        <form id="return-inspection-form" method="POST" action="" class="p-6 space-y-5">
            @csrf

            <!-- Summary Green Box -->
            <div class="rounded-[16px] bg-[#ecfdf5] border border-[#bbf7d0] px-5 py-4 space-y-2 text-sm">
                <div class="flex items-center justify-between gap-4">
                    <span class="text-[#475569] font-medium">Kode Pesanan:</span>
                    <span id="insp-order-code" class="font-bold text-[#047857]">-</span>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <span class="text-[#475569] font-medium">Penyewa:</span>
                    <span id="insp-customer-name" class="font-bold text-[#0f172a]">-</span>
                </div>
                <div class="flex items-center justify-between gap-4">
                    <span class="text-[#475569] font-medium">Item Disewa:</span>
                    <span id="insp-item-summary" class="font-bold text-[#0f172a] text-right">-</span>
                </div>
            </div>

            <!-- Keterlambatan Pengembalian -->
            <div>
                <label for="insp-late-option" class="block text-sm font-bold text-[#0f172a] mb-2">
                    Keterlambatan Pengembalian
                </label>
                <select id="insp-late-option"
                    name="late_option"
                    onchange="updateInspectionFinePreview()"
                    class="w-full h-[46px] px-4 rounded-[14px] bg-white border border-[#cbd5e1] text-sm font-medium text-[#0f172a] focus:border-[#2d6a4f] transition">
                    <option value="0" data-fee="0">Tepat Waktu (0 Hari)</option>
                    <option value="1" data-fee="50000">Terlambat 1 Hari (+Rp 50.000)</option>
                    <option value="2" data-fee="100000">Terlambat 2 Hari (+Rp 100.000)</option>
                    <option value="3" data-fee="150000">Terlambat 3 Hari (+Rp 150.000)</option>
                    <option value="4+" data-fee="250000">Terlambat Lebih dari 3 Hari (+Rp 250.000)</option>
                </select>
            </div>

            <!-- Kondisi Fisik Peralatan -->
            <div>
                <label for="insp-condition-option" class="block text-sm font-bold text-[#0f172a] mb-2">
                    Kondisi Fisik Peralatan
                </label>
                <select id="insp-condition-option"
                    name="condition_option"
                    onchange="updateInspectionFinePreview()"
                    class="w-full h-[46px] px-4 rounded-[14px] bg-white border border-[#cbd5e1] text-sm font-medium text-[#0f172a] focus:border-[#2d6a4f] transition">
                    <option value="good" data-fee="0">Lengkap &amp; Bagus (Tidak ada denda)</option>
                    <option value="dirty" data-fee="35000">Kotor Berat / Perlu Cuci Khusus (+Rp 35.000)</option>
                    <option value="minor_damage" data-fee="75000">Rusak Ringan / Komponen Kurang (+Rp 75.000)</option>
                    <option value="major_damage" data-fee="150000">Rusak Berat (+Rp 150.000)</option>
                    <option value="lost" data-fee="300000">Hilang / Tidak Dapat Dipakai (+Rp 300.000)</option>
                </select>
            </div>

            <!-- Catatan Pengecekan -->
            <div>
                <label for="insp-notes" class="block text-sm font-bold text-[#0f172a] mb-2">
                    Catatan Pengecekan
                </label>
                <input id="insp-notes"
                    type="text"
                    name="notes"
                    placeholder="Contoh: Resleting agak macet / kain robek sedikit"
                    class="w-full h-[46px] px-4 rounded-[14px] bg-white border border-[#cbd5e1] text-sm text-[#0f172a] placeholder:text-[#64748b] focus:border-[#2d6a4f] transition">
            </div>

            <!-- Total Denda Diperhitungkan Box -->
            <div class="rounded-[16px] bg-[#fff1f2] border border-[#fecdd3] px-5 py-4 flex items-center justify-between gap-4">
                <span class="text-sm font-bold text-[#be123c]">Total Denda Diperhitungkan:</span>
                <span id="insp-total-fine" class="text-[20px] font-extrabold text-[#be123c]">Rp 0</span>
            </div>

            <button type="submit"
                class="w-full min-h-[48px] rounded-[14px] bg-[#245c43] hover:bg-[#1a4733] text-white font-bold text-[15px] shadow-xs transition">
                Konfirmasi Pengembalian
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openReturnInspectionModal(buttonEl) {
        const form = document.getElementById('return-inspection-form');
        const actionUrl = buttonEl.dataset.action;
        const code = buttonEl.dataset.code || '-';
        const customer = buttonEl.dataset.customer || '-';
        const summary = buttonEl.dataset.summary || '-';

        if (form && actionUrl) {
            form.action = actionUrl;
        }
        document.getElementById('insp-order-code').textContent = code;
        document.getElementById('insp-customer-name').textContent = customer;
        document.getElementById('insp-item-summary').textContent = summary;

        document.getElementById('insp-late-option').value = '0';
        document.getElementById('insp-condition-option').value = 'good';
        document.getElementById('insp-notes').value = '';
        updateInspectionFinePreview();

        openAdminModal('return-inspection-modal', buttonEl);
    }

    function updateInspectionFinePreview() {
        const lateSel = document.getElementById('insp-late-option');
        const condSel = document.getElementById('insp-condition-option');
        const lateFee = Number(lateSel.options[lateSel.selectedIndex]?.dataset?.fee || 0);
        const condFee = Number(condSel.options[condSel.selectedIndex]?.dataset?.fee || 0);
        const total = lateFee + condFee;
        document.getElementById('insp-total-fine').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    document.getElementById('return-inspection-modal')?.addEventListener('click', function () {
        closeAdminModal('return-inspection-modal');
    });
</script>
@endpush
