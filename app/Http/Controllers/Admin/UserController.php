<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::where('role', 'user')->withCount('bookings');

        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('email', 'like', "%{$keyword}%")
                  ->orWhere('phone', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function show(int $id): View
    {
        $user = User::with(['bookings.accommodation.location', 'bookings.payment', 'reviews'])
            ->where('role', 'user')
            ->findOrFail($id);

        return view('admin.users.show', compact('user'));
    }

    public function toggleStatus(int $id): RedirectResponse
    {
        $user = User::where('role', 'user')->findOrFail($id);
        $newStatus = $user->status === 'active' ? 'inactive' : 'active';
        $user->update(['status' => $newStatus]);

        ActivityLog::log(
            'Ubah Status Pengguna',
            "Admin mengubah status akun {$user->name} menjadi {$newStatus}."
        );

        return back()->with('success', "Status akun '{$user->name}' berhasil diubah menjadi {$newStatus}.");
    }
}
