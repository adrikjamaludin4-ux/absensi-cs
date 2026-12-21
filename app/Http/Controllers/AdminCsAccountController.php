<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminCsAccountController extends Controller
{
    /**
     * Tampilkan daftar akun Cleaning Service dengan pencarian dan pagination.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $accounts = User::query()
            ->where('role', 'cs')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin-cs-accounts', compact('accounts', 'search'));
    }

    /**
     * Simpan akun Cleaning Service baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'cs',
        ]);

        return redirect()
            ->route('admin.cs-accounts.index')
            ->with('success', 'Akun Cleaning Service berhasil ditambahkan.');
    }

    /**
     * Perbarui data akun Cleaning Service.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        abort_if($user->role !== 'cs', 403, 'Hanya akun Cleaning Service yang dapat diubah.');

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $data = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()
            ->route('admin.cs-accounts.index')
            ->with('success', 'Akun Cleaning Service berhasil diperbarui.');
    }

    /**
     * Hapus akun Cleaning Service.
     */
    public function destroy(User $user): RedirectResponse
    {
        abort_if($user->role !== 'cs', 403, 'Hanya akun Cleaning Service yang dapat dihapus.');

        $user->delete();

        return redirect()
            ->route('admin.cs-accounts.index')
            ->with('success', 'Akun Cleaning Service berhasil dihapus.');
    }
}
