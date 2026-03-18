<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        DB::table('roles')->upsert([
            [
                'id' => 1,
                'name' => 'admin',
                'description' => 'Quản trị viên - Có toàn quyền truy cập và quản lý hệ thống',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'name' => 'staff',
                'description' => 'Nhân viên - Quản lý đơn hàng, sản phẩm, tồn kho và phục vụ khách',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'name' => 'customer',
                'description' => 'Khách hàng - Đặt món, xem lịch sử đơn hàng và tích điểm',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ], ['id'], ['name', 'description', 'updated_at']);
    }
}
