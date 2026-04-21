<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('permissions')->insert([
            [
                'name'        => 'delete_links',
                'label'       => 'Xóa link',
                'description' => 'Cho phép người dùng xóa link của chính họ',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
            [
                'name'        => 'toggle_links',
                'label'       => 'Vô hiệu hóa / Kích hoạt link',
                'description' => 'Cho phép người dùng bật/tắt link của chính họ',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
