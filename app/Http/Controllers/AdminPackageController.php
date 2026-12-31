<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminPackageController extends Controller
{
    public function index(): View
    {
        $packages = Package::withCount('galleries')
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        return view('admin.packages.index', compact('packages'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_paket' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'kuota_edit' => 'required|integer|min:1|max:500',
            'durasi' => 'nullable|string|max:120',
            'deskripsi' => 'nullable|string|max:1000',
            'urutan' => 'nullable|integer|min:0|max:999',
        ], [
            'nama_paket.required' => 'Nama paket wajib diisi.',
            'harga.required' => 'Harga paket wajib diisi.',
            'kuota_edit.required' => 'Kuota foto edit wajib diisi.',
            'kuota_edit.min' => 'Kuota foto edit minimal 1 foto.',
        ]);

        $baseKode = Str::slug($validated['nama_paket']);
        $kode = $baseKode !== '' ? $baseKode : 'paket-' . time();
        if (Package::where('kode', $kode)->exists()) {
            $kode .= '-' . Str::lower(Str::random(4));
        }

        Package::create([
            'kode' => $kode,
            'nama_paket' => trim($validated['nama_paket']),
            'harga' => (int) $validated['harga'],
            'kuota_edit' => (int) $validated['kuota_edit'],
            'durasi' => trim((string) ($validated['durasi'] ?? '')) ?: null,
            'deskripsi' => trim((string) ($validated['deskripsi'] ?? '')) ?: null,
            'is_active' => true,
            'urutan' => (int) ($validated['urutan'] ?? (Package::max('urutan') + 1)),
        ]);

        return back()->with('success', 'Paket baru berhasil ditambahkan.');
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        $validated = $request->validate([
            'nama_paket' => 'required|string|max:255',
            'harga' => 'required|integer|min:0',
            'kuota_edit' => 'required|integer|min:1|max:500',
            'durasi' => 'nullable|string|max:120',
            'deskripsi' => 'nullable|string|max:1000',
            'urutan' => 'nullable|integer|min:0|max:999',
            'is_active' => 'nullable|boolean',
        ], [
            'nama_paket.required' => 'Nama paket wajib diisi.',
            'harga.required' => 'Harga paket wajib diisi.',
            'kuota_edit.required' => 'Kuota foto edit wajib diisi.',
        ]);

        $package->update([
            'nama_paket' => trim($validated['nama_paket']),
            'harga' => (int) $validated['harga'],
            'kuota_edit' => (int) $validated['kuota_edit'],
            'durasi' => trim((string) ($validated['durasi'] ?? '')) ?: null,
            'deskripsi' => trim((string) ($validated['deskripsi'] ?? '')) ?: null,
            'urutan' => (int) ($validated['urutan'] ?? $package->urutan),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', "Paket {$package->nama_paket} berhasil diperbarui.");
    }

    public function destroy(Package $package): RedirectResponse
    {
        if ($package->galleries()->exists()) {
            return back()->with('error', 'Paket tidak dapat dihapus karena masih digunakan oleh sesi galeri klien.');
        }

        $nama = $package->nama_paket;
        $package->delete();

        return back()->with('success', "Paket {$nama} berhasil dihapus.");
    }
}
