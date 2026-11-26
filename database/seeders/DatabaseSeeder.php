<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@inventaris.lab'],
            [
                'name' => 'Rian Pratama',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        $categories = [
            'Perangkat Jaringan',
            'Hardware',
            'Networking',
            'Tools & Maintenance',
        ];

        foreach ($categories as $name) {
            Category::firstOrCreate(['name' => $name]);
        }

        $networking = Category::where('name', 'Perangkat Jaringan')->first();
        $hardware = Category::where('name', 'Hardware')->first();
        $tools = Category::where('name', 'Tools & Maintenance')->first();

        if ($networking) {
            Item::updateOrCreate(
                ['kode_barang' => 'BRG-001'],
                ['category_id' => $networking->id, 'nama_barang' => 'Kabel Fiber', 'stok' => 300, 'kondisi' => 'baik']
            );
        }
        if ($hardware) {
            Item::updateOrCreate(
                ['kode_barang' => 'BRG-002'],
                ['category_id' => $hardware->id, 'nama_barang' => 'Komputer PC Core i7', 'stok' => 20, 'kondisi' => 'baik']
            );
        }
        if ($tools) {
            Item::updateOrCreate(
                ['kode_barang' => 'BRG-003'],
                ['category_id' => $tools->id, 'nama_barang' => 'Kabel LAN', 'stok' => 100, 'kondisi' => 'baik']
            );
        }
    }
}
