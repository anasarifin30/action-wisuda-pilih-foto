@extends('layouts.admin')

@section('title', 'Buat Sesi Klien Baru - Action Wisuda')

@section('content')
<div class="max-w-3xl space-y-6">
    <div class="flex items-center justify-between gap-4">
        <div>
            <h1 class="font-editorial text-2xl sm:text-3xl font-bold text-zinc-950">Buat Sesi Galeri Klien</h1>
            <p class="text-xs sm:text-sm text-zinc-600 mt-0.5">Isi data klien, pilih paket wisuda, dan tautkan folder Google Drive mentahan.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn-3d-white px-3.5 py-2 rounded-xl text-xs font-bold">
            &larr; Kembali
        </a>
    </div>

    <form action="{{ route('admin.galleries.store') }}" method="POST" class="card-3d rounded-3xl p-6 sm:p-8 space-y-5">
        @csrf

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-bold text-zinc-800 mb-1">Nama Klien / Wisudawan <span class="text-[#B9241D]">*</span></label>
                <input type="text" name="nama_klien" value="{{ old('nama_klien') }}" required placeholder="Contoh: Rania Putri, S.Kom."
                       class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-sm outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-zinc-800 mb-1">Asal Kampus</label>
                <input type="text" name="kampus" value="{{ old('kampus') }}" placeholder="Contoh: UGM / UNY / UMY"
                       class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-sm outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-zinc-800 mb-1">No. WhatsApp Klien</label>
                <input type="text" name="no_wa" value="{{ old('no_wa') }}" placeholder="Contoh: 081234567890"
                       class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-sm outline-none">
            </div>
            <div>
                <label class="block text-xs font-bold text-zinc-800 mb-1">Tanggal Sesi Foto</label>
                <input type="date" name="tanggal_sesi" value="{{ old('tanggal_sesi', now()->toDateString()) }}"
                       class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-sm outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-red-900/10">
            <div class="sm:col-span-2">
                <label for="package_id" class="block text-xs font-bold text-zinc-800 mb-1">Paket Wisuda <span class="text-[#B9241D]">*</span></label>
                <select id="package_id" name="package_id" required class="input-brand w-full rounded-xl border border-zinc-300 px-3.5 py-2.5 text-sm bg-white outline-none">
                    @foreach($packages as $pkg)
                        <option value="{{ $pkg->id }}" data-kuota="{{ $pkg->kuota_edit }}" @selected(old('package_id') == $pkg->id)>
                            {{ $pkg->nama_paket }} ({{ $pkg->kuota_edit }} Foto &mdash; {{ $pkg->formattedPrice() }})
                        </option>
                    @endforeach
                </select>
                <p id="kuotaPreviewText" class="text-[11px] text-[#661814] font-semibold mt-1"></p>
            </div>
            <div>
                <label for="extra_edit_input" class="block text-xs font-bold text-zinc-800 mb-1">Extra Edit Tambahan</label>
                <input id="extra_edit_input" type="number" name="extra_edit" value="{{ old('extra_edit', 0) }}" min="0" max="500"
                       class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-sm outline-none">
                <p id="extraCostPreview" class="text-[11px] text-zinc-500 mt-1">Kelipatan 4 foto = Rp 20.000</p>
            </div>
        </div>

        <div class="space-y-3 pt-2 border-t border-red-900/10">
            <div>
                <label class="block text-xs font-bold text-zinc-800 mb-1">Link Folder Google Drive (Mentahan)</label>
                <input type="url" name="drive_folder_url" value="{{ old('drive_folder_url') }}"
                       placeholder="https://drive.google.com/drive/folders/..."
                       class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-sm outline-none">
                <p class="text-[11px] text-zinc-500 mt-1">
                    Pastikan akses berbagi folder Google Drive disetel ke <strong>"Siapa saja yang memiliki link (Pelihat)"</strong> agar foto otomatis terbaca ke galeri pemilihan.
                </p>
            </div>

            <label class="inline-flex items-center gap-2 text-xs font-semibold text-zinc-700 cursor-pointer">
                <input type="hidden" name="auto_sync_drive" value="0">
                <input type="checkbox" name="auto_sync_drive" value="1" checked class="rounded border-zinc-300 text-[#8C1D18]">
                <span>Otomatis tarik daftar foto dari Google Drive saat disimpan</span>
            </label>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-red-900/10">
            <div>
                <label class="block text-xs font-bold text-zinc-800 mb-1">PIN Akses Klien (Opsional)</label>
                <input type="text" name="access_pin" value="{{ old('access_pin') }}" maxlength="20" placeholder="Kosongkan jika tanpa PIN"
                       class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-sm outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-bold text-zinc-800 mb-1">Atau Tempel Daftar Nama File Foto Manual (Opsional)</label>
            <textarea name="manual_names" rows="3" placeholder="Contoh (satu nama file per baris atau pisah koma):&#10;DSC00124.jpg&#10;DSC00125.jpg"
                      class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3.5 py-2.5 text-xs font-mono outline-none">{{ old('manual_names') }}</textarea>
        </div>

        <div class="pt-2 flex justify-end gap-3">
            <a href="{{ route('admin.dashboard') }}" class="btn-3d-white px-5 py-2.5 rounded-xl text-xs font-bold">Batal</a>
            <button type="submit" class="btn-3d-red px-6 py-2.5 rounded-xl text-xs sm:text-sm font-bold">
                <i class="fas fa-save mr-1.5"></i> Simpan &amp; Buat Link Klien
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const pkgSelect = document.getElementById('package_id');
    const previewEl = document.getElementById('kuotaPreviewText');
    const extraInput = document.getElementById('extra_edit_input');
    const extraCostPreview = document.getElementById('extraCostPreview');

    function updateKuotaInfo() {
        const opt = pkgSelect?.options[pkgSelect.selectedIndex];
        if (!opt || !previewEl) return;
        previewEl.textContent = 'Kuota bawaan paket ini: ' + opt.getAttribute('data-kuota') + ' foto pilihan edit.';
    }

    function updateExtraCostInfo() {
        if (!extraInput || !extraCostPreview) return;
        const val = Math.max(0, Number(extraInput.value || 0));
        if (val === 0) {
            extraCostPreview.textContent = 'Kelipatan 4 foto = Rp 20.000';
            extraCostPreview.className = 'text-[11px] text-zinc-500 mt-1';
            return;
        }
        const packs = Math.ceil(val / 4);
        const cost = (packs * 20000).toLocaleString('id-ID');
        extraCostPreview.textContent = `+${val} foto (${packs} paket x 4) = Rp ${cost}`;
        extraCostPreview.className = 'text-[11px] text-[#8C1D18] font-bold mt-1';
    }

    pkgSelect?.addEventListener('change', updateKuotaInfo);
    extraInput?.addEventListener('input', updateExtraCostInfo);
    updateKuotaInfo();
    updateExtraCostInfo();
</script>
@endpush
