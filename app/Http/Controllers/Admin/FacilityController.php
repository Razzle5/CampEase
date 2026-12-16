<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Facility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        $facilities = Facility::withCount('accommodations')->get();
        return view('admin.facilities.index', compact('facilities'));
    }

    public function create(): View
    {
        return view('admin.facilities.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:facilities,name'],
            'icon' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $facility = Facility::create([
            'name' => $validated['name'],
            'icon' => $validated['icon'] ?? 'fa-solid fa-sparkles',
            'description' => $validated['description'] ?? null,
        ]);

        ActivityLog::log('Tambah Fasilitas', "Admin menambahkan fasilitas baru: {$facility->name}.");

        return redirect()->route('admin.facilities.index')
            ->with('success', "Fasilitas '{$facility->name}' berhasil ditambahkan.");
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:facilities,name,' . $facility->id],
            'icon' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $facility->update([
            'name' => $validated['name'],
            'icon' => $validated['icon'] ?? $facility->icon,
            'description' => $validated['description'] ?? null,
        ]);

        ActivityLog::log('Perbarui Fasilitas', "Admin memperbarui fasilitas: {$facility->name}.");

        return redirect()->route('admin.facilities.index')
            ->with('success', "Fasilitas '{$facility->name}' berhasil diperbarui.");
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        $name = $facility->name;
        $facility->delete();

        ActivityLog::log('Hapus Fasilitas', "Admin menghapus fasilitas: {$name}.");

        return redirect()->route('admin.facilities.index')
            ->with('success', "Fasilitas '{$name}' berhasil dihapus.");
    }
}
