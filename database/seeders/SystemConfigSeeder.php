<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SystemConfigSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('system_configs')->insert([
            [
                'key'         => 'enable_special_permissions',
                'value'       => 'false',
                'description' => 'Bật/tắt chức năng cấp quyền đặc biệt cho người dùng tại trang admin. Giá trị: true | false',
                'created_at'  => now(),
                'updated_at'  => now(),
            ],
        ]);
    }
}
