<?php

namespace Database\Seeders;

use App\Models\Promo;
use Illuminate\Database\Seeder;

class PromoSeeder extends Seeder
{
    public function run(): void
    {
        // Contoh, NONAKTIF supaya tidak tampil di website sebelum Anda mengaturnya.
        Promo::firstOrCreate(['title' => 'Contoh Promo Akhir Pekan'], [
            'discount_label' => 'Diskon 10%',
            'badge' => 'Promo Spesial',
            'description' => 'Ubah atau hapus promo contoh ini di halaman admin.',
            'is_active' => false,
        ]);

        Promo::firstOrCreate(['title' => 'Contoh Promo: Paket Manis Akhir Pekan'], [
            'discount_label' => 'Contoh diskon 10%',
            'badge' => 'CONTOH',
            'description' => 'Data contoh untuk pratinjau admin. Pastikan produk, nilai diskon, syarat, dan masa berlaku sudah benar sebelum promo diaktifkan.',
            'is_active' => false,
            'show_in_bar' => false,
            'sort_order' => 99,
        ]);

        Promo::firstOrCreate(['title' => 'Demo Promo Foto - Ganti Sebelum Diaktifkan'], [
            'discount_label' => 'CONTOH FOTO',
            'badge' => 'DEMO',
            'description' => 'Contoh foto untuk pratinjau admin. Ganti informasi promo sebelum mengaktifkannya.',
            'image' => 'images/produk-hampers.webp',
            'is_active' => false,
            'show_in_bar' => false,
            'sort_order' => 98,
        ]);

        Promo::firstOrCreate(['title' => 'Demo Promo Video - Ganti Sebelum Diaktifkan'], [
            'discount_label' => 'CONTOH VIDEO',
            'badge' => 'DEMO',
            'description' => 'Video ini hanya untuk menguji pemutar. Ganti dengan video bakery sebelum mengaktifkannya.',
            'video' => 'videos/promo-video-demo.mp4',
            'is_active' => false,
            'show_in_bar' => false,
            'sort_order' => 97,
        ]);
    }
}
