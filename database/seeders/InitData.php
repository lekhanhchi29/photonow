<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InitData extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Init data for account admin
        // Lay thoi gian hien tai
        $timeNow = Carbon::now();
        DB::table('users')->insert([
            'name' => 'Admin',
            'email'      => 'admin@gmail.com',
            'password'   => Hash::make('12345678'),
            'phone'      => '0979847766',
            'role'       => 3,
            'created_at' => $timeNow,
            'updated_at' => $timeNow
        ]);
        // Init data for categories
        $categoryName = [
            'Cá nhân',
            'Cặp đôi',
            'Gia đình',
            'Nhóm',
            'HSSV',
            'Sự kiện'
        ];
        for ($i = 0; $i < 6; $i++) {
            DB::table('categories')->insert([
                'name'       => $categoryName[$i],
                'created_at' => $timeNow,
                'updated_at' => $timeNow
            ]);
        }
        //Init data for locations.
        $locations = [
            'Hà Nội',
            'TP. Hồ Chí Minh',
            'Đà Nẵng',
            'Huế',
            'Lâm Đồng',
            'Nha Trang',
            'Phú Yên',
            'Hòa Bình',
            'Hải Phòng',
            'Ninh Bình',
            'Quảng Ninh',
            'Hà Giang',
        ];
        for ($i = 0; $i < 12; $i++) {
            DB::table('locations')->insert([
                'name'       => $locations[$i],
                'created_at' => $timeNow,
                'updated_at' => $timeNow
            ]);
        }
    }
}
