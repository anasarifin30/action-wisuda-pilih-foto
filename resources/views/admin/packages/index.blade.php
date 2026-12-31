@extends('layouts.admin')

@section('title', 'Paket & Kuota Edit - Action Wisuda')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="font-editorial text-2xl sm:text-3xl font-bold text-zinc-950">Paket Wisuda &amp; Kuota Foto Edit</h1>
        <p class="text-xs sm:text-sm text-zinc-600 mt-0.5">Atur daftar paket dan batas maksimal foto edit yang dapat dipilih oleh klien.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Tambah Paket -->
        <div class="card-3d rounded-2xl p-6 h-fit">
            <h2 class="font-bold text-zinc-950 mb-4 flex items-center gap-2">
                <i class="fas fa-plus-circle text-[#8C1D18]"></i> Tambah Paket Baru
            </h2>
            <form action="{{ route('admin.packages.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1">Nama Paket</label>
                    <input type="text" name="nama_paket" required placeholder="Misal: ACT FAMILY Graduation"
                           class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-sm outline-none">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1">Harga (Rp)</label>
                        <input type="number" name="harga" min="0" required placeholder="450000"
                               class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-sm outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-zinc-700 mb-1">Kuota Foto Edit</label>
                        <input type="number" name="kuota_edit" min="1" max="500" required placeholder="25"
                               class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-sm outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1">Durasi &amp; Lokasi</label>
                    <input type="text" name="durasi" placeholder="60 Menit (1 lokasi)"
                           class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-sm outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-zinc-700 mb-1">Keterangan Paket</label>
                    <textarea name="deskripsi" rows="3" placeholder="Rincian fasilitas paket..."
                              class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-sm outline-none"></textarea>
                </div>
                <button type="submit" class="btn-3d-red w-full rounded-xl font-bold py-2.5 text-sm">
                    Simpan Paket
                </button>
            </form>
        </div>

        <!-- Daftar Paket -->
        <div class="lg:col-span-2 space-y-4">
            @foreach($packages as $pkg)
                <div class="card-3d rounded-2xl p-5 space-y-4">
                    <form id="pkg-update-{{ $pkg->id }}" action="{{ route('admin.packages.update', $pkg) }}" method="POST" class="space-y-3">
                        @csrf
                        @method('PUT')
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="px-3 py-1 rounded-full bg-gradient-to-r from-[#8C1D18] to-[#661814] text-white text-xs font-extrabold">
                                Kuota: {{ $pkg->kuota_edit }} Foto
                            </span>
                            <span class="text-xs text-zinc-500">Dipakai di {{ $pkg->galleries_count }} sesi</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                            <div class="sm:col-span-2">
                                <label class="block text-[11px] font-bold text-zinc-600 mb-1">Nama Paket</label>
                                <input type="text" name="nama_paket" value="{{ $pkg->nama_paket }}" required
                                       class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-sm font-semibold outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-zinc-600 mb-1">Harga (Rp)</label>
                                <input type="number" name="harga" value="{{ $pkg->harga }}" min="0" required
                                       class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-sm outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-zinc-600 mb-1">Kuota Edit</label>
                                <input type="number" name="kuota_edit" value="{{ $pkg->kuota_edit }}" min="1" max="500" required
                                       class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-sm font-bold outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-zinc-600 mb-1">Durasi</label>
                                <input type="text" name="durasi" value="{{ $pkg->durasi }}"
                                       class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs outline-none">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-[11px] font-bold text-zinc-600 mb-1">Deskripsi</label>
                                <input type="text" name="deskripsi" value="{{ $pkg->deskripsi }}"
                                       class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-3 py-2 text-xs outline-none">
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2 pt-2 border-t border-red-900/10">
                            <label class="inline-flex items-center gap-2 text-xs font-semibold text-zinc-700 cursor-pointer">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox" name="is_active" value="1" @checked($pkg->is_active) class="rounded border-zinc-300 text-[#8C1D18]">
                                <span>Paket Aktif</span>
                            </label>

                            <button type="submit" class="btn-3d-dark px-4 py-1.5 rounded-xl text-xs font-bold">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>

                    @if($pkg->galleries_count === 0)
                        <form id="pkg-delete-{{ $pkg->id }}" action="{{ route('admin.packages.destroy', $pkg) }}" method="POST" class="flex justify-end pt-1">
                            @csrf
                            @method('DELETE')
                            <button type="button" onclick="konfirmasiHapusPaket({{ $pkg->id }}, @js($pkg->nama_paket))"
                                    class="px-3.5 py-1.5 rounded-xl bg-red-50 hover:bg-red-100 border border-red-200 text-[#8C1D18] text-xs font-bold transition-colors">
                                <i class="fas fa-trash-alt mr-1"></i> Hapus Paket
                            </button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function konfirmasiHapusPaket(id, nama) {
        Swal.fire({
            title: 'Hapus Paket?',
            text: `Paket "${nama}" akan dihapus permanen.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#8C1D18',
            cancelButtonColor: '#181010',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((res) => {
            if (res.isConfirmed) {
                document.getElementById(`pkg-delete-${id}`)?.submit();
            }
        });
    }
</script>
@endpush
