<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@umkm.id'],
            [
                'name' => 'Admin Katalog UMKM',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        $umkm1 = User::updateOrCreate(
            ['email' => 'umkm@umkm.id'],
            [
                'name' => 'Kopi Ijen Lestari',
                'password' => Hash::make('password123'),
                'role' => 'umkm',
            ]
        );

        $umkm2 = User::updateOrCreate(
            ['email' => 'umkm2@umkm.id'],
            [
                'name' => 'Batik Osing Craft',
                'password' => Hash::make('password123'),
                'role' => 'umkm',
            ]
        );

        $kopi = Category::firstOrCreate(
            ['name' => 'Kopi Lokal'],
            ['description' => 'Produk biji dan bubuk kopi khas daerah']
        );

        $kuliner = Category::firstOrCreate(
            ['name' => 'Kuliner Khas'],
            ['description' => 'Makanan ringan dan oleh-oleh UMKM']
        );

        $kerajinan = Category::firstOrCreate(
            ['name' => 'Kerajinan & Batik'],
            ['description' => 'Karya tangan dan kain tradisional']
        );

        Product::updateOrCreate(
            ['user_id' => $umkm1->id, 'name' => 'Kopi Robusta Ijen 250gr'],
            [
                'category_id' => $kopi->id,
                'description' => 'Roasting medium, petik merah lereng Ijen.',
                'price' => 45000,
                'stock' => 24,
                'image' => '/images/kopi-ijen.svg',
            ]
        );

        Product::updateOrCreate(
            ['user_id' => $umkm1->id, 'name' => 'Bagiak Susu Banyuwangi'],
            [
                'category_id' => $kuliner->id,
                'description' => 'Kue kering tradisional rasa susu dan kayu manis.',
                'price' => 22000,
                'stock' => 4,
                'image' => '/images/bagiak-susu.svg',
            ]
        );

        Product::updateOrCreate(
            ['user_id' => $umkm2->id, 'name' => 'Syal Batik Gajah Oling'],
            [
                'category_id' => $kerajinan->id,
                'description' => 'Batik tulis motif khas Banyuwangi.',
                'price' => 135000,
                'stock' => 0,
                'image' => '/images/batik-osing.svg',
            ]
        );
    }
}
