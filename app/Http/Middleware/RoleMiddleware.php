<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles  Multiple roles can be passed
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Silahkan login terlebih dahulu.'
                ], 401);
            }

            return redirect()->route('login')->with('error', 'Silahkan login terlebih dahulu.');
        }

        $user = $request->user();

        // If no roles specified, just check if authenticated
        if (empty($roles)) {
            return $next($request);
        }

        // Check if user has any of the specified roles using Spatie multi-role.
        $hasRole = $user->hasAnyRole($roles);

        if (!$hasRole) {
            $rolesList = implode(', ', $roles);

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => "Akses ditolak. Role yang diperlukan: {$rolesList}",
                    'required_roles' => $roles,
                    'user_roles' => $user->roles()->pluck('name')->toArray()
                ], 403);
            }

            return redirect()->back()->with('error', "Akses ditolak. Anda memerlukan role: {$rolesList}");
        }

        return $next($request);
    }

        /**
     * Check if user has admin role
     */
    public static function isAdmin(?User $user): bool
    {
        return $user ? $user->hasRole('admin') : false;
    }

    /**
     * Check if user is pembeli/customer
     */
    public static function isPembeli(?User $user): bool
    {
        return $user ? $user->hasRole('pembeli') : false;
    }

    /**
     * Check if user is penjual biasa (seller)
     */
    public static function isPenjualBiasa(?User $user): bool
    {
        return $user ? $user->hasRole('penjual_biasa') : false;
    }

    /**
     * Check if user is pengepul
     */
    public static function isPengepul(?User $user): bool
    {
        return $user ? $user->hasRole('pengepul') : false;
    }

    /**
     * Check if user is pemilik tambak
     */
    public static function isPemilikTambak(?User $user): bool
    {
        return $user ? $user->hasRole('pemilik_tambak') : false;
    }

    /**
     * Check if user is any type of seller (penjual_biasa or pemilik_tambak)
     */
    public static function isSeller(?User $user): bool
    {
        return $user ? $user->hasAnyRole(['penjual_biasa', 'pemilik_tambak']) : false;
    }

    /**
     * Check if user can manage products
     */
    public static function canManageProducts(?User $user): bool
    {
        return $user ? $user->hasAnyRole(['admin', 'penjual_biasa', 'pemilik_tambak']) : false;
    }

    /**
     * Check if user can make bulk purchases
     */
    public static function canBulkPurchase(?User $user): bool
    {
        return $user ? $user->hasAnyRole(['admin', 'pengepul']) : false;
    }

    /**
     * Check if user can manage tambak
     */
    public static function canManageTambak(?User $user): bool
    {
        return $user ? $user->hasAnyRole(['admin', 'pemilik_tambak']) : false;
    }

    /**
     * Get user role hierarchy level (higher number = more privileges)
     */
    public static function getRoleLevel(?User $user): int
    {
        if (!$user) {
            return 0;
        }

        if ($user->hasRole('admin')) {
            return 100;
        }

        if ($user->hasRole('pemilik_tambak')) {
            return 80;
        }

        if ($user->hasRole('pengepul')) {
            return 70;
        }

        if ($user->hasRole('penjual_biasa')) {
            return 60;
        }

        if ($user->hasRole('pembeli')) {
            return 40;
        }

        return 0;
    }
}
