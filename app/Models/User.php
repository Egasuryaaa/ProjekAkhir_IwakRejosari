<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Contracts\Role as RoleContract;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /*
    |--------------------------------------------------------------------------
    | Constants
    |--------------------------------------------------------------------------
    */

    /**
     * Role yang valid dalam sistem
     */
    public const VALID_ROLES = [
        'admin',
        'pembeli',
        'penjual_biasa',
        'pengepul',
        'pemilik_tambak',
    ];

    /**
     * Mapping nama role untuk display
     */
    public const ROLE_DISPLAY_NAMES = [
        'admin'          => 'Administrator',
        'pembeli'        => 'Pembeli',
        'penjual_biasa'  => 'Penjual Biasa',
        'pengepul'       => 'Pengepul',
        'pemilik_tambak' => 'Pemilik Tambak',
    ];

    /**
     * Prioritas role (untuk menentukan primary role)
     */
    private const ROLE_PRIORITY = [
        'admin',
        'pemilik_tambak',
        'pengepul',
        'penjual_biasa',
        'pembeli',
    ];

    /*
    |--------------------------------------------------------------------------
    | Model Configuration
    |--------------------------------------------------------------------------
    */

    /**
     * Default guard name untuk Spatie Permission
     */
    protected $guard_name = 'web';

    /**
     * Flag untuk mencegah infinite loop saat sync roles
     */
    private static bool $syncingRoles = false;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'roles_display',
        'latitude',
        'longitude',
        'avatar',
        'nama_toko',
        'alamat',
        'kota',
        'provinsi',
        'deskripsi',
        'jam_buka',
        'jam_tutup',
        'bank_name',
        'account_number',
        'account_holder_name',
        'active',
        'is_banned',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'latitude'          => 'decimal:8',
            'longitude'         => 'decimal:8',
            'active'            => 'boolean',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Boot Methods
    |--------------------------------------------------------------------------
    */

    protected static function booted(): void
    {
        static::updating(function (User $user) {
            if ($user->isDirty('roles_display') && !self::$syncingRoles) {
                self::$syncingRoles = true;
            }
        });

        static::updated(function (User $user) {
            if (self::$syncingRoles) {
                $user->syncRolesFromDisplayInternal();
                self::$syncingRoles = false;
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'penjual_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function sellerLocations(): HasMany
    {
        return $this->hasMany(SellerLocation::class);
    }

    public function sellerLocation(): HasOne
    {
        return $this->hasOne(SellerLocation::class)->latest();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function collectors(): HasMany
    {
        return $this->hasMany(Collector::class);
    }

    public function roleUpgradeRequests(): HasMany
    {
        return $this->hasMany(RoleUpgradeRequest::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Role Check Methods
    |--------------------------------------------------------------------------
    */

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isPembeli(): bool
    {
        return $this->hasRole('pembeli');
    }

    public function isPenjualBiasa(): bool
    {
        return $this->hasRole('penjual_biasa');
    }

    public function isPengepul(): bool
    {
        return $this->hasRole('pengepul');
    }

    public function isPemilikTambak(): bool
    {
        return $this->hasRole('pemilik_tambak');
    }

    public function isSeller(): bool
    {
        return $this->hasAnyRole(['penjual_biasa', 'pemilik_tambak', 'pengepul']);
    }

    /*
    |--------------------------------------------------------------------------
    | Permission Check Methods
    |--------------------------------------------------------------------------
    */

    public function canManageProducts(): bool
    {
        return $this->hasAnyRole(['admin', 'penjual_biasa', 'pemilik_tambak']);
    }

    public function canBulkPurchase(): bool
    {
        return $this->hasAnyRole(['admin', 'pengepul']);
    }

    public function canManageTambak(): bool
    {
        return $this->hasAnyRole(['admin', 'pemilik_tambak']);
    }

    /*
    |--------------------------------------------------------------------------
    | Role Display Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Get primary role berdasarkan prioritas
     */
    public function getPrimaryRole(): ?string
    {
        foreach (self::ROLE_PRIORITY as $role) {
            if ($this->hasRole($role)) {
                return $role;
            }
        }

        return $this->roles->first()?->name;
    }

    /**
     * Get nama display untuk primary role
     */
    public function getRoleDisplayName(): string
    {
        $primaryRole = $this->getPrimaryRole();

        return self::ROLE_DISPLAY_NAMES[$primaryRole] ?? 'Unknown';
    }

    /**
     * Get semua role sebagai display names
     */
    public function getAllRoleDisplayNames(): array
    {
        return $this->roles
            ->pluck('name')
            ->map(fn($role) => self::ROLE_DISPLAY_NAMES[$role] ?? $role)
            ->toArray();
    }

    /*
    |--------------------------------------------------------------------------
    | Role Management Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Assign default role (pembeli) jika belum ada role
     */
    public function assignDefaultRole(): void
    {
        if ($this->roles->isEmpty()) {
            $this->assignRole('pembeli');
        }
    }

    /**
     * Tambah role tanpa menghapus role yang ada
     */
    public function addRole(string $role): void
    {
        if (!$this->hasRole($role)) {
            $this->assignRole($role);
        }
    }

    /**
     * Hapus role dari user (pastikan minimal ada 1 role)
     */
    public function removeUserRole(string $role): void
    {
        if ($this->hasRole($role)) {
            $this->removeRole($role);
        }

        if ($this->roles->isEmpty()) {
            $this->assignRole('pembeli');
        }
    }

    /**
     * Upgrade shortcuts
     */
    public function upgradeToSeller(): void
    {
        $this->addRole('penjual_biasa');
    }

    public function upgradeToPengepul(): void
    {
        $this->addRole('pengepul');
    }

    public function upgradeToPemilikTambak(): void
    {
        $this->addRole('pemilik_tambak');
    }

    /*
    |--------------------------------------------------------------------------
    | Location Methods
    |--------------------------------------------------------------------------
    */

    public function hasCoordinates(): bool
    {
        return !is_null($this->latitude) && !is_null($this->longitude);
    }

    public function setCoordinates(float $latitude, float $longitude): void
    {
        $this->update([
            'latitude'  => $latitude,
            'longitude' => $longitude,
        ]);
    }

    public function getCoordinates(): ?array
    {
        if (!$this->hasCoordinates()) {
            return null;
        }

        return [
            'latitude'  => (float) $this->latitude,
            'longitude' => (float) $this->longitude,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Roles Display Sync Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Update kolom roles_display dari Spatie roles
     */
    public function updateRolesDisplay(): void
    {
        $this->load('roles');
        $rolesString = $this->roles->pluck('name')->unique()->implode(', ');

        DB::table('users')
            ->where('id', $this->id)
            ->update(['roles_display' => $rolesString]);
    }

    /**
     * Update roles_display tanpa trigger events
     */
    public function updateRolesDisplayQuietly(): void
    {
        $rolesString = $this->roles()->pluck('name')->unique()->implode(', ');

        DB::table('users')
            ->where('id', $this->id)
            ->update(['roles_display' => $rolesString]);
    }

    /**
     * Public method untuk sync roles dari roles_display
     */
    public function syncRolesFromDisplay(): void
    {
        $this->syncRolesFromDisplayInternal();
        $this->load('roles');
    }

    /**
     * Internal: Sync Spatie roles dari kolom roles_display
     */
    private function syncRolesFromDisplayInternal(): void
    {
        if (empty($this->roles_display)) {
            return;
        }

        $rolesArray = $this->parseRolesDisplayString($this->roles_display);
        $roleIds = $this->getRoleIdsByNames($rolesArray);

        $this->clearAndInsertRoles($roleIds);
        $this->load('roles');
    }

    /**
     * Parse string roles_display menjadi array
     */
    private function parseRolesDisplayString(string $rolesDisplay): array
    {
        $rolesArray = array_map('trim', explode(',', $rolesDisplay));
        $rolesArray = array_filter($rolesArray);
        $rolesArray = array_unique($rolesArray);
        $rolesArray = array_intersect($rolesArray, self::VALID_ROLES);

        return empty($rolesArray) ? ['pembeli'] : $rolesArray;
    }

    /**
     * Get role IDs by names
     */
    private function getRoleIdsByNames(array $roleNames): array
    {
        return Role::whereIn('name', $roleNames)
            ->where('guard_name', $this->guard_name)
            ->pluck('id')
            ->toArray();
    }

    /**
     * Clear existing roles dan insert yang baru
     */
    private function clearAndInsertRoles(array $roleIds): void
    {
        DB::table('model_has_roles')
            ->where('model_type', get_class($this))
            ->where('model_id', $this->id)
            ->delete();

        $insertData = array_map(fn($roleId) => [
            'role_id'    => $roleId,
            'model_type' => get_class($this),
            'model_id'   => $this->id,
        ], $roleIds);

        if (!empty($insertData)) {
            DB::table('model_has_roles')->insert($insertData);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Spatie Role Override Methods
    |--------------------------------------------------------------------------
    */

    /**
     * Override syncRoles untuk auto-update roles_display
     */
    public function syncRoles(...$roles)
    {
        self::$syncingRoles = true;

        $result = $this->roles()->sync($this->parseRolesForSync($roles));
        $this->load('roles');
        $this->updateRolesDisplayQuietly();

        self::$syncingRoles = false;

        return $result;
    }

    /**
     * Override assignRole untuk auto-update roles_display
     */
    public function assignRole(...$roles)
    {
        self::$syncingRoles = true;

        $parsedRoles = $this->parseRolesForAssign($roles);
        $model = $this->getModel();

        if ($model->exists) {
            $this->roles()->sync($parsedRoles, false);
            $model->load('roles');
            $this->updateRolesDisplayQuietly();
        } else {
            $this->assignRoleOnSave($parsedRoles, $model);
        }

        self::$syncingRoles = false;

        return $this;
    }

    /**
     * Parse roles untuk syncRoles method
     */
    private function parseRolesForSync($roles): array
    {
        return collect($roles)
            ->flatten()
            ->unique()
            ->reduce(function ($array, $role) {
                $storedRole = $this->getStoredRole($role);

                if ($storedRole instanceof RoleContract) {
                    $array[$storedRole->id] = [];
                }

                return $array;
            }, []);
    }

    /**
     * Parse roles untuk assignRole method
     */
    private function parseRolesForAssign($roles): array
    {
        return collect($roles)
            ->flatten()
            ->reduce(function ($array, $role) {
                if (empty($role)) {
                    return $array;
                }

                $storedRole = $this->getStoredRole($role);

                if (!$storedRole instanceof RoleContract) {
                    return $array;
                }

                $this->ensureModelSharesGuard($storedRole);
                $array[$storedRole->id] = [];

                return $array;
            }, []);
    }

    /**
     * Assign role ketika model baru disave
     */
    private function assignRoleOnSave(array $roles, $model): void
    {
        $class = get_class($model);

        $class::saved(function ($object) use ($roles, $model) {
            if ($model->getKey() != $object->getKey()) {
                return;
            }

            $model->roles()->sync($roles, false);
            $model->load('roles');
            $this->updateRolesDisplayQuietly();
        });
    }
}
