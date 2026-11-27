<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintResponse;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Aman dijalankan berulang kali (tidak membuat data ganda)
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            ['name' => 'Admin Desa', 'password' => 'admindesa', 'role' => 'admin']
        );

        $warga = User::firstOrCreate(
            ['email' => 'warga@desa.test'],
            [
                'name' => 'Budi Santoso',
                'password' => 'password',
                'role' => 'warga',
                'phone' => '081234567890',
                'address' => 'RT 02 / RW 01',
            ]
        );

        foreach (Category::DEFAULTS as $category) {
            Category::firstOrCreate(['name' => $category['name']], ['icon' => $category['icon']]);
        }

        // Contoh pengaduan hanya dibuat jika belum ada pengaduan sama sekali
        if (Complaint::exists()) {
            return;
        }

        $cat = Category::pluck('id', 'name');

        $c1 = Complaint::create([
            'user_id' => $warga->id,
            'category_id' => $cat['Jalan Rusak'],
            'title' => 'Jalan berlubang di depan balai desa',
            'description' => 'Terdapat lubang besar di jalan utama depan balai desa. Sudah membahayakan pengendara motor, terutama saat hujan karena tertutup genangan air.',
            'location' => 'Jl. Raya Desa, depan Balai Desa',
            'status' => 'diproses',
        ]);

        ComplaintResponse::create([
            'complaint_id' => $c1->id,
            'user_id' => $admin->id,
            'message' => 'Laporan diterima. Tim kami sudah survei lokasi dan perbaikan dijadwalkan minggu ini.',
        ]);

        Complaint::create([
            'user_id' => $warga->id,
            'category_id' => $cat['Penerangan Jalan'],
            'title' => 'Lampu jalan mati di RT 03',
            'description' => 'Tiga lampu jalan di gang RT 03 mati sejak dua minggu lalu sehingga area sangat gelap pada malam hari.',
            'location' => 'Gang Melati, RT 03 / RW 02',
            'status' => 'pending',
        ]);

        $c3 = Complaint::create([
            'user_id' => $warga->id,
            'category_id' => $cat['Kebersihan & Sampah'],
            'title' => 'Tumpukan sampah di pinggir sungai',
            'description' => 'Sampah menumpuk di pinggir sungai dekat jembatan dan mulai berbau. Mohon dijadwalkan pengangkutan.',
            'location' => 'Jembatan Sungai Kecil, Dusun 2',
            'status' => 'selesai',
        ]);

        ComplaintResponse::create([
            'complaint_id' => $c3->id,
            'user_id' => $admin->id,
            'message' => 'Sampah sudah diangkut oleh petugas kebersihan. Terima kasih atas laporannya.',
        ]);
    }
}
