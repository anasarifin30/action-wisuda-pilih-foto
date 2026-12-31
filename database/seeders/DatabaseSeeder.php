<?php

namespace Database\Seeders;

use App\Models\ClientGallery;
use App\Models\GalleryPhoto;
use App\Models\Package;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@actionwisuda.id')],
            [
                'name' => 'Admin Action Wisuda',
                'password' => Hash::make((string) env('ADMIN_PASSWORD', '12345678')),
            ]
        );

        $this->call(PackageSeeder::class);

        $shouldSeedDemo = ! app()->environment('production')
            || filter_var(env('SEED_DEMO_GALLERY', false), FILTER_VALIDATE_BOOL);

        $demoPackage = $shouldSeedDemo ? Package::where('kode', 'act-person-1')->first() : null;
        if ($demoPackage !== null) {
            $demoGallery = ClientGallery::firstOrCreate(
                ['token' => 'demo-wisuda-2026'],
                [
                    'nama_klien' => 'Contoh Wisuda Demo',
                    'kampus' => 'Universitas Negeri Yogyakarta',
                    'no_wa' => '081234567890',
                    'tanggal_sesi' => now()->toDateString(),
                    'package_id' => $demoPackage->id,
                    'kuota_edit' => $demoPackage->kuota_edit,
                    'extra_edit' => 0,
                    'drive_folder_url' => 'https://drive.google.com/drive/folders/1ContohFolderDemoActionWisuda',
                    'drive_folder_id' => '1ContohFolderDemoActionWisuda',
                    'status' => ClientGallery::STATUS_MENUNGGU,
                ]
            );

            if ($demoGallery->photos()->count() === 0) {
                for ($i = 1; $i <= 30; $i++) {
                    GalleryPhoto::create([
                        'client_gallery_id' => $demoGallery->id,
                        'nama_file' => sprintf('ACT_WIS_%04d.jpg', $i),
                        'urutan' => $i,
                    ]);
                }
            }
        }
    }
}
