<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat akun Admin tunggal
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'password' => bcrypt('admin123'),
            ]
        );

        // Buat Kategori Bawaan
        $kategori1 = \App\Models\Kategori::updateOrCreate(['nama_kategori' => 'Elektronik'], ['deskripsi' => 'Perangkat elektronik dan gadget']);
        $kategori2 = \App\Models\Kategori::updateOrCreate(['nama_kategori' => 'Pakaian'], ['deskripsi' => 'Pakaian pria, wanita, dan anak-anak']);
        $kategori3 = \App\Models\Kategori::updateOrCreate(['nama_kategori' => 'Makanan & Minuman'], ['deskripsi' => 'Bahan pangan dan minuman kemasan']);

        // Buat Barang Bawaan jika belum ada
        if (!\App\Models\Barang::where('nama_barang', 'Laptop ASUS VivoBook')->exists()) {
            $b1 = new \App\Models\Barang();
            $b1->nama_barang = 'Laptop ASUS VivoBook';
            $b1->harga_beli = 7500000;
            $b1->harga_jual = 9000000;
            $b1->kategori_id = $kategori1->id;
            $b1->satuan = 'unit';
            $b1->deskripsi = 'Laptop Intel Core i5, RAM 8GB, SSD 512GB.';
            $b1->stok = 3;
            $b1->save();
        }

        if (!\App\Models\Barang::where('nama_barang', 'Kaos Polos Hitam')->exists()) {
            $b2 = new \App\Models\Barang();
            $b2->nama_barang = 'Kaos Polos Hitam';
            $b2->harga_beli = 35000;
            $b2->harga_jual = 50000;
            $b2->kategori_id = $kategori2->id;
            $b2->satuan = 'pcs';
            $b2->deskripsi = 'Kaos polos katun combed 30s ukuran L.';
            $b2->stok = 25;
            $b2->save();
        }

        if (!\App\Models\Barang::where('nama_barang', 'Kopi Kapal Api 165g')->exists()) {
            $b3 = new \App\Models\Barang();
            $b3->nama_barang = 'Kopi Kapal Api 165g';
            $b3->harga_beli = 12000;
            $b3->harga_jual = 15000;
            $b3->kategori_id = $kategori3->id;
            $b3->satuan = 'bungkus';
            $b3->deskripsi = 'Kopi bubuk instan legendaris.';
            $b3->stok = 5;
            $b3->save();
        }
    }
}
