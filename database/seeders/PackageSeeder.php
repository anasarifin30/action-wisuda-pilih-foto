<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'kode' => 'act-person-1',
                'nama_paket' => 'ACT PERSON 1 Graduation',
                'harga' => 325000,
                'kuota_edit' => 20,
                'durasi' => '60 Menit (1 lokasi)',
                'deskripsi' => '1 Wisudawan + Keluarga + Teman, Unlimited Shot, All File via Google Drive, 20 Edit Foto Pilihan, Free Transport (dalam ringroad).',
                'is_active' => true,
                'urutan' => 1,
            ],
            [
                'kode' => 'act-person-2',
                'nama_paket' => 'ACT PERSON 2 Graduation',
                'harga' => 500000,
                'kuota_edit' => 40,
                'durasi' => '120 Menit (eksplor lokasi)',
                'deskripsi' => '1 Wisudawan + Keluarga + Teman, Unlimited Shot, All File via Google Drive, 40 Edit Foto Pilihan, Free Transport (dalam ringroad).',
                'is_active' => true,
                'urutan' => 2,
            ],
            [
                'kode' => 'act-premium',
                'nama_paket' => 'ACT PREMIUM Graduation',
                'harga' => 650000,
                'kuota_edit' => 30,
                'durasi' => '120 Menit (1 lokasi)',
                'deskripsi' => '1 Wisudawan + Keluarga + Teman, Unlimited Shot, All File via Google Drive, 30 Edit Foto Pilihan, Video Cinematic 1-2 menit, Free Transport.',
                'is_active' => true,
                'urutan' => 3,
            ],
            [
                'kode' => 'act-couple',
                'nama_paket' => 'ACT COUPLE Graduation',
                'harga' => 475000,
                'kuota_edit' => 30,
                'durasi' => '60 Menit (1 lokasi)',
                'deskripsi' => '2 Wisudawan + Personal + Established, Unlimited Shot, All File via Google Drive, 30 Edit Foto Pilihan, Free Transport (dalam ringroad).',
                'is_active' => true,
                'urutan' => 4,
            ],
            [
                'kode' => 'act-group',
                'nama_paket' => 'ACT GROUP Graduation',
                'harga' => 575000,
                'kuota_edit' => 30,
                'durasi' => '90 Menit (1 lokasi)',
                'deskripsi' => 'Group Max 8 person, Unlimited Shot, All File via Google Drive, 30 Edit Foto Pilihan, Free Transport (dalam ringroad).',
                'is_active' => true,
                'urutan' => 5,
            ],
        ];

        foreach ($packages as $pkg) {
            Package::updateOrCreate(
                ['kode' => $pkg['kode']],
                $pkg
            );
        }
    }
}
