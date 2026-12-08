<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\TablePagination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Tampilkan halaman manajemen pengguna, tim, dan profil akun.
     */
    public function index(Request $request): View
    {
        $search = $request->input('q');
        $selectedRole = $request->input('role');
        $selectedStatus = $request->input('status');

        $query = User::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%');
                });
            })
            ->when($selectedRole, function ($query, $selectedRole) {
                $query->where('role', $selectedRole);
            })
            ->when($selectedStatus !== null && $selectedStatus !== '', function ($query) use ($selectedStatus) {
                $query->where('is_active', (bool) $selectedStatus);
            });

        $users = $query->latest('id')->paginate(TablePagination::PER_PAGE)->withQueryString();
        $roles = User::ROLES;

        $totalUsers = User::count();
        $activeUsers = User::where('is_active', true)->count();
        $superAdminUsers = User::where('role', User::ROLE_SUPER_ADMIN)->count();
        $adminUsers = User::where('role', User::ROLE_ADMIN)->count();

        return view('settings.users', compact(
            'users',
            'roles',
            'search',
            'selectedRole',
            'selectedStatus',
            'totalUsers',
            'activeUsers',
            'superAdminUsers',
            'adminUsers'
        ));
    }

    /**
     * Daftarkan anggota tim baru ke sistem.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar oleh pengguna lain.',
            'role.required' => 'Pilih peran / role pengguna.',
            'role.in' => 'Role yang dipilih tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => strtolower(trim($validated['email'])),
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('settings.users')
            ->with('success', 'Anggota tim baru berhasil ditambahkan.');
    }

    /**
     * Perbarui data anggota tim.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah digunakan oleh pengguna lain.',
            'role.required' => 'Pilih peran / role pengguna.',
            'role.in' => 'Role yang dipilih tidak valid.',
            'password.min' => 'Password baru minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        // Mencegah downgrade satu-satunya super admin
        if ($user->isSuperAdmin() && $validated['role'] !== User::ROLE_SUPER_ADMIN) {
            $superAdminCount = User::where('role', User::ROLE_SUPER_ADMIN)->count();
            if ($superAdminCount <= 1) {
                return back()
                    ->withInput()
                    ->with('error', 'Tidak dapat mengubah role satu-satunya Super Admin dalam sistem.');
            }
        }

        $updateData = [
            'name' => $validated['name'],
            'email' => strtolower(trim($validated['email'])),
            'role' => $validated['role'],
        ];

        if (! empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()
            ->route('settings.users')
            ->with('success', "Data pengguna '{$user->name}' berhasil diperbarui.");
    }

    /**
     * Aktifkan atau nonaktifkan akun pengguna.
     */
    public function toggleStatus(Request $request, User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        // Mencegah menonaktifkan satu-satunya super admin aktif
        if ($user->isSuperAdmin() && $user->is_active) {
            $activeSuperAdminCount = User::where('role', User::ROLE_SUPER_ADMIN)->where('is_active', true)->count();
            if ($activeSuperAdminCount <= 1) {
                return back()->with('error', 'Tidak dapat menonaktifkan satu-satunya Super Admin aktif.');
            }
        }

        $newStatus = ! $user->is_active;
        $user->update(['is_active' => $newStatus]);

        $statusLabel = $newStatus ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('settings.users')
            ->with('success', "Akun '{$user->name}' berhasil {$statusLabel}.");
    }

    /**
     * Hapus anggota tim.
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->isSuperAdmin()) {
            $superAdminCount = User::where('role', User::ROLE_SUPER_ADMIN)->count();
            if ($superAdminCount <= 1) {
                return back()->with('error', 'Tidak dapat menghapus satu-satunya Super Admin dalam sistem.');
            }
        }

        $name = $user->name;
        $user->delete();

        return redirect()
            ->route('settings.users')
            ->with('success', "Pengguna '{$name}' berhasil dihapus.");
    }

    /**
     * Perbarui data profil akun pengguna yang sedang login.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar oleh pengguna lain.',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => strtolower(trim($validated['email'])),
        ]);

        return redirect()
            ->route('settings.users', ['tab' => 'profile'])
            ->with('success', 'Profil akun Anda berhasil diperbarui.');
    }

    /**
     * Perbarui kata sandi akun pengguna yang sedang login.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini yang Anda masukkan salah.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.different' => 'Password baru harus berbeda dari password saat ini.',
        ]);

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()
            ->route('settings.users', ['tab' => 'profile'])
            ->with('success', 'Kata sandi akun Anda berhasil diperbarui.');
    }
}
