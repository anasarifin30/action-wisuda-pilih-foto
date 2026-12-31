<?php

namespace App\Http\Controllers;

use App\Models\ClientGallery;
use App\Models\GalleryPhoto;
use App\Models\Package;
use App\Services\GoogleDriveFolderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminGalleryController extends Controller
{
    public function __construct(private readonly GoogleDriveFolderService $driveService)
    {
    }

    public function index(Request $request): View
    {
        $status = trim((string) $request->query('status', ''));
        $search = trim((string) $request->query('q', ''));

        $query = ClientGallery::with('package')
            ->withCount([
                'photos',
                'photos as selected_photos_count' => static function ($q): void {
                    $q->where('is_selected', true);
                },
            ])
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        if ($status !== '') {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(static function ($q) use ($search): void {
                $q->where('nama_klien', 'like', "%{$search}%")
                    ->orWhere('kampus', 'like', "%{$search}%")
                    ->orWhere('token', 'like', "%{$search}%");
            });
        }

        $galleries = $query->paginate(12)->withQueryString();

        $stats = [
            'total' => ClientGallery::count(),
            'menunggu' => ClientGallery::where('status', ClientGallery::STATUS_MENUNGGU)->count(),
            'siap_edit' => ClientGallery::whereIn('status', [ClientGallery::STATUS_TERKIRIM, ClientGallery::STATUS_DIEDIT])->count(),
            'selesai' => ClientGallery::where('status', ClientGallery::STATUS_SELESAI)->count(),
        ];

        return view('admin.dashboard', compact('galleries', 'stats', 'status', 'search'));
    }

    public function create(): View
    {
        $packages = Package::where('is_active', true)->orderBy('urutan')->orderBy('id')->get();

        return view('admin.galleries.create', compact('packages'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_klien' => 'required|string|max:255',
            'kampus' => 'nullable|string|max:255',
            'no_wa' => 'nullable|string|max:30',
            'tanggal_sesi' => 'nullable|date',
            'package_id' => 'required|exists:packages,id',
            'extra_edit' => 'nullable|integer|min:0|max:500',
            'drive_folder_url' => 'nullable|string|max:500',
            'access_pin' => 'nullable|string|max:20',
            'manual_names' => 'nullable|string',
            'auto_sync_drive' => 'nullable|boolean',
        ], [
            'nama_klien.required' => 'Nama klien wajib diisi.',
            'package_id.required' => 'Paket wisuda wajib dipilih.',
            'package_id.exists' => 'Paket yang dipilih tidak ditemukan.',
        ]);

        $package = Package::findOrFail($validated['package_id']);
        $driveUrl = trim((string) ($validated['drive_folder_url'] ?? ''));
        $folderId = $driveUrl !== '' ? $this->driveService->extractFolderId($driveUrl) : null;

        $slugBase = Str::slug($validated['nama_klien']);
        $token = ($slugBase !== '' ? Str::limit($slugBase, 22, '') . '-' : '') . Str::lower(Str::random(6));

        $gallery = ClientGallery::create([
            'token' => $token,
            'nama_klien' => trim($validated['nama_klien']),
            'kampus' => trim((string) ($validated['kampus'] ?? '')) ?: null,
            'no_wa' => trim((string) ($validated['no_wa'] ?? '')) ?: null,
            'tanggal_sesi' => $validated['tanggal_sesi'] ?? null,
            'package_id' => $package->id,
            'kuota_edit' => $package->kuota_edit,
            'extra_edit' => (int) ($validated['extra_edit'] ?? 0),
            'drive_folder_url' => $driveUrl !== '' ? $driveUrl : null,
            'drive_folder_id' => $folderId,
            'access_pin' => trim((string) ($validated['access_pin'] ?? '')) ?: null,
            'status' => ClientGallery::STATUS_MENUNGGU,
        ]);

        $messages = ['Sesi pemilihan foto untuk ' . $gallery->nama_klien . ' berhasil dibuat.'];

        if ($request->boolean('auto_sync_drive', true) && $driveUrl !== '') {
            $sync = $this->driveService->fetchPhotosFromFolder($driveUrl);
            if ($sync['ok']) {
                $inserted = $this->upsertPhotosFromArray($gallery, $sync['files']);
                $messages[] = $sync['message'] . " ({$inserted} foto baru ditambahkan).";
            } else {
                $messages[] = 'Catatan Google Drive: ' . $sync['message'];
            }
        }

        $manualNames = trim((string) ($validated['manual_names'] ?? ''));
        if ($manualNames !== '') {
            $added = $this->importNamesInternal($gallery, $manualNames);
            $messages[] = "{$added} nama file manual berhasil ditambahkan.";
        }

        return redirect()
            ->route('admin.galleries.show', $gallery)
            ->with('success', implode(' ', $messages));
    }

    public function show(ClientGallery $gallery): View
    {
        $gallery->load('package');
        $packages = Package::where('is_active', true)->orderBy('urutan')->orderBy('id')->get();
        $allPhotos = $gallery->photos()->get();
        $selectedPhotos = $allPhotos->where('is_selected', true)->values();

        $lightroomList = $selectedPhotos
            ->map(static fn (GalleryPhoto $p): string => pathinfo($p->nama_file, PATHINFO_FILENAME))
            ->implode(' OR ');

        $waListLines = $selectedPhotos
            ->values()
            ->map(static function (GalleryPhoto $p, int $idx): string {
                $line = ($idx + 1) . '. ' . $p->nama_file;
                if (! empty($p->catatan_edit)) {
                    $line .= ' (' . $p->catatan_edit . ')';
                }

                return $line;
            })
            ->implode("\n");

        return view('admin.galleries.show', compact(
            'gallery',
            'packages',
            'allPhotos',
            'selectedPhotos',
            'lightroomList',
            'waListLines'
        ));
    }

    public function update(Request $request, ClientGallery $gallery): RedirectResponse
    {
        $validated = $request->validate([
            'nama_klien' => 'required|string|max:255',
            'kampus' => 'nullable|string|max:255',
            'no_wa' => 'nullable|string|max:30',
            'tanggal_sesi' => 'nullable|date',
            'package_id' => 'required|exists:packages,id',
            'extra_edit' => 'required|integer|min:0|max:500',
            'drive_folder_url' => 'nullable|string|max:500',
            'access_pin' => 'nullable|string|max:20',
            'status' => 'required|in:menunggu_pilihan,terkirim,sedang_diedit,selesai',
        ]);

        $package = Package::findOrFail($validated['package_id']);
        $driveUrl = trim((string) ($validated['drive_folder_url'] ?? ''));

        $gallery->update([
            'nama_klien' => trim($validated['nama_klien']),
            'kampus' => trim((string) ($validated['kampus'] ?? '')) ?: null,
            'no_wa' => trim((string) ($validated['no_wa'] ?? '')) ?: null,
            'tanggal_sesi' => $validated['tanggal_sesi'] ?? null,
            'package_id' => $package->id,
            'kuota_edit' => $package->kuota_edit,
            'extra_edit' => (int) $validated['extra_edit'],
            'drive_folder_url' => $driveUrl !== '' ? $driveUrl : null,
            'drive_folder_id' => $driveUrl !== '' ? $this->driveService->extractFolderId($driveUrl) : null,
            'access_pin' => trim((string) ($validated['access_pin'] ?? '')) ?: null,
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Pengaturan sesi galeri klien berhasil diperbarui.');
    }

    public function syncDrive(ClientGallery $gallery): RedirectResponse
    {
        if (empty($gallery->drive_folder_url)) {
            return back()->with('error', 'Tautan folder Google Drive belum diisi pada sesi ini.');
        }

        $sync = $this->driveService->fetchPhotosFromFolder($gallery->drive_folder_url);
        if (! $sync['ok']) {
            return back()->with('error', $sync['message']);
        }

        $added = $this->upsertPhotosFromArray($gallery, $sync['files']);

        return back()->with('success', $sync['message'] . " ({$added} foto baru ditambahkan).");
    }

    public function importNames(Request $request, ClientGallery $gallery): RedirectResponse
    {
        $request->validate([
            'names_text' => 'required|string',
        ], [
            'names_text.required' => 'Daftar nama file foto wajib diisi.',
        ]);

        $added = $this->importNamesInternal($gallery, (string) $request->input('names_text'));

        return back()->with('success', "{$added} nama file foto berhasil ditambahkan ke galeri.");
    }

    public function uploadPhotos(Request $request, ClientGallery $gallery): RedirectResponse
    {
        $request->validate([
            'photos' => 'required|array|min:1',
            'photos.*' => 'required|file|mimes:jpg,jpeg,png,webp|max:10240',
        ], [
            'photos.required' => 'Pilih minimal satu berkas foto untuk diunggah.',
            'photos.*.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 10 MB.',
        ]);

        $nextOrder = ((int) $gallery->photos()->max('urutan')) + 1;
        $added = 0;

        foreach ($request->file('photos', []) as $file) {
            $originalName = $file->getClientOriginalName();
            $path = $file->store('galleries/' . $gallery->id, 'public');

            $existing = $gallery->photos()->where('nama_file', $originalName)->first();
            if ($existing !== null) {
                if (! empty($existing->local_path)) {
                    Storage::disk('public')->delete($existing->local_path);
                }
                $existing->update(['local_path' => $path]);
            } else {
                GalleryPhoto::create([
                    'client_gallery_id' => $gallery->id,
                    'nama_file' => $originalName,
                    'local_path' => $path,
                    'urutan' => $nextOrder++,
                ]);
                $added++;
            }
        }

        return back()->with('success', "{$added} foto preview baru berhasil diunggah ke galeri.");
    }

    public function toggleLock(ClientGallery $gallery): RedirectResponse
    {
        if ($gallery->isLocked()) {
            $gallery->update([
                'status' => ClientGallery::STATUS_MENUNGGU,
                'submitted_at' => null,
            ]);

            return back()->with('success', 'Kunci pilihan dibuka. Klien kini dapat mengubah pilihannya kembali.');
        }

        $gallery->update([
            'status' => ClientGallery::STATUS_TERKIRIM,
            'submitted_at' => $gallery->submitted_at ?? now(),
        ]);

        return back()->with('success', 'Pilihan klien dikunci.');
    }

    public function exportCsv(ClientGallery $gallery): StreamedResponse
    {
        $selectedPhotos = $gallery->photos()
            ->where('is_selected', true)
            ->get();

        $filename = 'pilihan_edit_' . Str::slug($gallery->nama_klien) . '.csv';

        return response()->streamDownload(static function () use ($selectedPhotos, $gallery): void {
            $out = fopen('php://output', 'wb');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['No', 'Nama Klien', 'Paket', 'Kuota Dasar', 'Extra Foto', 'Biaya Extra', 'Nama File Foto', 'Base Name (Lightroom)', 'Catatan Edit', 'Tautan Google Drive']);

            foreach ($selectedPhotos as $idx => $photo) {
                fputcsv($out, [
                    $idx + 1,
                    $gallery->nama_klien,
                    $gallery->package?->nama_paket ?? '-',
                    $gallery->kuota_edit,
                    $gallery->extra_edit,
                    $gallery->formattedExtraCost(),
                    $photo->nama_file,
                    pathinfo($photo->nama_file, PATHINFO_FILENAME),
                    $photo->catatan_edit ?? '',
                    $photo->driveViewUrl() ?? '',
                ]);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    public function destroy(ClientGallery $gallery): RedirectResponse
    {
        $nama = $gallery->nama_klien;
        Storage::disk('public')->deleteDirectory('galleries/' . $gallery->id);
        $gallery->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', "Sesi galeri {$nama} berhasil dihapus.");
    }

    /**
     * @param  list<array{nama_file: string, drive_file_id: string, thumbnail_url: string}>  $files
     */
    private function upsertPhotosFromArray(ClientGallery $gallery, array $files): int
    {
        $existingMap = $gallery->photos()->pluck('id', 'nama_file')->all();
        $nextOrder = ((int) $gallery->photos()->max('urutan')) + 1;
        $added = 0;

        DB::transaction(function () use ($gallery, $files, &$existingMap, &$nextOrder, &$added): void {
            foreach ($files as $file) {
                $name = trim((string) ($file['nama_file'] ?? ''));
                if ($name === '') {
                    continue;
                }

                if (isset($existingMap[$name])) {
                    GalleryPhoto::where('id', $existingMap[$name])->update([
                        'drive_file_id' => $file['drive_file_id'] ?? null,
                        'thumbnail_url' => $file['thumbnail_url'] ?? null,
                    ]);
                } else {
                    $created = GalleryPhoto::create([
                        'client_gallery_id' => $gallery->id,
                        'nama_file' => $name,
                        'drive_file_id' => $file['drive_file_id'] ?? null,
                        'thumbnail_url' => $file['thumbnail_url'] ?? null,
                        'urutan' => $nextOrder++,
                    ]);
                    $existingMap[$name] = $created->id;
                    $added++;
                }
            }
        });

        return $added;
    }

    private function importNamesInternal(ClientGallery $gallery, string $rawText): int
    {
        $tokens = preg_split('/[\r\n,;]+/', $rawText) ?: [];
        $existingSet = $gallery->photos()->pluck('nama_file')->flip()->all();
        $nextOrder = ((int) $gallery->photos()->max('urutan')) + 1;
        $added = 0;

        foreach ($tokens as $token) {
            $name = trim($token);
            if ($name === '' || isset($existingSet[$name])) {
                continue;
            }

            GalleryPhoto::create([
                'client_gallery_id' => $gallery->id,
                'nama_file' => mb_substr($name, 0, 255),
                'urutan' => $nextOrder++,
            ]);
            $existingSet[$name] = true;
            $added++;
        }

        return $added;
    }
}
