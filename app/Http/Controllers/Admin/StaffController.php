<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::where('role', 'staff');

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%")
                  ->orWhere('phone', 'like', "%{$keyword}%");
            });
        }

        $staffMembers = $query->latest()->paginate(10)->withQueryString();

        return view('admin.staff.index', compact('staffMembers'));
    }

    public function create(): View
    {
        return view('admin.staff.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['required', Password::min(6)],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? null,
            'role' => 'staff',
            'status' => $validated['status'],
            'password' => Hash::make($validated['password']),
        ]);

        ActivityLog::log('Tambah Akun Petugas', "Admin membuat akun petugas baru: {$user->name}.");

        return redirect()->route('admin.staff.index')
            ->with('success', "Akun petugas '{$user->name}' berhasil dibuat.");
    }

    public function edit(User $staff): View
    {
        return view('admin.staff.edit', compact('staff'));
    }

    public function update(Request $request, User $staff): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $staff->id],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['nullable', Password::min(6)],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'] ?? null,
            'status' => $validated['status'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $staff->update($data);

        ActivityLog::log('Perbarui Akun Petugas', "Admin memperbarui data petugas: {$staff->name}.");

        return redirect()->route('admin.staff.index')
            ->with('success', "Data petugas '{$staff->name}' berhasil diperbarui.");
    }

    public function toggleStatus(int $id): RedirectResponse
    {
        $staff = User::where('role', 'staff')->findOrFail($id);
        $newStatus = $staff->status === 'active' ? 'inactive' : 'active';
        $staff->update(['status' => $newStatus]);

        ActivityLog::log('Ubah Status Petugas', "Admin mengubah status akun petugas {$staff->name} menjadi {$newStatus}.");

        return back()->with('success', "Status akun petugas '{$staff->name}' diubah menjadi {$newStatus}.");
    }

    public function destroy(User $staff): RedirectResponse
    {
        $name = $staff->name;
        $staff->delete();

        ActivityLog::log('Hapus Petugas', "Admin menghapus akun petugas: {$name}.");

        return redirect()->route('admin.staff.index')
            ->with('success', "Akun petugas '{$name}' berhasil dihapus.");
    }
}
