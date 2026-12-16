<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use App\Models\AccommodationCategory;
use App\Models\AccommodationImage;
use App\Models\ActivityLog;
use App\Models\Facility;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AccommodationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Accommodation::with(['category', 'location', 'facilities']);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where('name', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%");
        }

        $accommodations = $query->latest()->paginate(10)->withQueryString();
        $categories = AccommodationCategory::all();
        $locations = Location::all();

        return view('admin.accommodations.index', compact('accommodations', 'categories', 'locations'));
    }

    public function create(): View
    {
        $locations = Location::where('status', 'active')->get();
        $categories = AccommodationCategory::all();
        $facilities = Facility::all();

        return view('admin.accommodations.create', compact('locations', 'categories', 'facilities'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'location_id' => ['required', 'exists:locations,id'],
            'category_id' => ['required', 'exists:accommodation_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'rules' => ['nullable', 'string'],
            'check_in_time' => ['required', 'string'],
            'check_out_time' => ['required', 'string'],
            'status' => ['required', 'in:available,maintenance,inactive'],
            'main_image' => ['nullable', 'string', 'max:1000'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['exists:facilities,id'],
        ]);

        $imagePath = $validated['main_image'] ?? 'https://images.unsplash.com/photo-1510312305653-8ed496efae75?auto=format&fit=crop&w=800&q=80';

        if ($request->hasFile('image_file')) {
            $storedPath = $request->file('image_file')->store('accommodations', 'public');
            $imagePath = '/storage/' . $storedPath;
        }

        $accommodation = Accommodation::create([
            'location_id' => $validated['location_id'],
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::random(4),
            'capacity' => $validated['capacity'],
            'price_per_night' => $validated['price_per_night'],
            'stock' => $validated['stock'],
            'description' => $validated['description'] ?? null,
            'rules' => $validated['rules'] ?? null,
            'check_in_time' => $validated['check_in_time'],
            'check_out_time' => $validated['check_out_time'],
            'status' => $validated['status'],
            'main_image' => $imagePath,
        ]);

        if (!empty($validated['facilities'])) {
            $accommodation->facilities()->attach($validated['facilities']);
        }

        // Add primary image record
        AccommodationImage::create([
            'accommodation_id' => $accommodation->id,
            'image_path' => $imagePath,
            'is_primary' => true,
        ]);

        ActivityLog::log('Tambah Unit Akomodasi', "Admin menambahkan unit akomodasi: {$accommodation->name}.");

        return redirect()->route('admin.accommodations.index')
            ->with('success', "Akomodasi '{$accommodation->name}' berhasil ditambahkan ke katalog.");
    }

    public function edit(Accommodation $accommodation): View
    {
        $accommodation->load(['facilities', 'images']);
        $locations = Location::where('status', 'active')->get();
        $categories = AccommodationCategory::all();
        $facilities = Facility::all();

        return view('admin.accommodations.edit', compact('accommodation', 'locations', 'categories', 'facilities'));
    }

    public function update(Request $request, Accommodation $accommodation): RedirectResponse
    {
        $validated = $request->validate([
            'location_id' => ['required', 'exists:locations,id'],
            'category_id' => ['required', 'exists:accommodation_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'rules' => ['nullable', 'string'],
            'check_in_time' => ['required', 'string'],
            'check_out_time' => ['required', 'string'],
            'status' => ['required', 'in:available,maintenance,inactive'],
            'main_image' => ['nullable', 'string', 'max:1000'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['exists:facilities,id'],
        ]);

        $imagePath = $accommodation->main_image;

        if ($request->hasFile('image_file')) {
            $storedPath = $request->file('image_file')->store('accommodations', 'public');
            $imagePath = '/storage/' . $storedPath;
        } elseif (!empty($validated['main_image'])) {
            $imagePath = $validated['main_image'];
        }

        $accommodation->update([
            'location_id' => $validated['location_id'],
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'capacity' => $validated['capacity'],
            'price_per_night' => $validated['price_per_night'],
            'stock' => $validated['stock'],
            'description' => $validated['description'] ?? null,
            'rules' => $validated['rules'] ?? null,
            'check_in_time' => $validated['check_in_time'],
            'check_out_time' => $validated['check_out_time'],
            'status' => $validated['status'],
            'main_image' => $imagePath,
        ]);

        $accommodation->facilities()->sync($validated['facilities'] ?? []);

        ActivityLog::log('Perbarui Akomodasi', "Admin memperbarui data unit: {$accommodation->name}.");

        return redirect()->route('admin.accommodations.index')
            ->with('success', "Akomodasi '{$accommodation->name}' berhasil diperbarui.");
    }

    public function destroy(Accommodation $accommodation): RedirectResponse
    {
        $name = $accommodation->name;
        $accommodation->delete();

        ActivityLog::log('Hapus Akomodasi', "Admin menghapus akomodasi: {$name}.");

        return redirect()->route('admin.accommodations.index')
            ->with('success', "Akomodasi '{$name}' berhasil dihapus.");
    }
}
