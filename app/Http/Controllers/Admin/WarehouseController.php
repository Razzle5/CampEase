<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Equipment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WarehouseController extends Controller
{
    public function index(Request $request): View
    {
        $activeTab = $request->input('tab', 'inventory');
        $search = trim((string) $request->input('q', ''));

        $query = Equipment::orderBy('code');
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $equipments = $query->get();
        $damagedEquipments = $equipments->where('damaged_stock', '>', 0)->values();

        return view('admin.warehouse.index', compact(
            'activeTab',
            'search',
            'equipments',
            'damagedEquipments'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:equipments,code'],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'price_per_day' => ['required', 'numeric', 'min:0'],
            'total_stock' => ['required', 'integer', 'min:0'],
            'specs' => ['nullable', 'string', 'max:255'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_url' => ['nullable', 'url', 'max:1000'],
        ], [
            'code.unique' => 'Kode barang sudah digunakan.',
            'image_file.image' => 'File foto harus berupa gambar.',
            'image_file.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WebP.',
            'image_file.max' => 'Ukuran foto maksimal 4 MB.',
            'image_url.url' => 'URL foto tidak valid.',
        ]);

        $slugBase = Str::slug($validated['name']);
        $slug = $slugBase;
        $counter = 1;
        while (Equipment::where('slug', $slug)->exists()) {
            $slug = $slugBase.'-'.$counter++;
        }

        try {
            $imagePath = $this->resolveEquipmentImage($request);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $eq = Equipment::create([
            'code' => strtoupper(trim($validated['code'])),
            'slug' => $slug,
            'name' => $validated['name'],
            'category' => $validated['category'],
            'specs' => ($validated['specs'] ?? '') ?: 'Tahan Air • Mudah Dipasang • Ringan',
            'price_per_day' => $validated['price_per_day'],
            'total_stock' => $validated['total_stock'],
            'rented_stock' => 0,
            'damaged_stock' => 0,
            'image' => $imagePath,
            'is_active' => true,
        ]);

        ActivityLog::log('Tambah Barang Gudang', "Admin menambahkan barang {$eq->code} ({$eq->name}) dengan stok {$eq->total_stock}.");

        return back()->with('success', "Barang {$eq->name} ({$eq->code}) berhasil ditambahkan ke gudang.");
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $equipment = Equipment::findOrFail($id);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('equipments', 'code')->ignore($equipment->id)],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'price_per_day' => ['required', 'numeric', 'min:0'],
            'total_stock' => ['required', 'integer', 'min:0'],
            'specs' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'image_url' => ['nullable', 'url', 'max:1000'],
        ], [
            'code.unique' => 'Kode barang sudah digunakan oleh barang lain.',
            'image_file.image' => 'File foto harus berupa gambar.',
            'image_file.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WebP.',
            'image_file.max' => 'Ukuran foto maksimal 4 MB.',
            'image_url.url' => 'URL foto tidak valid.',
        ]);

        $minRequired = $equipment->rented_stock + $equipment->damaged_stock;
        if ((int) $validated['total_stock'] < $minRequired) {
            return back()->with('error', "Stok total tidak boleh kurang dari {$minRequired} unit karena sedang disewa/rusak.");
        }

        try {
            $imagePath = $this->resolveEquipmentImage($request, $equipment);
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $equipment->update([
            'code' => strtoupper(trim($validated['code'])),
            'name' => $validated['name'],
            'category' => $validated['category'],
            'specs' => ($validated['specs'] ?? '') ?: 'Tahan Air • Mudah Dipasang • Ringan',
            'price_per_day' => $validated['price_per_day'],
            'total_stock' => $validated['total_stock'],
            'image' => $imagePath,
            'is_active' => $request->has('is_active') ? (bool) $request->boolean('is_active') : $equipment->is_active,
        ]);

        ActivityLog::log('Edit Barang Gudang', "Admin memperbarui data barang {$equipment->code} ({$equipment->name}).");

        return back()->with('success', "Data barang {$equipment->name} ({$equipment->code}) berhasil diperbarui.");
    }

    public function adjustStock(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $equipment = Equipment::findOrFail($id);

        $validated = $request->validate([
            'action' => ['required', 'in:increment,decrement'],
        ]);

        if ($validated['action'] === 'increment') {
            $equipment->increment('total_stock');
            $message = "Stok total {$equipment->name} ditambah menjadi {$equipment->fresh()->total_stock}.";
        } else {
            $minAllowed = $equipment->rented_stock + $equipment->damaged_stock;
            if ($equipment->total_stock <= $minAllowed) {
                $err = "Stok {$equipment->name} tidak bisa dikurangi karena {$equipment->rented_stock} unit sedang disewa dan {$equipment->damaged_stock} unit rusak.";
                if ($request->expectsJson()) {
                    return response()->json(['ok' => false, 'message' => $err], 422);
                }

                return back()->with('error', $err);
            }
            $equipment->decrement('total_stock');
            $message = "Stok total {$equipment->name} dikurangi menjadi {$equipment->fresh()->total_stock}.";
        }

        $equipment->refresh();
        ActivityLog::log('Ubah Stok Gudang', $message);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $message,
                'total_stock' => $equipment->total_stock,
                'ready_stock' => $equipment->ready_stock,
                'rented_stock' => $equipment->rented_stock,
                'damaged_stock' => $equipment->damaged_stock,
            ]);
        }

        return back()->with('success', $message);
    }

    public function reportDamage(Request $request, int $id): RedirectResponse
    {
        $equipment = Equipment::findOrFail($id);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'damage_notes' => ['required', 'string', 'max:255'],
        ]);

        $qty = (int) $validated['quantity'];
        if ($qty > $equipment->ready_stock) {
            return back()->with('error', "Jumlah rusak melebihi stok ready ({$equipment->ready_stock} unit).");
        }

        $equipment->increment('damaged_stock', $qty);
        $equipment->update(['damage_notes' => $validated['damage_notes']]);

        ActivityLog::log('Catat Barang Rusak', "Admin mencatat {$qty} unit rusak untuk {$equipment->name}: {$validated['damage_notes']}.");

        return back()->with('success', "{$qty} unit {$equipment->name} dicatat ke daftar barang rusak.");
    }

    public function resolveDamage(Request $request, int $id): RedirectResponse
    {
        $equipment = Equipment::findOrFail($id);

        $validated = $request->validate([
            'resolution' => ['required', 'in:repair,writeoff'],
        ]);

        if ($equipment->damaged_stock <= 0) {
            return back()->with('error', 'Tidak ada unit rusak pada barang ini.');
        }

        if ($validated['resolution'] === 'repair') {
            $equipment->decrement('damaged_stock');
            if ($equipment->fresh()->damaged_stock === 0) {
                $equipment->update(['damage_notes' => null]);
            }
            $msg = "1 unit {$equipment->name} selesai diperbaiki dan kembali Ready.";
        } else {
            $equipment->decrement('damaged_stock');
            $equipment->decrement('total_stock');
            if ($equipment->fresh()->damaged_stock === 0) {
                $equipment->update(['damage_notes' => null]);
            }
            $msg = "1 unit rusak {$equipment->name} dihapus permanen dari inventaris.";
        }

        ActivityLog::log('Penanganan Barang Rusak', $msg);

        return back()->with('success', $msg);
    }

    public function toggleActive(int $id): RedirectResponse
    {
        $equipment = Equipment::findOrFail($id);
        $nextState = ! $equipment->is_active;
        $equipment->update(['is_active' => $nextState]);

        $label = $nextState ? 'diaktifkan' : 'dinonaktifkan';
        ActivityLog::log('Ubah Status Barang', "Admin {$label} barang {$equipment->name} ({$equipment->code}).");

        return back()->with('success', "Barang {$equipment->name} berhasil {$label}.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $equipment = Equipment::findOrFail($id);
        if ($equipment->rented_stock > 0) {
            return back()->with('error', "Barang {$equipment->name} sedang disewa ({$equipment->rented_stock} unit) dan tidak dapat dihapus.");
        }

        if ($equipment->image && str_starts_with($equipment->image, '/storage/equipments/')) {
            $relative = ltrim(str_replace('/storage/', '', $equipment->image), '/');
            Storage::disk('public')->delete($relative);
        }

        $name = $equipment->name;
        $code = $equipment->code;
        $equipment->delete();

        ActivityLog::log('Hapus Barang Gudang', "Admin menghapus barang {$name} ({$code}) dari inventaris.");

        return back()->with('success', "Barang {$name} ({$code}) berhasil dihapus dari inventaris.");
    }

    /**
     * Resolve uploaded equipment photo or fallback URL, cleaning up replaced local files.
     */
    private function resolveEquipmentImage(Request $request, ?Equipment $existing = null): ?string
    {
        if ($request->hasFile('image_file')) {
            $storedPath = $request->file('image_file')->store('equipments', 'public');
            if (! is_string($storedPath) || $storedPath === '') {
                throw new \RuntimeException('Gagal menyimpan file foto ke storage server. Pastikan folder storage/app/public writable oleh web server.');
            }

            if ($existing && $existing->image && str_starts_with($existing->image, '/storage/equipments/')) {
                $oldRelative = ltrim(str_replace('/storage/', '', $existing->image), '/');
                Storage::disk('public')->delete($oldRelative);
            }

            return '/storage/'.$storedPath;
        }

        if ($request->filled('image_url')) {
            return trim((string) $request->input('image_url'));
        }

        return $existing?->image;
    }
}
