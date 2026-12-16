<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Location::withCount('accommodations');

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where('name', 'like', "%{$keyword}%")
                  ->orWhere('address', 'like', "%{$keyword}%");
        }

        $locations = $query->latest()->paginate(10)->withQueryString();

        return view('admin.locations.index', compact('locations'));
    }

    public function create(): View
    {
        return view('admin.locations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'main_image' => ['nullable', 'string', 'max:1000'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'status' => ['required', 'in:active,inactive'],
        ], [
            'name.required' => 'Nama lokasi perkemahan wajib diisi.',
            'address.required' => 'Alamat kawasan perkemahan wajib diisi.',
        ]);

        $imagePath = $validated['main_image'] ?? 'https://images.unsplash.com/photo-1510312305653-8ed496efae75?auto=format&fit=crop&w=1200&q=80';

        if ($request->hasFile('image_file')) {
            $storedPath = $request->file('image_file')->store('locations', 'public');
            $imagePath = '/storage/' . $storedPath;
        }

        $location = Location::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::random(4),
            'address' => $validated['address'],
            'description' => $validated['description'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'main_image' => $imagePath,
            'status' => $validated['status'],
        ]);

        ActivityLog::log('Tambah Lokasi Baru', "Admin menambahkan lokasi kawasan: {$location->name}.");

        return redirect()->route('admin.locations.index')
            ->with('success', "Lokasi kawasan '{$location->name}' berhasil ditambahkan.");
    }

    public function edit(Location $location): View
    {
        return view('admin.locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'main_image' => ['nullable', 'string', 'max:1000'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $imagePath = $location->main_image;

        if ($request->hasFile('image_file')) {
            $storedPath = $request->file('image_file')->store('locations', 'public');
            $imagePath = '/storage/' . $storedPath;
        } elseif (!empty($validated['main_image'])) {
            $imagePath = $validated['main_image'];
        }

        $location->update([
            'name' => $validated['name'],
            'address' => $validated['address'],
            'description' => $validated['description'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'main_image' => $imagePath,
            'status' => $validated['status'],
        ]);

        ActivityLog::log('Perbarui Lokasi', "Admin memperbarui data lokasi: {$location->name}.");

        return redirect()->route('admin.locations.index')
            ->with('success', "Data kawasan '{$location->name}' berhasil diperbarui.");
    }

    public function destroy(Location $location): RedirectResponse
    {
        $name = $location->name;
        $location->delete();

        ActivityLog::log('Hapus Lokasi', "Admin menghapus lokasi kawasan: {$name}.");

        return redirect()->route('admin.locations.index')
            ->with('success', "Lokasi '{$name}' berhasil dihapus.");
    }
}
