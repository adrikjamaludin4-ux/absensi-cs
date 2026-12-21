<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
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
                        ->orWhere('no_whatsapp', 'like', "%{$search}%")
                        ->orWhere('tempat_lahir', 'like', "%{$search}%");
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
            'name'          => ['required', 'string', 'max:255'],
            'foto'          => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'tempat_lahir'  => ['nullable', 'string', 'max:255'],
            'tanggal_lahir' => ['nullable', 'date'],
            'no_whatsapp'   => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'password'      => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('profile-photos', 'public');
        }

        User::create([
            'name'          => $validated['name'],
            'foto'          => $fotoPath,
            'tempat_lahir'  => $validated['tempat_lahir'] ?? null,
            'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
            'no_whatsapp'   => $validated['no_whatsapp'] ?? null,
            'password'      => Hash::make($validated['password']),
            'role'          => 'cs',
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
            'name'          => ['required', 'string', 'max:255'],
            'foto'          => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'tempat_lahir'  => ['nullable', 'string', 'max:255'],
            'tanggal_lahir' => ['nullable', 'date'],
            'no_whatsapp'   => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'password'      => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $data = [
            'name'          => $validated['name'],
            'tempat_lahir'  => $validated['tempat_lahir'] ?? null,
            'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
            'no_whatsapp'   => $validated['no_whatsapp'] ?? null,
        ];

        if ($request->hasFile('foto')) {
            if ($user->foto && Storage::disk('public')->exists($user->foto)) {
                Storage::disk('public')->delete($user->foto);
            }
            $data['foto'] = $request->file('foto')->store('profile-photos', 'public');
        }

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

        if ($user->foto && Storage::disk('public')->exists($user->foto)) {
            Storage::disk('public')->delete($user->foto);
        }

        $user->delete();

        return redirect()
            ->route('admin.cs-accounts.index')
            ->with('success', 'Akun Cleaning Service berhasil dihapus.');
    }
}
