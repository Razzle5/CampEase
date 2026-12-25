<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Equipment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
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
        ], [
            'code.unique' => 'Kode barang sudah digunakan.',
        ]);

        $slugBase = Str::slug($validated['name']);
        $slug = $slugBase;
        $counter = 1;
        while (Equipment::where('slug', $slug)->exists()) {
            $slug = $slugBase.'-'.$counter++;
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
            'is_active' => true,
        ]);

        ActivityLog::log('Tambah Barang Gudang', "Admin menambahkan barang {$eq->code} ({$eq->name}) dengan stok {$eq->total_stock}.");

        return back()->with('success', "Barang {$eq->name} ({$eq->code}) berhasil ditambahkan ke gudang.");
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
}
