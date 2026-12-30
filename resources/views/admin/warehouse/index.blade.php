@extends('layouts.admin')

@section('title', 'Inventaris Gudang & Stok - CampEase')
@section('page_title', 'Inventaris Gudang & Manajemen Stok')

@section('content')
    <!-- Tabs -->
    <div class="border-b border-[#e2e8f0] mb-6 flex flex-wrap items-center gap-6" role="tablist" aria-label="Menu Gudang">
        <a href="{{ route('admin.warehouse.index', array_filter(['tab' => 'inventory', 'q' => $search])) }}"
            role="tab"
            aria-selected="{{ $activeTab === 'inventory' ? 'true' : 'false' }}"
            class="min-h-[48px] inline-flex items-center gap-2.5 pb-3 border-b-[3px] text-[15px] transition {{ $activeTab === 'inventory' ? 'border-[#1f6b45] text-[#1f5f3f] font-bold' : 'border-transparent text-[#475569] font-semibold hover:text-[#0f172a]' }}">
            <i class="fa-solid fa-boxes-stacked text-sm" aria-hidden="true"></i>
            <span>Inventaris Gudang &amp; Stok</span>
        </a>

        <a href="{{ route('admin.warehouse.index', array_filter(['tab' => 'damaged', 'q' => $search])) }}"
            role="tab"
            aria-selected="{{ $activeTab === 'damaged' ? 'true' : 'false' }}"
            class="min-h-[48px] inline-flex items-center gap-2.5 pb-3 border-b-[3px] text-[15px] transition {{ $activeTab === 'damaged' ? 'border-[#1f6b45] text-[#1f5f3f] font-bold' : 'border-transparent text-[#475569] font-semibold hover:text-[#0f172a]' }}">
            <i class="fa-solid fa-wrench text-sm" aria-hidden="true"></i>
            <span>Manajemen Barang Rusak</span>
            @if($damagedEquipments->sum('damaged_stock') > 0)
                <span class="px-2 py-0.5 rounded-full bg-[#ffe4e6] text-[#be123c] text-xs font-bold">
                    {{ $damagedEquipments->sum('damaged_stock') }}
                </span>
            @endif
        </a>
    </div>

    @if($activeTab === 'inventory')
        <!-- Header Card -->
        <div class="bg-white border border-[#eceff1] rounded-[18px] px-6 py-4 shadow-[0_1px_6px_rgba(0,0,0,0.04)] mb-5 flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-[17px] font-bold text-[#1a2b26]">Stok Peralatan Camping Siap Sewa</h2>
            <button type="button"
                onclick="openAdminModal('add-equipment-modal', this)"
                class="min-h-[42px] px-4 rounded-[12px] bg-[#0b3b2a] hover:bg-[#14532d] text-white text-xs font-bold inline-flex items-center gap-2 transition">
                <i class="fa-solid fa-plus" aria-hidden="true"></i>
                <span>Tambah Barang</span>
            </button>
        </div>

        <!-- Table Card -->
        <div class="bg-white border border-[#eceff1] rounded-[18px] shadow-[0_1px_6px_rgba(0,0,0,0.04)] overflow-hidden">
            @if($equipments->isEmpty())
                <div class="p-10 text-center">
                    <p class="text-base font-bold text-[#0f172a]">Belum ada barang di gudang</p>
                    <p class="text-sm text-[#64748b] mt-1">Tambahkan peralatan camping pertama menggunakan tombol Tambah Barang.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse min-w-[960px]">
                        <thead class="bg-[#f8f9fb] border-b border-[#e9ecef]">
                            <tr class="text-[11px] font-bold uppercase tracking-[0.03em] text-[#475569]">
                                <th class="py-4 px-5">ID &amp; Barang</th>
                                <th class="py-4 px-4">Kategori</th>
                                <th class="py-4 px-4">Harga Sewa / Hari</th>
                                <th class="py-4 px-4 text-center">Stok Total</th>
                                <th class="py-4 px-4 text-center bg-[#e9fbf0] text-[#065f46]">Ready</th>
                                <th class="py-4 px-4 text-center bg-[#edf3ff] text-[#1e40af]">Disewa</th>
                                <th class="py-4 px-4 text-center bg-[#fdebed] text-[#be123c]">Rusak</th>
                                <th class="py-4 px-5 text-center">Aksi Stok &amp; Edit</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#eef0f2] text-sm">
                            @foreach($equipments as $eq)
                                <tr class="hover:bg-[#f8fafc] transition" data-eq-row="{{ $eq->id }}">
                                    <td class="py-3.5 px-5">
                                        <div class="flex items-center gap-3.5">
                                            @if($eq->image && !in_array(trim($eq->image), ['/storage', '/storage/'], true))
                                                <img src="{{ $eq->image }}"
                                                    alt="{{ $eq->name }}"
                                                    width="44"
                                                    height="44"
                                                    class="w-11 h-11 rounded-[10px] object-cover border border-[#e2e8f0] shrink-0 bg-[#f8fafc]">
                                            @else
                                                <div class="w-11 h-11 rounded-[10px] border border-dashed border-[#cbd5e1] bg-[#f8fafc] text-[#64748b] flex items-center justify-center shrink-0" aria-hidden="true">
                                                    <i class="fa-regular fa-image text-sm"></i>
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="font-bold text-[#1a2b26] truncate">{{ $eq->name }}</p>
                                                <p class="text-xs font-medium text-[#64748b]">
                                                    {{ $eq->code }}
                                                    @if(!$eq->is_active)
                                                        <span class="ml-1.5 px-1.5 py-0.5 rounded bg-[#f1f5f9] text-[#475569] text-[10px] font-bold">Nonaktif</span>
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-4 px-4 font-medium text-[#475569]">{{ $eq->category }}</td>
                                    <td class="py-4 px-4 font-bold text-[#1a2b26] whitespace-nowrap">
                                        Rp {{ number_format((float) $eq->price_per_day, 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-4 text-center font-bold text-[#1a2b26]" data-total-cell>{{ $eq->total_stock }}</td>
                                    <td class="py-4 px-4 text-center font-bold text-[#0e9f61] bg-[#e9fbf0]" data-ready-cell>{{ $eq->ready_stock }}</td>
                                    <td class="py-4 px-4 text-center font-bold text-[#2f6feb] bg-[#edf3ff]" data-rented-cell>{{ $eq->rented_stock }}</td>
                                    <td class="py-4 px-4 text-center font-bold text-[#e11d48] bg-[#fdebed]" data-damaged-cell>{{ $eq->damaged_stock }}</td>
                                    <td class="py-4 px-5 text-center whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <form action="{{ route('admin.warehouse.adjust-stock', $eq->id) }}" method="POST" class="inline" onsubmit="return handleStockAdjust(event, this)">
                                                @csrf
                                                <input type="hidden" name="action" value="increment">
                                                <button type="submit"
                                                    aria-label="Tambah stok {{ $eq->name }}"
                                                    class="w-[34px] h-[34px] rounded-[8px] bg-[#d6f5e3] hover:bg-[#bbf7d0] text-[#047857] font-bold text-base inline-flex items-center justify-center transition">
                                                    +
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.warehouse.adjust-stock', $eq->id) }}" method="POST" class="inline" onsubmit="return handleStockAdjust(event, this)">
                                                @csrf
                                                <input type="hidden" name="action" value="decrement">
                                                <button type="submit"
                                                    aria-label="Kurangi stok {{ $eq->name }}"
                                                    class="w-[34px] h-[34px] rounded-[8px] bg-[#fbd5da] hover:bg-[#fecdd3] text-[#be123c] font-bold text-base inline-flex items-center justify-center transition">
                                                    -
                                                </button>
                                            </form>
                                            <button type="button"
                                                onclick="openEditEquipmentModal(this)"
                                                data-update-url="{{ route('admin.warehouse.update', $eq->id) }}"
                                                data-code="{{ $eq->code }}"
                                                data-name="{{ $eq->name }}"
                                                data-category="{{ $eq->category }}"
                                                data-price="{{ (int) $eq->price_per_day }}"
                                                data-stock="{{ $eq->total_stock }}"
                                                data-specs="{{ $eq->specs ?? '' }}"
                                                data-image="{{ in_array(trim((string) $eq->image), ['/storage', '/storage/'], true) ? '' : ($eq->image ?? '') }}"
                                                data-active="{{ $eq->is_active ? '1' : '0' }}"
                                                aria-label="Edit {{ $eq->name }}"
                                                class="h-[34px] px-3 rounded-[8px] bg-[#f1f5f9] hover:bg-[#e2e8f0] text-[#0f172a] text-xs font-bold inline-flex items-center gap-1.5 transition">
                                                <i class="fa-regular fa-pen-to-square text-[11px]" aria-hidden="true"></i>
                                                <span>Edit</span>
                                            </button>
                                            <form action="{{ route('admin.warehouse.toggle-active', $eq->id) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit"
                                                    aria-label="{{ $eq->is_active ? 'Nonaktifkan' : 'Aktifkan' }} {{ $eq->name }}"
                                                    class="h-[34px] px-2.5 rounded-[8px] text-xs font-bold inline-flex items-center gap-1 transition {{ $eq->is_active ? 'bg-[#fef3c7] hover:bg-[#fde68a] text-[#92400e]' : 'bg-[#d1fae5] hover:bg-[#a7f3d0] text-[#065f46]' }}">
                                                    <span>{{ $eq->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</span>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.warehouse.destroy', $eq->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus barang {{ $eq->name }} secara permanen?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    @if($eq->rented_stock > 0) disabled title="Tidak dapat dihapus saat masih disewa" @endif
                                                    aria-label="Hapus {{ $eq->name }}"
                                                    class="h-[34px] w-[34px] rounded-[8px] text-xs font-bold inline-flex items-center justify-center transition {{ $eq->rented_stock > 0 ? 'bg-gray-100 text-gray-400 cursor-not-allowed' : 'bg-[#ffe4e6] hover:bg-[#fecdd3] text-[#be123c]' }}">
                                                    <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    @else
        <!-- Manajemen Barang Rusak -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white border border-[#eceff1] rounded-[18px] shadow-[0_1px_6px_rgba(0,0,0,0.04)] overflow-hidden">
                <div class="px-6 py-4 border-b border-[#eef0f2]">
                    <h2 class="text-[17px] font-bold text-[#1a2b26]">Daftar Barang Perlu Perbaikan / Rusak</h2>
                </div>

                @if($damagedEquipments->isEmpty())
                    <div class="p-10 text-center">
                        <p class="text-base font-bold text-[#0f172a]">Tidak ada barang rusak saat ini</p>
                        <p class="text-sm text-[#64748b] mt-1">Semua peralatan camping berada dalam kondisi baik dan siap disewa.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[640px]">
                            <thead class="bg-[#f8f9fb] border-b border-[#e9ecef]">
                                <tr class="text-[11px] font-bold uppercase tracking-[0.03em] text-[#475569]">
                                    <th class="py-3.5 px-5">Barang</th>
                                    <th class="py-3.5 px-4 text-center">Unit Rusak</th>
                                    <th class="py-3.5 px-4">Catatan Kerusakan</th>
                                    <th class="py-3.5 px-5 text-right">Penanganan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#eef0f2] text-sm">
                                @foreach($damagedEquipments as $eq)
                                    <tr>
                                        <td class="py-4 px-5">
                                            <p class="font-bold text-[#0f172a]">{{ $eq->name }}</p>
                                            <p class="text-xs text-[#64748b]">{{ $eq->code }}</p>
                                        </td>
                                        <td class="py-4 px-4 text-center">
                                            <span class="px-2.5 py-1 rounded-full bg-[#ffe4e6] text-[#be123c] text-xs font-bold">
                                                {{ $eq->damaged_stock }} Unit
                                            </span>
                                        </td>
                                        <td class="py-4 px-4 text-[#475569]">
                                            {{ $eq->damage_notes ?: 'Perlu pengecekan teknisi gudang' }}
                                        </td>
                                        <td class="py-4 px-5 text-right whitespace-nowrap space-x-2">
                                            <form action="{{ route('admin.warehouse.resolve-damage', $eq->id) }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="resolution" value="repair">
                                                <button type="submit" class="min-h-[36px] px-3 rounded-[8px] bg-[#059669] hover:bg-[#047857] text-white text-xs font-bold transition">
                                                    Selesai Perbaikan
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.warehouse.resolve-damage', $eq->id) }}" method="POST" class="inline">
                                                @csrf
                                                <input type="hidden" name="resolution" value="writeoff">
                                                <button type="submit" class="min-h-[36px] px-3 rounded-[8px] bg-[#ffe4e6] hover:bg-[#fecdd3] text-[#be123c] text-xs font-bold transition">
                                                    Hapus Unit
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <!-- Form Catat Barang Rusak -->
            <div class="bg-white border border-[#eceff1] rounded-[18px] p-6 shadow-[0_1px_6px_rgba(0,0,0,0.04)] h-fit">
                <h3 class="text-[16px] font-bold text-[#1a2b26] mb-1">Catat Kerusakan Baru</h3>
                <p class="text-xs text-[#64748b] mb-4">Pindahkan unit dari stok Ready ke daftar perbaikan.</p>

                @if($equipments->where('ready_stock', '>', 0)->isEmpty())
                    <p class="text-xs font-medium text-[#64748b]">Tidak ada stok Ready yang dapat ditandai rusak.</p>
                @else
                    <form id="report-damage-form" method="POST" action="" class="space-y-4">
                        @csrf
                        <div>
                            <label for="damage-equipment-select" class="block text-xs font-bold text-[#0f172a] mb-1.5">Pilih Barang</label>
                            <select id="damage-equipment-select" required onchange="updateDamageAction(this)"
                                class="w-full h-[44px] px-3 rounded-[12px] border border-[#cbd5e1] text-sm text-[#0f172a]">
                                @foreach($equipments->where('ready_stock', '>', 0) as $eq)
                                    <option value="{{ route('admin.warehouse.report-damage', $eq->id) }}">
                                        {{ $eq->code }} - {{ $eq->name }} (Ready: {{ $eq->ready_stock }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="damage-qty" class="block text-xs font-bold text-[#0f172a] mb-1.5">Jumlah Unit Rusak</label>
                            <input id="damage-qty" type="number" name="quantity" min="1" value="1" required
                                class="w-full h-[44px] px-3.5 rounded-[12px] border border-[#cbd5e1] text-sm text-[#0f172a]">
                        </div>

                        <div>
                            <label for="damage-notes-input" class="block text-xs font-bold text-[#0f172a] mb-1.5">Keterangan Kerusakan</label>
                            <input id="damage-notes-input" type="text" name="damage_notes" required placeholder="Contoh: Frame patah / resleting rusak"
                                class="w-full h-[44px] px-3.5 rounded-[12px] border border-[#cbd5e1] text-sm text-[#0f172a]">
                        </div>

                        <button type="submit" class="w-full min-h-[44px] rounded-[12px] bg-[#be123c] hover:bg-[#9f1239] text-white text-sm font-bold transition">
                            Catat Sebagai Barang Rusak
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @endif
@endsection

@push('modals')
    <!-- Modal Tambah Barang -->
    <div id="add-equipment-modal"
        data-admin-modal
        role="dialog"
        aria-modal="true"
        aria-labelledby="add-eq-title"
        class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-slate-900/50">
        <div class="bg-white w-full max-w-[520px] max-h-[92vh] overflow-y-auto rounded-[24px] shadow-2xl border border-[#eaf0ec]"
            onclick="event.stopPropagation()">
            <div class="flex items-center justify-between px-6 py-5 border-b border-[#f1f5f9]">
                <h2 id="add-eq-title" class="text-[18px] font-bold text-[#0f172a]">Tambah Peralatan Camping</h2>
                <button type="button" onclick="closeAdminModal('add-equipment-modal')" aria-label="Tutup modal tambah barang"
                    class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-xl text-[#64748b] hover:text-[#0f172a] hover:bg-[#f1f5f9] transition">
                    <i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i>
                </button>
            </div>

            <form action="{{ route('admin.warehouse.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="eq-code" class="block text-xs font-bold text-[#0f172a] mb-1.5">Kode Barang *</label>
                        <input id="eq-code" type="text" name="code" required placeholder="EQ-07"
                            class="w-full h-[44px] px-3.5 rounded-[12px] border border-[#cbd5e1] text-sm text-[#0f172a]">
                    </div>
                    <div>
                        <label for="eq-category" class="block text-xs font-bold text-[#0f172a] mb-1.5">Kategori *</label>
                        <select id="eq-category" name="category" required class="w-full h-[44px] px-3 rounded-[12px] border border-[#cbd5e1] text-sm text-[#0f172a]">
                            <option value="Tenda & Shelter">Tenda &amp; Shelter</option>
                            <option value="Alat Tidur">Alat Tidur</option>
                            <option value="Masak & Logistik">Masak &amp; Logistik</option>
                            <option value="Penerangan">Penerangan</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="eq-name" class="block text-xs font-bold text-[#0f172a] mb-1.5">Nama Peralatan *</label>
                    <input id="eq-name" type="text" name="name" required placeholder="Contoh: Flysheet Ultralight 3x4"
                        class="w-full h-[44px] px-3.5 rounded-[12px] border border-[#cbd5e1] text-sm text-[#0f172a]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="eq-price" class="block text-xs font-bold text-[#0f172a] mb-1.5">Harga Sewa / Hari (Rp) *</label>
                        <input id="eq-price" type="number" name="price_per_day" min="0" step="1000" required placeholder="35000"
                            class="w-full h-[44px] px-3.5 rounded-[12px] border border-[#cbd5e1] text-sm text-[#0f172a]">
                    </div>
                    <div>
                        <label for="eq-stock" class="block text-xs font-bold text-[#0f172a] mb-1.5">Stok Awal *</label>
                        <input id="eq-stock" type="number" name="total_stock" min="0" required value="10"
                            class="w-full h-[44px] px-3.5 rounded-[12px] border border-[#cbd5e1] text-sm text-[#0f172a]">
                    </div>
                </div>

                <div>
                    <label for="eq-specs" class="block text-xs font-bold text-[#0f172a] mb-1.5">Spesifikasi Singkat</label>
                    <input id="eq-specs" type="text" name="specs" placeholder="Tahan Air • Mudah Dipasang • Ringan"
                        class="w-full h-[44px] px-3.5 rounded-[12px] border border-[#cbd5e1] text-sm text-[#0f172a]">
                </div>

                <!-- Foto Barang -->
                <div class="rounded-[16px] bg-[#f8fafc] border border-[#e2e8f0] p-4 space-y-3">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-[12px] border border-[#cbd5e1] bg-white overflow-hidden flex items-center justify-center shrink-0">
                            <img id="add-eq-preview" src="" alt="Preview foto barang baru" width="64" height="64" class="hidden w-full h-full object-cover">
                            <i id="add-eq-placeholder" class="fa-regular fa-image text-xl text-[#64748b]" aria-hidden="true"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <label for="eq-image-file" class="block text-xs font-bold text-[#0f172a] mb-1">Foto Barang (Tampil di Katalog Pelanggan)</label>
                            <input id="eq-image-file" type="file" name="image_file" accept="image/jpeg,image/png,image/webp"
                                onchange="previewEquipmentPhoto(this, 'add-eq-preview', 'add-eq-placeholder')"
                                class="block w-full text-xs text-[#475569] file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#ecfdf5] file:text-[#047857] hover:file:bg-[#d1fae5]">
                            <p class="text-[11px] text-[#64748b] mt-1">Format JPG, PNG, atau WebP (maks. 4 MB).</p>
                        </div>
                    </div>

                    <div>
                        <label for="eq-image-url" class="block text-[11px] font-bold text-[#475569] mb-1">Atau Tempel URL Foto (Opsional)</label>
                        <input id="eq-image-url" type="url" name="image_url" placeholder="https://..."
                            oninput="previewEquipmentUrl(this.value, 'add-eq-preview', 'add-eq-placeholder', 'eq-image-file')"
                            class="w-full h-[38px] px-3 rounded-[10px] bg-white border border-[#cbd5e1] text-xs text-[#0f172a]">
                    </div>
                </div>

                <button type="submit" class="w-full min-h-[46px] rounded-[12px] bg-[#0b3b2a] hover:bg-[#14532d] text-white text-sm font-bold transition">
                    Simpan Barang Baru
                </button>
            </form>
        </div>
    </div>

    <!-- Modal Edit Barang -->
    <div id="edit-equipment-modal"
        data-admin-modal
        role="dialog"
        aria-modal="true"
        aria-labelledby="edit-eq-title"
        class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-slate-900/50">
        <div class="bg-white w-full max-w-[520px] max-h-[92vh] overflow-y-auto rounded-[24px] shadow-2xl border border-[#eaf0ec]"
            onclick="event.stopPropagation()">
            <div class="flex items-center justify-between px-6 py-5 border-b border-[#f1f5f9]">
                <h2 id="edit-eq-title" class="text-[18px] font-bold text-[#0f172a]">Edit Peralatan Camping</h2>
                <button type="button" onclick="closeAdminModal('edit-equipment-modal')" aria-label="Tutup modal edit barang"
                    class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-xl text-[#64748b] hover:text-[#0f172a] hover:bg-[#f1f5f9] transition">
                    <i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i>
                </button>
            </div>

            <form id="edit-equipment-form" action="" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="edit-eq-code" class="block text-xs font-bold text-[#0f172a] mb-1.5">Kode Barang *</label>
                        <input id="edit-eq-code" type="text" name="code" required
                            class="w-full h-[44px] px-3.5 rounded-[12px] border border-[#cbd5e1] text-sm text-[#0f172a]">
                    </div>
                    <div>
                        <label for="edit-eq-category" class="block text-xs font-bold text-[#0f172a] mb-1.5">Kategori *</label>
                        <select id="edit-eq-category" name="category" required class="w-full h-[44px] px-3 rounded-[12px] border border-[#cbd5e1] text-sm text-[#0f172a]">
                            <option value="Tenda & Shelter">Tenda &amp; Shelter</option>
                            <option value="Alat Tidur">Alat Tidur</option>
                            <option value="Masak & Logistik">Masak &amp; Logistik</option>
                            <option value="Penerangan">Penerangan</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="edit-eq-name" class="block text-xs font-bold text-[#0f172a] mb-1.5">Nama Peralatan *</label>
                    <input id="edit-eq-name" type="text" name="name" required
                        class="w-full h-[44px] px-3.5 rounded-[12px] border border-[#cbd5e1] text-sm text-[#0f172a]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="edit-eq-price" class="block text-xs font-bold text-[#0f172a] mb-1.5">Harga Sewa / Hari (Rp) *</label>
                        <input id="edit-eq-price" type="number" name="price_per_day" min="0" step="1000" required
                            class="w-full h-[44px] px-3.5 rounded-[12px] border border-[#cbd5e1] text-sm text-[#0f172a]">
                    </div>
                    <div>
                        <label for="edit-eq-stock" class="block text-xs font-bold text-[#0f172a] mb-1.5">Stok Total *</label>
                        <input id="edit-eq-stock" type="number" name="total_stock" min="0" required
                            class="w-full h-[44px] px-3.5 rounded-[12px] border border-[#cbd5e1] text-sm text-[#0f172a]">
                    </div>
                </div>

                <div>
                    <label for="edit-eq-specs" class="block text-xs font-bold text-[#0f172a] mb-1.5">Spesifikasi Singkat</label>
                    <input id="edit-eq-specs" type="text" name="specs"
                        class="w-full h-[44px] px-3.5 rounded-[12px] border border-[#cbd5e1] text-sm text-[#0f172a]">
                </div>

                <!-- Foto Barang -->
                <div class="rounded-[16px] bg-[#f8fafc] border border-[#e2e8f0] p-4 space-y-3">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-[12px] border border-[#cbd5e1] bg-white overflow-hidden flex items-center justify-center shrink-0">
                            <img id="edit-eq-preview" src="" alt="Preview foto barang" width="64" height="64" class="hidden w-full h-full object-cover">
                            <i id="edit-eq-placeholder" class="fa-regular fa-image text-xl text-[#64748b]" aria-hidden="true"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <label for="edit-eq-image-file" class="block text-xs font-bold text-[#0f172a] mb-1">Ganti Foto Barang (Opsional)</label>
                            <input id="edit-eq-image-file" type="file" name="image_file" accept="image/jpeg,image/png,image/webp"
                                onchange="previewEquipmentPhoto(this, 'edit-eq-preview', 'edit-eq-placeholder')"
                                class="block w-full text-xs text-[#475569] file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-[#ecfdf5] file:text-[#047857] hover:file:bg-[#d1fae5]">
                            <p class="text-[11px] text-[#64748b] mt-1">Biarkan kosong jika tidak ingin mengganti foto saat ini.</p>
                        </div>
                    </div>

                    <div>
                        <label for="edit-eq-image-url" class="block text-[11px] font-bold text-[#475569] mb-1">Atau Ubah URL Foto (Opsional)</label>
                        <input id="edit-eq-image-url" type="url" name="image_url" placeholder="https://..."
                            oninput="previewEquipmentUrl(this.value, 'edit-eq-preview', 'edit-eq-placeholder', 'edit-eq-image-file')"
                            class="w-full h-[38px] px-3 rounded-[10px] bg-white border border-[#cbd5e1] text-xs text-[#0f172a]">
                    </div>
                </div>

                <label class="flex items-center gap-2.5 text-xs font-semibold text-[#0f172a]">
                    <input type="hidden" name="is_active" value="0">
                    <input id="edit-eq-active" type="checkbox" name="is_active" value="1"
                        class="w-4 h-4 rounded border-[#cbd5e1] text-[#059669]">
                    <span>Tampilkan barang ini di katalog sewa pelanggan</span>
                </label>

                <button type="submit" class="w-full min-h-[46px] rounded-[12px] bg-[#0b3b2a] hover:bg-[#14532d] text-white text-sm font-bold transition">
                    Simpan Perubahan Barang
                </button>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
<script>
    function previewEquipmentPhoto(input, previewId, placeholderId) {
        const preview = document.getElementById(previewId);
        const placeholder = document.getElementById(placeholderId);
        const file = input.files && input.files[0];

        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }

    function previewEquipmentUrl(url, previewId, placeholderId, fileInputId) {
        const fileInput = document.getElementById(fileInputId);
        if (fileInput && fileInput.files && fileInput.files.length > 0) return;

        const preview = document.getElementById(previewId);
        const placeholder = document.getElementById(placeholderId);
        const trimmed = (url || '').trim();

        if (trimmed) {
            preview.src = trimmed;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        } else {
            preview.src = '';
            preview.classList.add('hidden');
            placeholder.classList.remove('hidden');
        }
    }

    function openEditEquipmentModal(buttonEl) {
        const form = document.getElementById('edit-equipment-form');
        form.action = buttonEl.dataset.updateUrl;

        document.getElementById('edit-eq-code').value = buttonEl.dataset.code || '';
        document.getElementById('edit-eq-name').value = buttonEl.dataset.name || '';
        document.getElementById('edit-eq-category').value = buttonEl.dataset.category || 'Tenda & Shelter';
        document.getElementById('edit-eq-price').value = buttonEl.dataset.price || 0;
        document.getElementById('edit-eq-stock').value = buttonEl.dataset.stock || 0;
        document.getElementById('edit-eq-specs').value = buttonEl.dataset.specs || '';
        document.getElementById('edit-eq-active').checked = buttonEl.dataset.active === '1';

        const fileInput = document.getElementById('edit-eq-image-file');
        if (fileInput) fileInput.value = '';

        const currentImg = buttonEl.dataset.image || '';
        const urlInput = document.getElementById('edit-eq-image-url');
        urlInput.value = currentImg.startsWith('http') ? currentImg : '';

        const preview = document.getElementById('edit-eq-preview');
        const placeholder = document.getElementById('edit-eq-placeholder');
        if (currentImg) {
            preview.src = currentImg;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        } else {
            preview.src = '';
            preview.classList.add('hidden');
            placeholder.classList.remove('hidden');
        }

        openAdminModal('edit-equipment-modal', buttonEl);
    }

    async function handleStockAdjust(event, form) {
        event.preventDefault();
        const row = form.closest('[data-eq-row]');
        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            });

            const data = await response.json();
            if (!response.ok || !data.ok) {
                alert(data.message || 'Gagal memperbarui stok.');
                return false;
            }

            if (row) {
                row.querySelector('[data-total-cell]').textContent = data.total_stock;
                row.querySelector('[data-ready-cell]').textContent = data.ready_stock;
                row.querySelector('[data-rented-cell]').textContent = data.rented_stock;
                row.querySelector('[data-damaged-cell]').textContent = data.damaged_stock;
            }
        } catch (err) {
            form.submit();
        }
        return false;
    }

    function updateDamageAction(selectEl) {
        const form = document.getElementById('report-damage-form');
        if (form && selectEl.value) {
            form.action = selectEl.value;
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const sel = document.getElementById('damage-equipment-select');
        if (sel) updateDamageAction(sel);
    });

    document.getElementById('add-equipment-modal')?.addEventListener('click', function () {
        closeAdminModal('add-equipment-modal');
    });

    document.getElementById('edit-equipment-modal')?.addEventListener('click', function () {
        closeAdminModal('edit-equipment-modal');
    });
</script>
@endpush
