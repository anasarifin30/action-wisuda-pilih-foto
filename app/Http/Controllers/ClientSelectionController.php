<?php

namespace App\Http\Controllers;

use App\Models\ClientGallery;
use App\Models\GalleryPhoto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ClientSelectionController extends Controller
{
    private function isPinAuthorized(Request $request, ClientGallery $gallery): bool
    {
        if (empty($gallery->access_pin)) {
            return true;
        }

        return $request->session()->get('gallery_pin_ok_' . $gallery->id) === true;
    }

    public function show(Request $request, string $token): View
    {
        $gallery = ClientGallery::with('package')->where('token', $token)->firstOrFail();

        if (! $this->isPinAuthorized($request, $gallery)) {
            return view('client.pin', compact('gallery'));
        }

        $photos = $gallery->photos()->get();
        $selectedCount = $photos->where('is_selected', true)->count();
        $totalKuota = $gallery->totalKuota();
        $extraStep = ClientGallery::EXTRA_STEP;
        $extraPricePerStep = ClientGallery::EXTRA_PRICE_PER_STEP;
        $extraCost = $gallery->extraCost();

        return view('client.select', compact(
            'gallery',
            'photos',
            'selectedCount',
            'totalKuota',
            'extraStep',
            'extraPricePerStep',
            'extraCost'
        ));
    }

    public function verifyPin(Request $request, string $token): RedirectResponse
    {
        $gallery = ClientGallery::where('token', $token)->firstOrFail();

        $request->validate([
            'pin' => 'required|string|max:20',
        ], [
            'pin.required' => 'PIN akses wajib diisi.',
        ]);

        if (! empty($gallery->access_pin) && hash_equals((string) $gallery->access_pin, trim((string) $request->input('pin')))) {
            $request->session()->put('gallery_pin_ok_' . $gallery->id, true);

            return redirect()->route('client.select', ['token' => $gallery->token]);
        }

        return back()->withErrors([
            'pin' => 'PIN akses tidak sesuai. Silakan periksa kembali pesan dari admin Action Wisuda.',
        ]);
    }

    public function togglePhoto(Request $request, string $token, GalleryPhoto $photo): JsonResponse
    {
        $gallery = ClientGallery::where('token', $token)->firstOrFail();
        abort_if($photo->client_gallery_id !== $gallery->id, 404);

        if (! $this->isPinAuthorized($request, $gallery)) {
            return response()->json([
                'ok' => false,
                'message' => 'Sesi PIN belum terverifikasi.',
            ], 403);
        }

        if ($gallery->isLocked()) {
            return response()->json([
                'ok' => false,
                'message' => 'Daftar pilihan foto sudah dikirim dan dikunci. Hubungi admin bila ingin mengubah pilihan.',
            ], 423);
        }

        $result = DB::transaction(function () use ($gallery, $photo): array {
            $lockedGallery = ClientGallery::where('id', $gallery->id)->lockForUpdate()->firstOrFail();
            $lockedPhoto = GalleryPhoto::where('id', $photo->id)->lockForUpdate()->firstOrFail();

            $totalKuota = $lockedGallery->totalKuota();
            $currentCount = GalleryPhoto::where('client_gallery_id', $lockedGallery->id)
                ->where('is_selected', true)
                ->count();

            if (! $lockedPhoto->is_selected) {
                if ($currentCount >= $totalKuota) {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'quota_full' => true,
                        'extra_step' => ClientGallery::EXTRA_STEP,
                        'extra_price' => ClientGallery::EXTRA_PRICE_PER_STEP,
                        'message' => "Kuota foto edit Anda sudah penuh ({$currentCount} / {$totalKuota} foto). Anda dapat menambah extra foto kelipatan " . ClientGallery::EXTRA_STEP . ' foto (Rp ' . number_format(ClientGallery::EXTRA_PRICE_PER_STEP, 0, ',', '.') . ') atau membatalkan salah satu foto.',
                        'selected_count' => $currentCount,
                        'total_kuota' => $totalKuota,
                        'is_selected' => false,
                    ];
                }

                $lockedPhoto->update([
                    'is_selected' => true,
                    'selected_at' => now(),
                ]);
                $currentCount++;
            } else {
                $lockedPhoto->update([
                    'is_selected' => false,
                    'selected_at' => null,
                ]);
                $currentCount = max(0, $currentCount - 1);
            }

            return [
                'ok' => true,
                'status' => 200,
                'message' => $lockedPhoto->is_selected ? 'Foto berhasil ditambahkan ke daftar edit.' : 'Foto dihapus dari daftar edit.',
                'selected_count' => $currentCount,
                'total_kuota' => $totalKuota,
                'is_selected' => (bool) $lockedPhoto->is_selected,
            ];
        });

        return response()->json([
            'ok' => $result['ok'],
            'message' => $result['message'],
            'selected_count' => $result['selected_count'],
            'total_kuota' => $result['total_kuota'],
            'is_selected' => $result['is_selected'],
            'quota_full' => $result['quota_full'] ?? false,
            'extra_step' => $result['extra_step'] ?? ClientGallery::EXTRA_STEP,
            'extra_price' => $result['extra_price'] ?? ClientGallery::EXTRA_PRICE_PER_STEP,
        ], $result['status']);
    }

    public function updateExtraQuota(Request $request, string $token): JsonResponse
    {
        $gallery = ClientGallery::where('token', $token)->firstOrFail();

        if (! $this->isPinAuthorized($request, $gallery)) {
            return response()->json([
                'ok' => false,
                'message' => 'Sesi PIN belum terverifikasi.',
            ], 403);
        }

        if ($gallery->isLocked()) {
            return response()->json([
                'ok' => false,
                'message' => 'Daftar pilihan foto sudah dikirim dan dikunci. Hubungi admin bila ingin mengubah extra foto.',
            ], 423);
        }

        $validated = $request->validate([
            'action' => 'nullable|in:add,remove',
            'extra_packs' => 'nullable|integer|min:0|max:50',
        ], [
            'action.in' => 'Aksi extra foto tidak valid.',
            'extra_packs.integer' => 'Jumlah paket extra harus berupa angka.',
            'extra_packs.min' => 'Jumlah paket extra minimal 0.',
            'extra_packs.max' => 'Jumlah paket extra maksimal 50 paket.',
        ]);

        if (! isset($validated['action']) && ! array_key_exists('extra_packs', $validated)) {
            return response()->json([
                'ok' => false,
                'message' => 'Parameter aksi atau jumlah paket extra wajib diisi.',
            ], 422);
        }

        $result = DB::transaction(function () use ($gallery, $validated): array {
            $lockedGallery = ClientGallery::where('id', $gallery->id)->lockForUpdate()->firstOrFail();
            $selectedCount = GalleryPhoto::where('client_gallery_id', $lockedGallery->id)
                ->where('is_selected', true)
                ->count();

            $currentExtra = max(0, (int) $lockedGallery->extra_edit);
            $step = ClientGallery::EXTRA_STEP;

            if (array_key_exists('extra_packs', $validated) && $validated['extra_packs'] !== null) {
                $newExtra = (int) $validated['extra_packs'] * $step;
            } elseif (($validated['action'] ?? null) === 'add') {
                $newExtra = ($currentExtra % $step !== 0)
                    ? (intdiv($currentExtra, $step) + 1) * $step
                    : $currentExtra + $step;

                if ($newExtra > 200) {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'message' => 'Batas maksimal penambahan extra foto adalah 200 foto (50 paket).',
                    ];
                }
            } else {
                if ($currentExtra <= 0) {
                    return [
                        'ok' => false,
                        'status' => 422,
                        'message' => 'Tidak ada extra foto yang dapat dikurangi.',
                    ];
                }

                $newExtra = ($currentExtra % $step !== 0)
                    ? intdiv($currentExtra, $step) * $step
                    : max(0, $currentExtra - $step);
            }

            $newTotalKuota = (int) $lockedGallery->kuota_edit + $newExtra;
            if ($selectedCount > $newTotalKuota) {
                $needRemove = $selectedCount - $newTotalKuota;

                return [
                    'ok' => false,
                    'status' => 422,
                    'message' => "Tidak dapat mengurangi extra foto karena saat ini Anda sudah memilih {$selectedCount} foto. Batalkan minimal {$needRemove} foto terlebih dahulu.",
                ];
            }

            $lockedGallery->update(['extra_edit' => $newExtra]);
            $lockedGallery->refresh();

            return [
                'ok' => true,
                'status' => 200,
                'message' => $newExtra > 0
                    ? "Extra kuota diperbarui: +{$lockedGallery->extra_edit} foto ({$lockedGallery->formattedExtraCost()})."
                    : 'Extra foto dihapus. Kuota kembali sesuai paket awal.',
                'kuota_dasar' => (int) $lockedGallery->kuota_edit,
                'extra_edit' => (int) $lockedGallery->extra_edit,
                'extra_packs' => $lockedGallery->extraPacks(),
                'extra_cost' => $lockedGallery->extraCost(),
                'extra_cost_formatted' => $lockedGallery->formattedExtraCost(),
                'total_kuota' => $lockedGallery->totalKuota(),
                'selected_count' => $selectedCount,
            ];
        });

        return response()->json($result, $result['status']);
    }

    public function updateNote(Request $request, string $token, GalleryPhoto $photo): JsonResponse
    {
        $gallery = ClientGallery::where('token', $token)->firstOrFail();
        abort_if($photo->client_gallery_id !== $gallery->id, 404);

        if (! $this->isPinAuthorized($request, $gallery)) {
            return response()->json([
                'ok' => false,
                'message' => 'Sesi PIN belum terverifikasi.',
            ], 403);
        }

        if ($gallery->isLocked()) {
            return response()->json([
                'ok' => false,
                'message' => 'Pilihan sudah dikunci sehingga catatan tidak dapat diubah.',
            ], 423);
        }

        $validated = $request->validate([
            'catatan_edit' => 'nullable|string|max:500',
        ]);

        $photo->update([
            'catatan_edit' => trim((string) ($validated['catatan_edit'] ?? '')) ?: null,
        ]);

        return response()->json([
            'ok' => true,
            'message' => 'Catatan edit foto tersimpan.',
            'catatan_edit' => $photo->catatan_edit ?? '',
        ]);
    }

    public function submit(Request $request, string $token): RedirectResponse
    {
        $gallery = ClientGallery::where('token', $token)->firstOrFail();
        abort_unless($this->isPinAuthorized($request, $gallery), 403);

        if ($gallery->isLocked()) {
            return back()->with('info', 'Pilihan foto Anda sudah terkirim sebelumnya.');
        }

        $selectedCount = $gallery->selectedCount();
        if ($selectedCount < 1) {
            return back()->with('error', 'Pilih minimal 1 foto terlebih dahulu sebelum mengirim daftar pilihan.');
        }

        if ($selectedCount > $gallery->totalKuota()) {
            return back()->with('error', "Jumlah foto terpilih ({$selectedCount}) melebihi batas kuota paket ({$gallery->totalKuota()}).");
        }

        $request->validate([
            'catatan_klien' => 'nullable|string|max:2000',
        ]);

        $gallery->update([
            'status' => ClientGallery::STATUS_TERKIRIM,
            'catatan_klien' => trim((string) ($request->input('catatan_klien', ''))) ?: $gallery->catatan_klien,
            'submitted_at' => now(),
        ]);

        $extraInfo = $gallery->extra_edit > 0
            ? " (+{$gallery->extra_edit} extra foto / {$gallery->formattedExtraCost()})"
            : '';

        return redirect()
            ->route('client.select', ['token' => $gallery->token])
            ->with('success', "Terima kasih! {$selectedCount} foto pilihan Anda{$extraInfo} telah terkirim ke tim editor Action Wisuda.");
    }
}
