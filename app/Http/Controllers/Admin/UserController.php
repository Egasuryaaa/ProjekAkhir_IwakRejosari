<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Constants
    |--------------------------------------------------------------------------
    */

    private const PAGINATION_SIZE = 15;
    private const GUARD_NAME = 'web';

    /*
    |--------------------------------------------------------------------------
    | CRUD Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Display a listing of users
     */
    public function index(Request $request): View
    {
        $users = $this->getUsersQuery($request)
            ->with('roles')
            ->latest()
            ->paginate(self::PAGINATION_SIZE);

        $roles = $this->getAvailableRoles();

        return view('admin.users.index', compact('users', 'roles'));
    }

    /**
     * Show the form for creating a new user
     */
    public function create(): View
    {
        $roles = $this->getAvailableRoles();

        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateStore($request);

        $user = $this->createUser($validated);
        $user->syncRoles($validated['roles']);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil dibuat.');
    }

    /**
     * Show the form for editing the user
     */
    public function edit(User $user): View
    {
        $user->load('roles');
        $roles = $this->getAvailableRoles();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $this->validateUpdate($request, $user);

        $this->updateUser($user, $validated);
        $this->updatePasswordIfProvided($user, $request, $validated);
        $user->syncRoles($validated['roles']);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Remove the specified user
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($this->isCurrentUser($user)) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        try {
            $user->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            // Check for integrity constraint violation (e.g., foreign key constraint)
            if ($e->getCode() == 23000) {
                return back()->with('error', 'User tidak dapat dihapus karena masih memiliki riwayat transaksi, alamat, atau data lain yang terikat di dalam sistem.');
            }
            throw $e;
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'User berhasil dihapus.');
    }

    /**
     * Toggle ban status of the specified user
     */
    public function toggleBan(User $user): RedirectResponse
    {
        if ($this->isCurrentUser($user)) {
            return back()->with('error', 'Anda tidak dapat mem-ban akun sendiri.');
        }

        $user->is_banned = !$user->is_banned;
        $user->save();

        $action = $user->is_banned ? 'diblokir' : 'dibuka dari daftar blokir';

        return back()->with('success', "User berhasil {$action}.");
    }

    /**
     * Toggle suspend status of the specified user
     */
    public function toggleSuspend(User $user): RedirectResponse
    {
        if ($this->isCurrentUser($user)) {
            return back()->with('error', 'Anda tidak dapat men-suspend akun sendiri.');
        }

        $user->is_suspended = !$user->is_suspended;
        
        // Jika admin membuka suspend, reset counter pembatalannya agar punya kesempatan baru
        if (!$user->is_suspended) {
            $user->sudden_cancellation_count = 0;
            // Also reset for collector model if they have one
            \App\Models\Collector::where('user_id', $user->id)->update(['sudden_cancellation_count' => 0]);
        }
        
        $user->save();

        $action = $user->is_suspended ? 'hak transaksinya ditangguhkan (suspend)' : 'dibuka dari daftar suspend';

        return back()->with('success', "User berhasil {$action}.");
    }

    /*
    |--------------------------------------------------------------------------
    | Private Helper Methods - Query
    |--------------------------------------------------------------------------
    */

    /**
     * Build users query with filters
     */
    private function getUsersQuery(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $query = $this->applySearchFilter($query, $request->search);
        }

        if ($request->filled('role')) {
            $query->role($request->role);
        }

        return $query;
    }

    /**
     * Apply search filter to query
     */
    private function applySearchFilter($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        });
    }

    /**
     * Get available roles for the web guard
     */
    private function getAvailableRoles()
    {
        return Role::where('guard_name', self::GUARD_NAME)->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Private Helper Methods - Validation
    |--------------------------------------------------------------------------
    */

    /**
     * Validate store request
     */
    private function validateStore(Request $request): array
    {
        return $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'nullable|string|max:20',
            'password' => 'required|min:8|confirmed',
            'roles'    => 'required|array|min:1',
            'roles.*'  => 'exists:roles,name',
        ]);
    }

    /**
     * Validate update request
     */
    private function validateUpdate(Request $request, User $user): array
    {
        return $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone'    => 'nullable|string|max:20',
            'password' => 'nullable|min:8|confirmed',
            'roles'    => 'required|array|min:1',
            'roles.*'  => 'exists:roles,name',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Private Helper Methods - User Operations
    |--------------------------------------------------------------------------
    */

    /**
     * Create a new user
     */
    private function createUser(array $validated): User
    {
        return User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'phone'    => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
        ]);
    }

    /**
     * Update user basic info
     */
    private function updateUser(User $user, array $validated): void
    {
        $user->update([
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
        ]);
    }

    /**
     * Update password if provided in request
     */
    private function updatePasswordIfProvided(User $user, Request $request, array $validated): void
    {
        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($validated['password']),
            ]);
        }
    }

    /**
     * Check if user is the current authenticated user
     */
    private function isCurrentUser(User $user): bool
    {
        return $user->id === Auth::id();
    }
}
