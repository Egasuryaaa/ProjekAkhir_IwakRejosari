<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class SyncRolesFromDatabase extends Command
{
    /**
     * Role yang valid dalam sistem
     */
    private const VALID_ROLES = ['admin', 'pembeli', 'penjual_biasa', 'pengepul', 'pemilik_tambak'];

    /**
     * Default guard untuk Spatie Permission
     */
    private const GUARD_NAME = 'web';

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'roles:sync-from-db {--user= : Sync specific user by ID}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync Spatie roles dari kolom roles_display di database. Gunakan ini setelah edit langsung di phpMyAdmin.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $users = $this->getUsers();

        if ($users->isEmpty()) {
            return Command::FAILURE;
        }

        $this->info("Mensinkronisasi roles untuk {$users->count()} user...\n");

        $table = $this->syncUsersRoles($users);

        $this->displayResults($table);

        return Command::SUCCESS;
    }

    /**
     * Ambil users yang akan di-sync
     */
    private function getUsers()
    {
        $userId = $this->option('user');

        if ($userId) {
            $users = User::where('id', $userId)->get();

            if ($users->isEmpty()) {
                $this->error("User dengan ID {$userId} tidak ditemukan.");
            }

            return $users;
        }

        return User::all();
    }

    /**
     * Sync roles untuk semua users
     */
    private function syncUsersRoles($users): array
    {
        $table = [];

        foreach ($users as $user) {
            $table[] = $this->syncUserRole($user);
        }

        return $table;
    }

    /**
     * Sync role untuk satu user
     */
    private function syncUserRole(User $user): array
    {
        $oldRoles = $this->getOldRoles($user);
        $rolesArray = $this->parseRolesDisplay($user->roles_display);

        $this->updateUserRoles($user, $rolesArray);

        $user->load('roles');
        $newRoles = $user->roles->pluck('name')->unique()->implode(', ');

        return [
            $user->id,
            $user->name,
            $user->email,
            $user->roles_display ?: '(kosong)',
            $oldRoles,
            $newRoles,
        ];
    }

    /**
     * Ambil roles lama user
     */
    private function getOldRoles(User $user): string
    {
        return $user->roles->pluck('name')->unique()->implode(', ') ?: '(tidak ada)';
    }

    /**
     * Parse string roles_display menjadi array
     */
    private function parseRolesDisplay(?string $rolesDisplay): array
    {
        if (empty($rolesDisplay)) {
            return ['pembeli'];
        }

        $rolesArray = array_map('trim', explode(',', $rolesDisplay));
        $rolesArray = array_filter($rolesArray);
        $rolesArray = array_unique($rolesArray);
        $rolesArray = array_intersect($rolesArray, self::VALID_ROLES);

        return empty($rolesArray) ? ['pembeli'] : $rolesArray;
    }

    /**
     * Update roles user di tabel model_has_roles
     */
    private function updateUserRoles(User $user, array $rolesArray): void
    {
        $roleIds = Role::whereIn('name', $rolesArray)
            ->where('guard_name', self::GUARD_NAME)
            ->pluck('id')
            ->toArray();

        // Hapus roles lama
        DB::table('model_has_roles')
            ->where('model_type', get_class($user))
            ->where('model_id', $user->id)
            ->delete();

        // Insert roles baru
        $insertData = array_map(fn($roleId) => [
            'role_id' => $roleId,
            'model_type' => get_class($user),
            'model_id' => $user->id,
        ], $roleIds);

        if (!empty($insertData)) {
            DB::table('model_has_roles')->insert($insertData);
        }
    }

    /**
     * Tampilkan hasil sync
     */
    private function displayResults(array $table): void
    {
        $this->table(
            ['ID', 'Name', 'Email', 'roles_display', 'Roles Lama', 'Roles Baru'],
            $table
        );

        $this->info("\n✅ Sinkronisasi selesai!");
        $this->info("Spatie roles sekarang sesuai dengan kolom roles_display di database.");
    }
}
