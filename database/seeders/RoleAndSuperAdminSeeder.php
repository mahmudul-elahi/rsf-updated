<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class RoleAndSuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        foreach (UserRole::cases() as $role) {
            Role::firstOrCreate(['name' => $role->value]);
        }

        $password = $this->password();

        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );

        if ($admin->wasRecentlyCreated && ! app()->isLocal()) {
            $this->command?->warn("Admin password: {$password} (change it after you sign in)");
        }

        $admin->syncRoles([UserRole::ADMIN->value]);
    }

    /**
     * The easy password is only for a local copy. Anywhere else the admin gets a random one, shown once.
     */
    private function password(): string
    {
        return app()->isLocal() ? '12345678' : Str::password(20);
    }
}
