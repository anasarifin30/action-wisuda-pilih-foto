@extends('layouts.admin')

@section('title', 'Kelola Sesi: ' . $gallery->nama_klien . ' - Action Wisuda')

@section('content')
@php
    $st = $gallery->statusPresentation();
    $clientUrl = route('client.select', $gallery->token);
    $cleanWa = preg_replace('/[^0-9]/', '', (string) $gallery->no_wa);
    if (str_starts_with($cleanWa, '0')) {
        $cleanWa = '62' . substr($cleanWa, 1);
    }
    $waText = "Halo {$gallery->nama_klien}, berikut link untuk memilih {$gallery->totalKuota()} foto edit wisuda Anda dari Action Wisuda:\n{$clientUrl}" . (!empty($gallery->access_pin) ? "\nPIN Akses: {$gallery->access_pin}" : '');
    $waLink = $cleanWa !== '' ? ('https://wa.me/' . $cleanWa . '?text=' . urlencode($waText)) : null;
@endphp

<div class="space-y-6">
    <!-- Header Sesi -->
    <div class="card-3d rounded-3xl p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="space-y-1.5">
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold border {{ $st['badge'] }}">{{ $st['label'] }}</span>
                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold bg-zinc-950 text-white">
                    {{ $selectedPhotos->count() }} / {{ $gallery->totalKuota() }} Foto Dipilih
                </span>
                @if($gallery->extra_edit > 0)
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-50 border border-red-200 text-[#8C1D18]">
                        Extra +{{ $gallery->extra_edit }} Foto ({{ $gallery->formattedExtraCost() }})
                    </span>
                @endif
                @if($gallery->access_pin)
                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-bold bg-stone-100 text-zinc-700 border border-stone-300">
                        <i class="fas fa-key mr-1"></i> PIN: {{ $gallery->access_pin }}
                    </span>
                @endif
            </div>
            <h1 class="font-editorial text-2xl sm:text-3xl font-bold text-zinc-950">{{ $gallery->nama_klien }}</h1>
            <p class="text-xs sm:text-sm text-zinc-600">
                <strong class="text-[#661814]">{{ $gallery->package?->nama_paket }}</strong> &middot; {{ $gallery->kampus ?: 'Kampus belum diisi' }}
                @if($gallery->tanggal_sesi) &middot; {{ $gallery->tanggal_sesi->format('d M Y') }} @endif
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" onclick="salinTeks(@js($clientUrl), 'Link pemilihan klien berhasil disalin!')"
                    class="btn-3d-dark px-3.5 py-2 rounded-xl text-xs font-bold">
                <i class="fas fa-copy mr-1"></i> Salin Link Klien
            </button>

            @if($waLink)
                <a href="{{ $waLink }}" target="_blank" rel="noopener"
                   class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition-colors">
                    <i class="fab fa-whatsapp mr-1"></i> Kirim WA
                </a>
            @endif

            <a href="{{ $clientUrl }}" target="_blank" rel="noopener"
               class="btn-3d-white px-3.5 py-2 rounded-xl text-xs font-bold">
                <i class="fas fa-external-link-alt mr-1"></i> Buka Galeri Klien
            </a>

            <form action="{{ route('admin.galleries.toggle-lock', $gallery) }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn-3d-red px-3.5 py-2 rounded-xl text-xs font-bold">
                    <i class="fas {{ $gallery->isLocked() ? 'fa-unlock' : 'fa-lock' }} mr-1"></i>
                    {{ $gallery->isLocked() ? 'Buka Kunci Pilihan' : 'Kunci Pilihan' }}
                </button>
            </form>
        </div>
    </div>

    <!-- Hasil Pilihan Klien untuk Editor / Lightroom -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 card-3d rounded-3xl p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="font-bold text-zinc-950 text-base">Daftar Foto Pilihan Klien ({{ $selectedPhotos->count() }} / {{ $gallery->totalKuota() }})</h2>
                    <p class="text-xs text-zinc-500">Salin format pencarian (dipisah <code>OR</code>, contoh: <code>NAS00800 OR NAS00801 OR NAS00807</code>) untuk memfilter foto di Explorer, Google Drive, atau Lightroom.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="button" onclick="salinTeks(@js($lightroomList), 'Format pencarian (dipisah OR) berhasil disalin!')"
                            @disabled($selectedPhotos->isEmpty())
                            class="btn-3d-red px-3 py-1.5 rounded-xl text-xs font-bold">
                        <i class="fas fa-copy mr-1"></i> Salin Format Pencarian (OR)
                    </button>
                    <button type="button" onclick="salinTeks(@js($waListLines), 'Daftar foto bernomor disalin!')"
                            @disabled($selectedPhotos->isEmpty())
                            class="btn-3d-dark px-3 py-1.5 rounded-xl text-xs font-bold">
                        <i class="fas fa-list-ol mr-1"></i> Salin Daftar Teks
                    </button>
                    <a href="{{ route('admin.galleries.export-csv', $gallery) }}"
                       class="btn-3d-white px-3 py-1.5 rounded-xl text-xs font-bold inline-flex items-center">
                        <i class="fas fa-file-csv mr-1 text-[#8C1D18]"></i> Unduh CSV
                    </a>
                </div>
            </div>

            @if($gallery->catatan_klien)
                <div class="rounded-2xl bg-red-50 border border-red-200 p-3.5 text-xs text-[#661814]">
                    <strong>Catatan Umum Klien:</strong> {{ $gallery->catatan_klien }}
                </div>
            @endif

            @if($selectedPhotos->isNotEmpty())
                <div class="rounded-2xl bg-zinc-950 text-white p-4">
                    <div class="text-[11px] font-bold text-red-300 uppercase mb-1">Siap Tempel di Search Filter (Format OR):</div>
                    <div class="font-mono text-xs text-zinc-100 break-all select-all">{{ $lightroomList }}</div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 max-h-80 overflow-y-auto pr-1">
                    @foreach($selectedPhotos as $idx => $photo)
                        <div class="flex items-center gap-3 p-2.5 rounded-xl border border-red-900/15 bg-white">
                            <span class="w-6 h-6 rounded-lg bg-gradient-to-br from-[#8C1D18] to-[#661814] text-white text-[11px] font-bold flex items-center justify-center shrink-0">{{ $idx + 1 }}</span>
                            <div class="min-w-0 flex-1">
                                <div class="text-xs font-bold text-zinc-900 truncate">{{ $photo->nama_file }}</div>
                                @if($photo->catatan_edit)
                                    <div class="text-[11px] text-[#8C1D18] truncate">Catatan: {{ $photo->catatan_edit }}</div>
                                @endif
                            </div>
                            @if($photo->driveViewUrl())
                                <a href="{{ $photo->driveViewUrl() }}" target="_blank" rel="noopener" class="text-xs text-[#8C1D18] hover:underline shrink-0" title="Buka di Drive">
                                    <i class="fab fa-google-drive"></i>
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-red-900/20 p-8 text-center text-xs text-zinc-500">
                    Klien belum memilih foto pada sesi ini.
                </div>
            @endif
        </div>

        <!-- Pengaturan & Sinkronisasi Foto -->
        <div class="space-y-4">
            <!-- Sync Drive / Impor / Upload -->
            <div class="card-3d rounded-3xl p-5 space-y-4">
                <h3 class="font-bold text-zinc-950 text-sm"><i class="fab fa-google-drive text-[#8C1D18] mr-1.5"></i> Sumber Foto Galeri ({{ $allPhotos->count() }} Foto)</h3>

                @if($gallery->drive_folder_url)
                    <form action="{{ route('admin.galleries.sync-drive', $gallery) }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn-3d-red w-full py-2.5 px-4 rounded-xl text-xs font-bold">
                            <i class="fas fa-sync-alt mr-1.5"></i> Tarik / Sync Ulang dari Google Drive
                        </button>
                    </form>
                @endif

                <form action="{{ route('admin.galleries.upload-photos', $gallery) }}" method="POST" enctype="multipart/form-data" class="space-y-2 pt-2 border-t border-red-900/10">
                    @csrf
                    <label class="block text-xs font-bold text-zinc-700">Unggah Foto Preview Lokal (Multi-Upload)</label>
                    <input type="file" name="photos[]" multiple accept=".jpg,.jpeg,.png,.webp" required
                           class="block w-full text-xs text-zinc-600 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-red-50 file:text-[#661814] file:font-bold">
                    <button type="submit" class="btn-3d-dark w-full py-2 rounded-xl text-xs font-bold">
                        <i class="fas fa-upload mr-1"></i> Unggah Preview Foto
                    </button>
                </form>

                <form action="{{ route('admin.galleries.import-names', $gallery) }}" method="POST" class="space-y-2 pt-2 border-t border-red-900/10">
                    @csrf
                    <label class="block text-xs font-bold text-zinc-700">Tempel Daftar Nama File (Manual)</label>
                    <textarea name="names_text" rows="3" required placeholder="DSC00124.jpg&#10;DSC00125.jpg"
                              class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs font-mono outline-none"></textarea>
                    <button type="submit" class="btn-3d-white w-full py-2 rounded-xl text-xs font-bold">
                        <i class="fas fa-plus mr-1"></i> Tambah Nama File
                    </button>
                </form>
            </div>

            <!-- Edit Info Sesi -->
            <div class="card-3d rounded-3xl p-5 space-y-3">
                <h3 class="font-bold text-zinc-950 text-sm">Pengaturan Paket, Kuota &amp; Status</h3>
                <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" class="space-y-3 text-xs">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block font-bold text-zinc-700 mb-1">Nama Klien</label>
                        <input type="text" name="nama_klien" value="{{ $gallery->nama_klien }}" required class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 outline-none">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block font-bold text-zinc-700 mb-1">Kampus</label>
                            <input type="text" name="kampus" value="{{ $gallery->kampus }}" class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-zinc-700 mb-1">No. WA</label>
                            <input type="text" name="no_wa" value="{{ $gallery->no_wa }}" class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block font-bold text-zinc-700 mb-1">Tanggal Sesi</label>
                        <input type="date" name="tanggal_sesi" value="{{ optional($gallery->tanggal_sesi)->format('Y-m-d') }}" class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-zinc-700 mb-1">Paket</label>
                        <select name="package_id" class="input-brand w-full rounded-xl border border-zinc-300 px-3 py-2 bg-white outline-none">
                            @foreach($packages as $pkg)
                                <option value="{{ $pkg->id }}" @selected($gallery->package_id === $pkg->id)>
                                    {{ $pkg->nama_paket }} ({{ $pkg->kuota_edit }} Foto)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block font-bold text-zinc-700 mb-1">Extra Edit</label>
                            <input type="number" name="extra_edit" value="{{ $gallery->extra_edit }}" min="0" max="500" class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 outline-none">
                        </div>
                        <div>
                            <label class="block font-bold text-zinc-700 mb-1">PIN Akses</label>
                            <input type="text" name="access_pin" value="{{ $gallery->access_pin }}" class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 outline-none">
                        </div>
                    </div>
                    <div>
                        <label class="block font-bold text-zinc-700 mb-1">Link Folder Google Drive</label>
                        <input type="url" name="drive_folder_url" value="{{ $gallery->drive_folder_url }}" class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 outline-none">
                    </div>
                    <div>
                        <label class="block font-bold text-zinc-700 mb-1">Status Pengerjaan</label>
                        <select name="status" class="input-brand w-full rounded-xl border border-zinc-300 px-3 py-2 bg-white outline-none">
                            <option value="menunggu_pilihan" @selected($gallery->status === 'menunggu_pilihan')>Menunggu Pilihan</option>
                            <option value="terkirim" @selected($gallery->status === 'terkirim')>Pilihan Terkirim</option>
                            <option value="sedang_diedit" @selected($gallery->status === 'sedang_diedit')>Sedang Diedit</option>
                            <option value="selesai" @selected($gallery->status === 'selesai')>Selesai</option>
                        </select>
                    </div>
                    <button type="submit" class="btn-3d-dark w-full py-2.5 rounded-xl font-bold">
                        Simpan Perubahan
                    </button>
                </form>

                <form id="formDeleteGallery" action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" class="pt-2 border-t border-red-900/10">
                    @csrf
                    @method('DELETE')
                    <button type="button" onclick="konfirmasiHapusGaleri()" class="w-full py-2 rounded-xl bg-red-50 hover:bg-red-100 border border-red-200 text-[#8C1D18] text-xs font-bold transition-colors">
                        <i class="fas fa-trash-alt mr-1"></i> Hapus Sesi Ini
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function salinTeks(teks, pesan) {
        if (!teks) return;
        const onSuccess = () => {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil Disalin',
                text: pesan,
                timer: 1800,
                showConfirmButton: false
            });
        };

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(teks).then(onSuccess).catch(() => fallbackCopy(teks, onSuccess));
        } else {
            fallbackCopy(teks, onSuccess);
        }
    }

    function fallbackCopy(teks, onSuccess) {
        const ta = document.createElement('textarea');
        ta.value = teks;
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.focus();
        ta.select();
        try {
            const ok = document.execCommand('copy');
            if (ok) {
                onSuccess();
            } else {
                throw new Error('Copy failed');
            }
        } catch (err) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal Menyalin',
                text: 'Browser tidak mengizinkan penyalinan otomatis. Silakan salin secara manual.',
                confirmButtonColor: '#8C1D18'
            });
        } finally {
            document.body.removeChild(ta);
        }
    }

    function konfirmasiHapusGaleri() {
        Swal.fire({
            title: 'Hapus Sesi Galeri?',
            text: 'Seluruh daftar foto dan pilihan klien pada sesi ini akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#8C1D18',
            cancelButtonColor: '#181010',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((res) => {
            if (res.isConfirmed) {
                document.getElementById('formDeleteGallery')?.submit();
            }
        });
    }
</script>
@endpush
