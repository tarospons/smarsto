<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Member;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Demo Cashier account
        User::query()->firstOrCreate(
            ['identifier' => 'KASIR01'],
            [
                'password_hash' => Hash::make('password123'),
                'role' => User::ROLE_KASIR,
                'is_active' => true,
            ]
        );

        // Demo Student Member account
        $studentUser = User::query()->firstOrCreate(
            ['identifier' => '0071234567'],
            [
                'password_hash' => Hash::make('password123'),
                'role' => User::ROLE_MEMBER,
                'is_active' => true,
            ]
        );

        Member::query()->firstOrCreate(
            ['user_id' => $studentUser->id],
            [
                'member_type' => Member::TYPE_SISWA,
                'identity_number' => '0071234567',
                'full_name' => 'Ahmad Faiz',
                'department_or_class' => 'Kelas XII RPL 2',
            ]
        );

        // Demo Teacher Member account
        $teacherUser = User::query()->firstOrCreate(
            ['identifier' => '198501012010011001'],
            [
                'password_hash' => Hash::make('password123'),
                'role' => User::ROLE_MEMBER,
                'is_active' => true,
            ]
        );

        Member::query()->firstOrCreate(
            ['user_id' => $teacherUser->id],
            [
                'member_type' => Member::TYPE_GURU,
                'identity_number' => '198501012010011001',
                'full_name' => 'Budi Santoso, S.Pd.',
                'department_or_class' => 'Guru Produktif RPL',
            ]
        );

        // Categories
        $categories = [
            'Makanan Berat' => 1,
            'Camilan Sehat' => 2,
            'Minuman Dingin' => 3,
            'Paket Hemat Istirahat' => 4,
        ];

        $categoryMap = [];
        foreach ($categories as $name => $order) {
            $category = Category::query()->firstOrCreate(
                ['name' => $name],
                ['display_order' => $order]
            );
            $categoryMap[$name] = $category->id;
        }

        // Default Menus
        $menus = [
            [
                'category' => 'Makanan Berat',
                'name' => 'Nasi Ayam Katsu Teriyaki',
                'description' => 'Fillet ayam krispi renyah dengan saus khas teriyaki Jepang gurih manis, lalapan selada dan nasi hangat.',
                'price' => 18000,
                'current_stock' => 24,
                'is_available' => true,
            ],
            [
                'category' => 'Makanan Berat',
                'name' => 'Mie Goreng Spesial Telur',
                'description' => 'Mie kuning racikan bumbu rempah dengan suwiran ayam, caisim segar, dan telur mata sapi.',
                'price' => 14000,
                'current_stock' => 12,
                'is_available' => true,
            ],
            [
                'category' => 'Camilan Sehat',
                'name' => 'Roti Bakar Coklat Keju',
                'description' => 'Roti gandum bakar harum dengan lelehan cokelat tebal dan keju parut gurih melimpah.',
                'price' => 10000,
                'current_stock' => 18,
                'is_available' => true,
            ],
            [
                'category' => 'Camilan Sehat',
                'name' => 'Dimsum Ayam Kukus 4 pcs',
                'description' => 'Dimsum olahan daging ayam segar dan wortel dengan saus cocol pedas manis khas kantin.',
                'price' => 12000,
                'current_stock' => 0,
                'is_available' => false,
            ],
            [
                'category' => 'Minuman Dingin',
                'name' => 'Es Teh Lemon Madu Segar',
                'description' => 'Seduhan teh melati wangi dengan perasan lemon murni dan madu alami tanpa pemanis buatan.',
                'price' => 5000,
                'current_stock' => 35,
                'is_available' => true,
            ],
            [
                'category' => 'Minuman Dingin',
                'name' => 'Jus Jeruk Murni',
                'description' => '100% perasan jeruk peras manis kaya vitamin C untuk mengembalikan stamina belajar.',
                'price' => 8000,
                'current_stock' => 15,
                'is_available' => true,
            ],
            [
                'category' => 'Paket Hemat Istirahat',
                'name' => 'Paket Bento Sehat Siswa',
                'description' => 'Kombinasi nutrisi seimbang: Nasi putih, ayam fillet panggang madu, sayuran kukus, dan buah potong segar.',
                'price' => 22000,
                'current_stock' => 8,
                'is_available' => true,
            ],
        ];

        foreach ($menus as $menuData) {
            Menu::query()->firstOrCreate(
                ['name' => $menuData['name']],
                [
                    'category_id' => $categoryMap[$menuData['category']],
                    'description' => $menuData['description'],
                    'price' => $menuData['price'],
                    'current_stock' => $menuData['current_stock'],
                    'is_available' => $menuData['is_available'],
                ]
            );
        }
    }
}
