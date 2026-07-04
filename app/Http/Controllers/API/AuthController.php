<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    /**
     * Roles that can be added/removed by regular users via role-management endpoints.
     */
    private const MANAGEABLE_ROLES = [
        'penjual_biasa',
        'pengepul',
        'pemilik_tambak',
    ];

    /*
    |--------------------------------------------------------------------------
    | Authentication Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Registrasi pengguna baru
     */
    public function register(Request $request): JsonResponse
    {
        $validator = $this->validateRegister($request);

        if ($validator->fails()) {
            return $this->validationError($validator);
        }

        $user = $this->createUser($request);

        // Support both 'role' (singular from web form) and 'roles' (array from API)
        $roles = $this->extractRolesFromRequest($request);
        $this->assignRolesToUser($user, $roles);
        $this->createUserCart($user);

        $token = $user->createToken('auth_token')->plainTextToken;

        return $this->successResponse('Registrasi berhasil', [
            'user'              => $user->load('roles'),
            'access_token'      => $token,
            'token_type'        => 'Bearer',
            'roles'             => $user->getRoleNames(),
            'primary_role'      => $user->getPrimaryRole(),
            'role_display'      => $user->getRoleDisplayName(),
            'all_role_displays' => $user->getAllRoleDisplayNames(),
        ], 201);
    }

    /**
     * Login pengguna
     */
    public function login(Request $request): JsonResponse
    {
        $validator = $this->validateLogin($request);

        if ($validator->fails()) {
            return $this->validationError($validator);
        }

        if (!Auth::attempt($request->only('email', 'password'))) {
            return $this->errorResponse('Email atau password salah', 401);
        }

        $user = User::where('email', $request->email)->firstOrFail();

        if ($user->is_banned) {
            Auth::logout();
            return $this->errorResponse('Akun Anda telah dinonaktifkan (banned). Silakan hubungi admin.', 403);
        }

        $device = $request->header('User-Agent', 'unknown_device');
        $token = $user->createToken('auth_token_' . substr($device, 0, 20))->plainTextToken;

        return $this->successResponse('Login berhasil', [
            'user'              => $user->load('roles'),
            'access_token'      => $token,
            'token_type'        => 'Bearer',
            'roles'             => $user->getRoleNames(),
            'primary_role'      => $user->getPrimaryRole(),
            'role_display'      => $user->getRoleDisplayName(),
            'all_role_displays' => $user->getAllRoleDisplayNames(),
            'has_coordinates'   => $user->hasCoordinates(),
            'coordinates'       => $user->getCoordinates(),
        ]);
    }

    /**
     * Logout pengguna
     */
    public function logout(Request $request): JsonResponse
    {
        // Delete current access token if it exists (for API/mobile auth)
        if ($request->user() && $request->user()->currentAccessToken()) {
            $request->user()->currentAccessToken()->delete();
        }

        // Also clear web session if it exists (for Web auth)
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
            if ($request->hasSession()) {
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }
        }

        return $this->successResponse('Logout berhasil');
    }

    /**
     * Save token to session for web authentication
     */
    public function saveSessionToken(Request $request): JsonResponse
    {
        $token = $request->input('token');

        if (!$token) {
            return $this->errorResponse('Invalid token', 400);
        }

        $accessToken = PersonalAccessToken::findToken($token);

        if (!$accessToken || !$accessToken->tokenable) {
            return $this->errorResponse('Invalid token', 400);
        }

        $request->session()->put('auth_token', $token);

        return $this->successResponse('Token saved to session');
    }

    /*
    |--------------------------------------------------------------------------
    | User Profile Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Mendapatkan detail pengguna yang sedang login
     */
    public function user(Request $request): JsonResponse
    {
        $user = $request->user()->load('roles');

        return $this->successResponse(null, [
            'user'              => $user,
            'roles'             => $user->getRoleNames(),
            'primary_role'      => $user->getPrimaryRole(),
            'all_role_displays' => $user->getAllRoleDisplayNames(),
            'is_seller'         => $user->isSeller(),
            'is_admin'          => $user->isAdmin(),
            'is_pengepul'       => $user->isPengepul(),
            'is_pemilik_tambak' => $user->isPemilikTambak(),
            'is_pembeli'        => $user->isPembeli(),
            'is_penjual_biasa'  => $user->isPenjualBiasa(),
        ]);
    }

    /**
     * Get user profile with store information
     */
    public function profile(Request $request): JsonResponse
    {
        return $this->handleWithTryCatch(function () use ($request) {
            $user = $this->getAuthenticatedUser($request);

            return $this->successResponse('Profil berhasil diambil', $user);
        });
    }

    /**
     * Memperbarui detail pengguna
     */
    public function update(Request $request): JsonResponse
    {
        $user = $request->user();

        $validator = $this->validateUpdate($request, $user);

        if ($validator->fails()) {
            return $this->validationError($validator);
        }

        if (!$this->verifyCurrentPassword($request, $user)) {
            return $this->errorResponse('Password saat ini tidak valid', 422);
        }

        $this->updateUserProfile($user, $request);

        return $this->successResponse('Profil berhasil diperbarui', [
            'user' => $user,
        ]);
    }

    /**
     * Memperbarui avatar pengguna
     */
    public function updateAvatar(Request $request): JsonResponse
    {
        return $this->handleWithTryCatch(function () use ($request) {
            $user = $this->getAuthenticatedUser($request);

            $validator = Validator::make($request->all(), [
                'avatar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            ]);

            if ($validator->fails()) {
                return $this->validationError($validator);
            }

            if ($request->hasFile('avatar')) {
                $path = $request->file('avatar')->store('avatars', 'public');
                $user->update(['avatar' => $path]);
                
                return $this->successResponse('Avatar berhasil diperbarui', [
                    'avatar' => $path,
                ]);
            }

            return $this->errorResponse('File avatar tidak ditemukan', 400);
        });
    }

    /**
     * Update store information for seller
     */
    public function updateStoreInfo(Request $request): JsonResponse
    {
        return $this->handleWithTryCatch(function () use ($request) {
            $user = $this->getAuthenticatedUser($request);

            $validator = $this->validateStoreInfo($request);

            if ($validator->fails()) {
                return $this->validationError($validator);
            }

            $user->update($this->getStoreInfoData($request));

            // Aktivasi role penjual_biasa saat user melengkapi data toko.
            $roleActivated = false;
            if (!$user->hasRole('penjual_biasa')) {
                $user->assignRole('penjual_biasa');
                $roleActivated = true;
            }

            $freshUser = $user->fresh()->load('roles');

            Log::info('Store info updated successfully', [
                'user_id'    => $user->id,
                'store_name' => $request->nama_toko,
                'role_activated' => $roleActivated,
                'all_roles' => $freshUser->getRoleNames(),
            ]);

            return $this->successResponse('Informasi toko berhasil diperbarui', [
                'user' => $freshUser,
                'roles' => $freshUser->getRoleNames(),
                'primary_role' => $freshUser->getPrimaryRole(),
                'role_activated' => $roleActivated,
            ]);
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Role Management Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Register user sebagai seller/penjual_biasa
     */
    public function registerAsSeller(Request $request): JsonResponse
    {
        return $this->handleWithTryCatch(function () use ($request) {
            $user = $this->getAuthenticatedUser($request);

            if ($user->hasRole('penjual_biasa')) {
                return $this->errorResponse('Anda sudah terdaftar sebagai penjual', 400);
            }

            $user->assignRole('penjual_biasa');

            Log::info('User registered as seller', [
                'user_id'   => $user->id,
                'new_roles' => $user->fresh()->getRoleNames(),
            ]);

            return $this->successResponse('Berhasil mendaftar sebagai penjual', $this->getRoleResponseData($user));
        });
    }

    /**
     * Add additional role to user
     */
    public function addRole(Request $request): JsonResponse
    {
        return $this->handleWithTryCatch(function () use ($request) {
            $user = $this->getAuthenticatedUser($request);
            $manageableRoles = $this->getManageableRoles();

            $validator = Validator::make($request->all(), [
                'role' => ['required', 'string', Rule::in($manageableRoles)],
            ], [
                'role.required' => 'Role wajib diisi.',
                'role.in' => 'Role tidak valid. Role yang dapat ditambahkan: ' . implode(', ', $manageableRoles),
            ]);

            if ($validator->fails()) {
                return $this->validationError($validator);
            }

            $role = $request->role;

            if ($user->hasRole($role)) {
                return $this->errorResponse("Anda sudah memiliki role {$role}", 400);
            }

            $user->assignRole($role);

            Log::info('Role added to user', [
                'user_id'    => $user->id,
                'added_role' => $role,
                'all_roles'  => $user->fresh()->getRoleNames(),
            ]);

            $roleDisplayName = User::ROLE_DISPLAY_NAMES[$role] ?? $role;

            return $this->successResponse("Berhasil menambah role {$roleDisplayName}", $this->getRoleResponseData($user));
        });
    }

    /**
     * Remove a role from user
     */
    public function removeRole(Request $request): JsonResponse
    {
        return $this->handleWithTryCatch(function () use ($request) {
            $user = $this->getAuthenticatedUser($request);
            $manageableRoles = $this->getManageableRoles();

            $validator = Validator::make($request->all(), [
                'role' => ['required', 'string', Rule::in($manageableRoles)],
            ], [
                'role.required' => 'Role wajib diisi.',
                'role.in' => 'Role tidak valid. Role yang dapat dihapus: ' . implode(', ', $manageableRoles),
            ]);

            if ($validator->fails()) {
                return $this->validationError($validator);
            }

            $role = $request->role;

            if (!$user->hasRole($role)) {
                return $this->errorResponse("Anda tidak memiliki role {$role}", 400);
            }

            if ($user->roles->count() <= 1) {
                return $this->errorResponse('Tidak dapat menghapus role. Anda harus memiliki minimal 1 role.', 400);
            }

            $user->removeRole($role);

            Log::info('Role removed from user', [
                'user_id'         => $user->id,
                'removed_role'    => $role,
                'remaining_roles' => $user->fresh()->getRoleNames(),
            ]);

            return $this->successResponse('Role berhasil dihapus', $this->getRoleResponseData($user));
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Private Helper Methods - Validation
    |--------------------------------------------------------------------------
    */

    private function validateRegister(Request $request)
    {
        $allowedRoles = $this->getAllowedRegistrationRoles();

        return Validator::make($request->all(), [
            'name'      => 'required|string|max:255',
            'email'     => 'required|string|email|max:255|unique:users',
            'password'  => 'required|string|min:8|confirmed',
            'phone'     => 'nullable|string|max:20',
            // Support both singular 'role' (web form) and plural 'roles' (API)
            'role'      => ['nullable', 'string', Rule::in($allowedRoles)],
            'roles'     => 'nullable|array',
            'roles.*'   => ['string', Rule::in($allowedRoles)],
            'latitude'  => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ], [
            'email.unique' => 'Email ini sudah terdaftar. Silakan gunakan email lain.',
            'role.in' => 'Role tidak valid. Role yang tersedia: ' . implode(', ', $allowedRoles),
            'roles.*.in' => 'Ada role pada daftar roles yang tidak valid. Role yang tersedia: ' . implode(', ', $allowedRoles),
        ]);
    }

    /**
     * Extract roles dari request (support role singular dan roles array)
     */
    private function extractRolesFromRequest(Request $request): array
    {
        $allowedRoles = $this->getAllowedRegistrationRoles();

        // Prioritas: roles array > role singular > default 'pembeli'
        if ($request->has('roles') && is_array($request->roles) && !empty($request->roles)) {
            $roles = array_values(array_unique(array_filter($request->roles, function ($role) use ($allowedRoles) {
                return in_array($role, $allowedRoles, true);
            })));

            return empty($roles) ? ['pembeli'] : $roles;
        }

        if ($request->has('role') && !empty($request->role)) {
            return in_array($request->role, $allowedRoles, true) ? [$request->role] : ['pembeli'];
        }

        return ['pembeli'];
    }

    private function getAllowedRegistrationRoles(): array
    {
        return array_values(array_filter(User::VALID_ROLES, function (string $role) {
            return $role !== 'admin';
        }));
    }

    private function getManageableRoles(): array
    {
        return self::MANAGEABLE_ROLES;
    }

    private function validateLogin(Request $request)
    {
        return Validator::make($request->all(), [
            'email'    => 'required|string|email',
            'password' => 'required|string',
        ]);
    }

    private function validateUpdate(Request $request, User $user)
    {
        return Validator::make($request->all(), [
            'name'             => 'sometimes|string|max:255',
            'email'            => 'sometimes|string|email|max:255|unique:users,email,' . $user->id,
            'current_password' => 'sometimes|required_with:password|string',
            'password'         => 'sometimes|string|min:8|confirmed',
            'avatar'           => 'sometimes|image|mimes:jpeg,png,jpg|max:5120',
        ]);
    }

    private function validateStoreInfo(Request $request)
    {
        return Validator::make($request->all(), [
            'nama_toko'           => 'required|string|max:255',
            'telepon'             => 'required|string|max:20',
            'alamat'              => 'required|string',
            'kota'                => 'required|string|max:100',
            'provinsi'            => 'required|string|max:100',
            'deskripsi'           => 'nullable|string',
            'jam_buka'            => 'nullable|string|max:10',
            'jam_tutup'           => 'nullable|string|max:10',
            'active'              => 'nullable|boolean',
            'bank_name'           => 'nullable|string|max:255',
            'account_number'      => 'nullable|string|max:50',
            'account_holder_name' => 'nullable|string|max:255',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Private Helper Methods - User Operations
    |--------------------------------------------------------------------------
    */

    private function createUser(Request $request): User
    {
        return User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'phone'     => $request->phone,
            'latitude'  => $request->latitude,
            'longitude' => $request->longitude,
        ]);
    }

    private function assignRolesToUser(User $user, array $roles): void
    {
        foreach ($roles as $role) {
            $user->assignRole($role);
        }
    }

    private function createUserCart(User $user): void
    {
        Cart::create(['user_id' => $user->id]);
    }

    private function verifyCurrentPassword(Request $request, User $user): bool
    {
        if ($request->has('current_password') && $request->has('password')) {
            return Hash::check($request->current_password, $user->password);
        }

        return true;
    }

    private function updateUserProfile(User $user, Request $request): void
    {
        $updateData = [];

        if ($request->has('name')) {
            $updateData['name'] = $request->name;
        }

        if ($request->has('email')) {
            $updateData['email'] = $request->email;
        }

        if ($request->has('phone')) {
            $updateData['phone'] = $request->phone;
        }

        if ($request->has('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $updateData['avatar'] = $path;
        }

        if (!empty($updateData)) {
            $user->update($updateData);
        }
    }

    private function getStoreInfoData(Request $request): array
    {
        return [
            'nama_toko'           => $request->nama_toko,
            'phone'               => $request->telepon,
            'alamat'              => $request->alamat,
            'kota'                => $request->kota,
            'provinsi'            => $request->provinsi,
            'deskripsi'           => $request->deskripsi,
            'jam_buka'            => $request->jam_buka,
            'jam_tutup'           => $request->jam_tutup,
            'active'              => $request->active ?? true,
            'bank_name'           => $request->bank_name,
            'account_number'      => $request->account_number,
            'account_holder_name' => $request->account_holder_name,
        ];
    }

    private function getAuthenticatedUser(Request $request): User
    {
        $user = $request->user();

        if (!$user) {
            abort(401, 'User tidak terautentikasi');
        }

        return $user;
    }

    private function getRoleResponseData(User $user): array
    {
        $freshUser = $user->fresh()->load('roles');

        return [
            'user'              => $freshUser,
            'roles'             => $freshUser->getRoleNames(),
            'all_role_displays' => $freshUser->getAllRoleDisplayNames(),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Private Helper Methods - Response
    |--------------------------------------------------------------------------
    */

    private function successResponse(?string $message = null, $data = null, int $code = 200): JsonResponse
    {
        $response = ['success' => true];

        if ($message) {
            $response['message'] = $message;
        }

        if ($data !== null) {
            $response['data'] = $data;
        }

        return response()->json($response, $code);
    }

    private function errorResponse(string $message, int $code = 400): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], $code);
    }

    private function validationError($validator): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Validasi gagal',
            'errors'  => $validator->errors(),
        ], 422);
    }

    private function handleWithTryCatch(callable $callback): JsonResponse
    {
        try {
            return $callback();
        } catch (\Exception $e) {
            Log::error('Controller error', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ]);

            return $this->errorResponse('Terjadi kesalahan server: ' . $e->getMessage(), 500);
        }
    }
    public function forgotPassword(\Illuminate\Http\Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);
        
        // Generate 6-digit OTP
        $otp = sprintf("%06d", mt_rand(1, 999999));
        
        // Save to password_reset_tokens
        \Illuminate\Support\Facades\DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            ['token' => $otp, 'created_at' => \Carbon\Carbon::now()]
        );
        
        try {
            \Illuminate\Support\Facades\Mail::to($request->email)->send(new \App\Mail\ResetPasswordOtpMail($otp));
            return $this->successResponse(null, 'Kode OTP berhasil dikirim ke email Anda. Silakan cek Inbox atau Spam.', 200);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Gagal mengirim email OTP: ' . $e->getMessage());
            return $this->errorResponse('Gagal mengirim email OTP. Pastikan SMTP Anda sudah terkonfigurasi dengan benar.', 500);
        }
    }

    public function verifyOtp(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|string|size:6'
        ]);

        $reset = \Illuminate\Support\Facades\DB::table('password_reset_tokens')
                    ->where('email', $request->email)
                    ->where('token', $request->otp)
                    ->first();

        if (!$reset) {
            return $this->errorResponse('Kode OTP salah atau tidak ditemukan.', 400);
        }

        // Check if OTP is older than 15 minutes
        if (\Carbon\Carbon::parse($reset->created_at)->addMinutes(15)->isPast()) {
            return $this->errorResponse('Kode OTP sudah kedaluwarsa. Silakan minta ulang.', 400);
        }

        return $this->successResponse(null, 'OTP valid.', 200);
    }

    public function resetPassword(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|string|size:6',
            'password' => 'required|string|min:8|confirmed'
        ]);

        $reset = \Illuminate\Support\Facades\DB::table('password_reset_tokens')
                    ->where('email', $request->email)
                    ->where('token', $request->otp)
                    ->first();

        if (!$reset) {
            return $this->errorResponse('Kode OTP salah atau tidak ditemukan.', 400);
        }

        if (\Carbon\Carbon::parse($reset->created_at)->addMinutes(15)->isPast()) {
            return $this->errorResponse('Kode OTP sudah kedaluwarsa.', 400);
        }

        $user = \App\Models\User::where('email', $request->email)->first();
        $user->password = \Illuminate\Support\Facades\Hash::make($request->password);
        $user->save();

        // Delete token so it can't be used again
        \Illuminate\Support\Facades\DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return $this->successResponse(null, 'Password berhasil direset. Silakan login dengan password baru.', 200);
    }
}

