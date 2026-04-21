<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $this->call(RoleSeeder::class);
        $this->call(PermissionSeeder::class);
        $this->call(SystemConfigSeeder::class);

        User::factory()->create([
            'name' => 'SMB USER',
            'email' => 'user@smb.com',
            'role_id' => 2,
            'password' => bcrypt('123456')
        ]);

        User::factory()->create([
            'name' => 'SMB ADMIN',
            'email' => 'admin@smb.com',
            'role_id' => 1,
            'password' => bcrypt('123456')
        ]);

    }
}
