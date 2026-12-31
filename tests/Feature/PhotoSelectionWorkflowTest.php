<?php

namespace Tests\Feature;

use App\Models\ClientGallery;
use App\Models\GalleryPhoto;
use App\Models\Package;
use App\Models\User;
use App\Services\GoogleDriveFolderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PhotoSelectionWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_package_seeder_populates_all_five_official_packages(): void
    {
        $this->seed();

        $this->assertDatabaseHas('packages', [
            'kode' => 'act-person-1',
            'kuota_edit' => 20,
            'harga' => 325000,
        ]);
        $this->assertDatabaseHas('packages', [
            'kode' => 'act-person-2',
            'kuota_edit' => 40,
            'harga' => 500000,
        ]);
        $this->assertDatabaseHas('packages', [
            'kode' => 'act-premium',
            'kuota_edit' => 30,
            'harga' => 650000,
        ]);
        $this->assertDatabaseHas('packages', [
            'kode' => 'act-couple',
            'kuota_edit' => 30,
            'harga' => 475000,
        ]);
        $this->assertDatabaseHas('packages', [
            'kode' => 'act-group',
            'kuota_edit' => 30,
            'harga' => 575000,
        ]);
    }

    public function test_google_drive_folder_service_extracts_id_and_parses_public_folder(): void
    {
        $service = new GoogleDriveFolderService();

        $this->assertSame(
            '1AbCdEfGhIjKlMnOpQrStUvWxYz',
            $service->extractFolderId('https://drive.google.com/drive/folders/1AbCdEfGhIjKlMnOpQrStUvWxYz?usp=sharing')
        );

        Http::fake([
            'https://drive.google.com/embeddedfolderview*' => Http::response(
                '<div class="flip-entry">'
                . '<a href="https://drive.google.com/file/d/FILE001/view"><div class="flip-entry-title">WISUDA_001.jpg</div></a>'
                . '<a href="https://drive.google.com/file/d/FILE002/view"><div class="flip-entry-title">WISUDA_002.JPG</div></a>'
                . '<a href="https://drive.google.com/file/d/FILE003/view"><div class="flip-entry-title">catatan.txt</div></a>'
                . '</div>',
                200
            ),
        ]);

        $res = $service->fetchPhotosFromFolder('https://drive.google.com/drive/folders/1AbCdEfGhIjKlMnOpQrStUvWxYz');
        $this->assertTrue($res['ok']);
        $this->assertCount(2, $res['files']);
        $this->assertSame('WISUDA_001.jpg', $res['files'][0]['nama_file']);
        $this->assertSame('FILE001', $res['files'][0]['drive_file_id']);
    }

    public function test_google_drive_service_resolves_ca_bundle_and_handles_subfolders_and_private_pages(): void
    {
        $service = new GoogleDriveFolderService();
        $verify = $service->resolveVerifyOption();

        $this->assertNotFalse($verify);
        if (is_string($verify)) {
            $this->assertFileExists($verify);
            $this->assertFileIsReadable($verify);
        }

        Http::fake([
            'https://drive.google.com/embeddedfolderview*' => Http::sequence()
                ->push(
                    '<html><body><!-- accounts.google.com footer link -->'
                    . '<div class="flip-entry" id="entry-SUBDIR"><a href="https://drive.google.com/drive/folders/SUBDIR"><div class="flip-entry-title">Subfolder.jpg</div></a></div>'
                    . '<div class="flip-entry" id="entry-FILE10"><a href="https://drive.google.com/file/d/FILE10/view"><div class="flip-entry-title">IMG_10.jpg</div></a></div>'
                    . '<div class="flip-entry" id="entry-FILE2"><a href="https://drive.google.com/file/d/FILE2/view"><div class="flip-entry-title">IMG_2.jpg</div></a></div>'
                    . '</body></html>',
                    200
                )
                ->push(
                    '<html><body><a href="https://accounts.google.com/ServiceLogin">Sign in</a></body></html>',
                    200
                ),
        ]);

        $publicRes = $service->fetchPhotosFromFolder('https://drive.google.com/drive/folders/1AbCdEfGhIjKlMnOpQrStUvWxYz');
        $this->assertTrue($publicRes['ok']);
        $this->assertCount(2, $publicRes['files']);
        $this->assertSame('IMG_2.jpg', $publicRes['files'][0]['nama_file']);
        $this->assertSame('IMG_10.jpg', $publicRes['files'][1]['nama_file']);

        $privateRes = $service->fetchPhotosFromFolder('https://drive.google.com/drive/folders/1AbCdEfGhIjKlMnOpQrStUvWxYz');
        $this->assertFalse($privateRes['ok']);
        $this->assertStringContainsString('Privat', $privateRes['message']);
    }

    public function test_admin_creates_gallery_and_client_selection_enforces_package_quota_and_locking(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@actionwisuda.id')->firstOrFail();
        $paket1 = Package::where('kode', 'act-person-1')->firstOrFail();

        $names = [];
        for ($i = 1; $i <= 25; $i++) {
            $names[] = sprintf('IMG_%04d.jpg', $i);
        }

        $this->actingAs($admin)
            ->post('/admin/galeri', [
                'nama_klien' => 'Nadia Wisudawan',
                'kampus' => 'UGM',
                'no_wa' => '081234567890',
                'package_id' => $paket1->id,
                'auto_sync_drive' => '0',
                'manual_names' => implode("\n", $names),
            ])
            ->assertRedirect();

        $gallery = ClientGallery::where('nama_klien', 'Nadia Wisudawan')->firstOrFail();
        $this->assertSame(20, $gallery->totalKuota());
        $this->assertSame(25, $gallery->photos()->count());

        $photos = $gallery->photos()->get();

        // Pilih tepat 20 foto sesuai kuota ACT PERSON 1 -> semua berhasil
        for ($i = 0; $i < 20; $i++) {
            $this->postJson("/pilih/{$gallery->token}/toggle/{$photos[$i]->id}")
                ->assertOk()
                ->assertJson([
                    'ok' => true,
                    'is_selected' => true,
                    'selected_count' => $i + 1,
                    'total_kuota' => 20,
                ]);
        }

        // Foto ke-21 harus ditolak (HTTP 422) karena kuota penuh
        $this->postJson("/pilih/{$gallery->token}/toggle/{$photos[20]->id}")
            ->assertStatus(422)
            ->assertJson([
                'ok' => false,
                'selected_count' => 20,
                'total_kuota' => 20,
            ]);

        // Simpan catatan edit foto pertama
        $this->postJson("/pilih/{$gallery->token}/note/{$photos[0]->id}", [
            'catatan_edit' => 'Mohon cerahkan wajah',
        ])->assertOk()->assertJson(['ok' => true]);

        // Kirim pilihan final -> status terkirim & terkunci
        $this->post("/pilih/{$gallery->token}/submit", [
            'catatan_klien' => 'Tone warm natural ya kak',
        ])->assertRedirect("/pilih/{$gallery->token}");

        $gallery->refresh();
        $this->assertSame(ClientGallery::STATUS_TERKIRIM, $gallery->status);
        $this->assertTrue($gallery->isLocked());

        // Setelah dikunci, tidak boleh mengubah pilihan (HTTP 423)
        $this->postJson("/pilih/{$gallery->token}/toggle/{$photos[0]->id}")
            ->assertStatus(423);

        // Admin membuka kunci & menambah extra edit 5 foto, lalu mengekspor CSV
        $this->actingAs($admin)
            ->post("/admin/galeri/{$gallery->id}/toggle-lock")
            ->assertRedirect();

        $this->actingAs($admin)
            ->put("/admin/galeri/{$gallery->id}", [
                'nama_klien' => $gallery->nama_klien,
                'kampus' => $gallery->kampus,
                'no_wa' => $gallery->no_wa,
                'package_id' => $paket1->id,
                'extra_edit' => 5,
                'status' => ClientGallery::STATUS_MENUNGGU,
            ])
            ->assertRedirect();

        $gallery->refresh();
        $this->assertSame(25, $gallery->totalKuota());

        // Foto ke-21 kini bisa dipilih karena extra_edit +5
        $this->postJson("/pilih/{$gallery->token}/toggle/{$photos[20]->id}")
            ->assertOk()
            ->assertJson(['selected_count' => 21, 'total_kuota' => 25]);

        $this->actingAs($admin)
            ->get("/admin/galeri/{$gallery->id}")
            ->assertOk()
            ->assertSee('IMG_0001 OR IMG_0002');

        $this->actingAs($admin)
            ->get("/admin/galeri/{$gallery->id}/export-csv")
            ->assertOk();
    }

    public function test_pin_protection_guards_client_gallery(): void
    {
        $this->seed();
        $paket = Package::firstOrFail();

        $gallery = ClientGallery::create([
            'token' => 'pin-protected-session',
            'nama_klien' => 'Klien Privat',
            'package_id' => $paket->id,
            'kuota_edit' => $paket->kuota_edit,
            'access_pin' => '2026',
        ]);

        $photo = GalleryPhoto::create([
            'client_gallery_id' => $gallery->id,
            'nama_file' => 'PRIVAT_01.jpg',
            'urutan' => 1,
        ]);

        $this->get("/pilih/{$gallery->token}")
            ->assertOk()
            ->assertSee('Masukkan PIN Akses');

        $this->postJson("/pilih/{$gallery->token}/toggle/{$photo->id}")
            ->assertForbidden();

        $this->post("/pilih/{$gallery->token}/verify-pin", ['pin' => '2026'])
            ->assertRedirect("/pilih/{$gallery->token}");

        $this->postJson("/pilih/{$gallery->token}/toggle/{$photo->id}")
            ->assertOk()
            ->assertJson(['is_selected' => true]);
    }

    public function test_client_can_add_and_remove_extra_photo_packs_in_multiples_of_four_and_guards_selected_count(): void
    {
        $this->seed();
        $paket1 = Package::where('kode', 'act-person-1')->firstOrFail();

        $gallery = ClientGallery::create([
            'token' => 'extra-kuota-test',
            'nama_klien' => 'Budi Santoso',
            'package_id' => $paket1->id,
            'kuota_edit' => 20,
            'extra_edit' => 0,
        ]);

        $photos = [];
        for ($i = 1; $i <= 26; $i++) {
            $photos[] = GalleryPhoto::create([
                'client_gallery_id' => $gallery->id,
                'nama_file' => sprintf('EXTRA_%02d.jpg', $i),
                'urutan' => $i,
            ]);
        }

        // Klien menambah +4 extra foto -> Rp 20.000
        $this->postJson("/pilih/{$gallery->token}/extra-quota", ['action' => 'add'])
            ->assertOk()
            ->assertJson([
                'ok' => true,
                'kuota_dasar' => 20,
                'extra_edit' => 4,
                'extra_packs' => 1,
                'extra_cost' => 20000,
                'extra_cost_formatted' => 'Rp 20.000',
                'total_kuota' => 24,
            ]);

        // Klien menambah lagi +4 -> total +8 (Rp 40.000, total 28)
        $this->postJson("/pilih/{$gallery->token}/extra-quota", ['action' => 'add'])
            ->assertOk()
            ->assertJson([
                'extra_edit' => 8,
                'extra_packs' => 2,
                'extra_cost' => 40000,
                'total_kuota' => 28,
            ]);

        // Kurangi kembali 1 paket (-4) -> extra 4 (Rp 20.000)
        $this->postJson("/pilih/{$gallery->token}/extra-quota", ['action' => 'remove'])
            ->assertOk()
            ->assertJson([
                'extra_edit' => 4,
                'extra_cost' => 20000,
                'total_kuota' => 24,
            ]);

        // Pilih 22 foto -> berhasil karena kuota 24
        for ($i = 0; $i < 22; $i++) {
            $this->postJson("/pilih/{$gallery->token}/toggle/{$photos[$i]->id}")
                ->assertOk();
        }

        // Kurangi extra saat 22 foto sudah dipilih -> harus ditolak (422) karena melebihi kuota dasar 20
        $this->postJson("/pilih/{$gallery->token}/extra-quota", ['action' => 'remove'])
            ->assertStatus(422)
            ->assertJson(['ok' => false]);

        // Batalkan 2 foto sehingga jadi 20, lalu kurangi extra -> berhasil
        $this->postJson("/pilih/{$gallery->token}/toggle/{$photos[21]->id}")->assertOk();
        $this->postJson("/pilih/{$gallery->token}/toggle/{$photos[20]->id}")->assertOk();

        $this->postJson("/pilih/{$gallery->token}/extra-quota", ['action' => 'remove'])
            ->assertOk()
            ->assertJson([
                'extra_edit' => 0,
                'extra_cost' => 0,
                'total_kuota' => 20,
            ]);

        // Jika sudah terkirim/terkunci -> extra-quota ditolak (423)
        $this->post("/pilih/{$gallery->token}/submit")->assertRedirect("/pilih/{$gallery->token}");
        $this->postJson("/pilih/{$gallery->token}/extra-quota", ['action' => 'add'])
            ->assertStatus(423);
    }

    public function test_admin_update_preserves_tanggal_sesi_and_all_pages_render_cleanly(): void
    {
        $this->seed();
        $admin = User::where('email', 'admin@actionwisuda.id')->firstOrFail();
        $paket = Package::firstOrFail();

        $gallery = ClientGallery::create([
            'token' => 'smoke-render-2026',
            'nama_klien' => 'Siti Aminah',
            'kampus' => 'UNY',
            'tanggal_sesi' => '2026-06-15',
            'package_id' => $paket->id,
            'kuota_edit' => $paket->kuota_edit,
            'extra_edit' => 4,
        ]);

        $this->actingAs($admin)
            ->put("/admin/galeri/{$gallery->id}", [
                'nama_klien' => 'Siti Aminah Updated',
                'kampus' => 'UNY',
                'no_wa' => '081299988877',
                'tanggal_sesi' => '2026-06-15',
                'package_id' => $paket->id,
                'extra_edit' => 4,
                'status' => ClientGallery::STATUS_MENUNGGU,
            ])
            ->assertRedirect();

        $gallery->refresh();
        $this->assertSame('2026-06-15', $gallery->tanggal_sesi?->format('Y-m-d'));

        $this->get('/')->assertOk()->assertSee('Kelipatan 4 Foto / Rp 20.000');
        $this->get('/pilih/' . $gallery->token)->assertOk()->assertSee('Rp 20.000');
        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Siti Aminah Updated')
            ->assertSee('id="adminSidebar"', false)
            ->assertSee('id="sidebarToggleBtn"', false);
        $this->actingAs($admin)->get('/admin/paket')->assertOk();
        $this->actingAs($admin)->get('/admin/galeri/create')->assertOk();
        $this->actingAs($admin)->get("/admin/galeri/{$gallery->id}")->assertOk();
    }
}
