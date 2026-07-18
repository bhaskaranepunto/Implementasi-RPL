<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Menu;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // ===== USERS (3 akun sesuai role) =====
        User::create([
            'name'     => 'Admin Pemilik',
            'username' => 'owner',
            'email'    => 'owner@smartcafe.id',
            'password' => Hash::make('password123'),
            'role'     => 'pemilik',
        ]);

        User::create([
            'name'     => 'Kasir SmartCafe',
            'username' => 'kasir',
            'email'    => 'kasir@smartcafe.id',
            'password' => Hash::make('password123'),
            'role'     => 'kasir',
        ]);

        User::create([
            'name'     => 'Staff Gudang',
            'username' => 'gudang',
            'email'    => 'gudang@smartcafe.id',
            'password' => Hash::make('password123'),
            'role'     => 'gudang',
        ]);

        // Akun karyawan untuk absensi
        User::create([
            'name'     => 'Maya Sari',
            'username' => 'maya',
            'email'    => 'maya.s@smartcafe.id',
            'password' => Hash::make('password123'),
            'role'     => 'kasir',
        ]);

        User::create([
            'name'     => 'Budi Santoso',
            'username' => 'budi',
            'email'    => 'budi.s@smartcafe.id',
            'password' => Hash::make('password123'),
            'role'     => 'kasir',
        ]);

        // ===== MENUS =====
        Menu::create([
            'name'         => 'Classic Flat White',
            'description'  => 'Double shot of espresso with silky micro-foam. Smooth and balanced flavor profile.',
            'price'        => 38000,
            'category'     => 'Beverages',
            'stock_status' => 'in_stock',
            'image_class'  => 'flatwhite',
            'tags'         => 'Beverages,Caffeine',
        ]);

        Menu::create([
            'name'         => 'Pain au Chocolat',
            'description'  => 'Croissant premium dengan isian coklat leleh, dipanggang segar setiap hari.',
            'price'        => 26000,
            'category'     => 'Food',
            'stock_status' => 'low_stock',
            'image_class'  => 'pastry',
            'tags'         => 'Food,Bakery',
        ]);

        Menu::create([
            'name'         => 'Pumpkin Spice Latte',
            'description'  => 'Limited edition autumnal favorite. Espresso, steamed milk, and real pumpkin.',
            'price'        => 48000,
            'category'     => 'Seasonal',
            'stock_status' => 'in_stock',
            'image_class'  => 'pumpkin',
            'tags'         => 'Seasonal,Beverages',
        ]);

        Menu::create([
            'name'         => 'Butter Croissant',
            'description'  => 'Authentic French-style croissant, handmade daily with premium European butter.',
            'price'        => 22000,
            'category'     => 'Food',
            'stock_status' => 'in_stock',
            'image_class'  => 'croissant',
            'tags'         => 'Food,Bakery',
        ]);

        Menu::create([
            'name'         => 'Iced Americano',
            'description'  => 'Kopi americano dengan es, segar dan kuat. Pilihan sempurna di siang hari.',
            'price'        => 28000,
            'category'     => 'Beverages',
            'stock_status' => 'in_stock',
            'image_class'  => 'flatwhite',
            'tags'         => 'Beverages,Caffeine,Cold',
        ]);

        // ===== EMPLOYEES =====
        Employee::create([
            'name'   => 'Maya Sari',
            'email'  => 'maya.employee@smartcafe.id',
            'role'   => 'kasir',
            'status' => 'on_shift',
        ]);

        Employee::create([
            'name'   => 'Budi Santoso',
            'email'  => 'budi.employee@smartcafe.id',
            'role'   => 'barista',
            'status' => 'off_shift',
        ]);

        Employee::create([
            'name'   => 'Rian Hidayat',
            'email'  => 'rian.h@smartcafe.id',
            'role'   => 'inventory',
            'status' => 'on_shift',
        ]);

        Employee::create([
            'name'   => 'Sinta Dewi',
            'email'  => 'sinta.d@smartcafe.id',
            'role'   => 'management',
            'status' => 'on_break',
        ]);

        Employee::create([
            'name'   => 'Elena Rodriguez',
            'email'  => 'elena.r@smartcafe.id',
            'role'   => 'barista',
            'status' => 'on_shift',
        ]);
    }
}
