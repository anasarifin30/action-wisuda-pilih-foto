@extends('layouts.admin')

@section('title', 'Sesi Galeri Klien - Action Wisuda')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-editorial text-2xl sm:text-3xl font-bold text-zinc-950">Sesi Galeri Pemilihan Foto</h1>
            <p class="text-xs sm:text-sm text-zinc-600 mt-0.5">Kelola link Google Drive klien, pantau progres pemilihan foto, dan salin daftar file untuk editor.</p>
        </div>

        <a href="{{ route('admin.galleries.create') }}"
           class="btn-3d-red inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold">
            <i class="fas fa-plus"></i> Buat Sesi Klien Baru
        </a>
    </div>

    <!-- KPI Cards 3D -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="card-3d-dark rounded-2xl p-5 text-white">
            <div class="text-xs font-bold uppercase tracking-wider text-red-200/80">Total Sesi</div>
            <div class="text-3xl font-extrabold mt-1">{{ $stats['total'] }}</div>
        </div>
        <div class="card-3d rounded-2xl p-5">
            <div class="text-xs font-bold uppercase tracking-wider text-zinc-500">Menunggu Pilihan</div>
            <div class="text-3xl font-extrabold text-zinc-900 mt-1">{{ $stats['menunggu'] }}</div>
        </div>
        <div class="card-3d-maroon rounded-2xl p-5 text-white">
            <div class="text-xs font-bold uppercase tracking-wider text-red-100/80">Siap / Sedang Edit</div>
            <div class="text-3xl font-extrabold mt-1">{{ $stats['siap_edit'] }}</div>
        </div>
        <div class="card-3d rounded-2xl p-5">
            <div class="text-xs font-bold uppercase tracking-wider text-emerald-700">Selesai</div>
            <div class="text-3xl font-extrabold text-emerald-700 mt-1">{{ $stats['selesai'] }}</div>
        </div>
    </div>

    <!-- Filter -->
    <form method="GET" action="{{ route('admin.dashboard') }}" class="card-3d rounded-2xl p-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama klien, kampus, atau token..."
               class="input-brand flex-1 rounded-xl border border-zinc-300 bg-white px-3.5 py-2 text-sm outline-none">
        <select name="status" class="input-brand rounded-xl border border-zinc-300 px-3.5 py-2 text-sm bg-white outline-none">
            <option value="">-- Semua Status --</option>
            <option value="menunggu_pilihan" @selected($status === 'menunggu_pilihan')>Menunggu Pilihan</option>
            <option value="terkirim" @selected($status === 'terkirim')>Pilihan Terkirim</option>
            <option value="sedang_diedit" @selected($status === 'sedang_diedit')>Sedang Diedit</option>
            <option value="selesai" @selected($status === 'selesai')>Selesai</option>
        </select>
        <div class="grid grid-cols-2 sm:flex gap-2">
            <button type="submit" class="btn-3d-dark px-4 py-2 rounded-xl text-xs font-bold">Filter</button>
            <a href="{{ route('admin.dashboard') }}" class="btn-3d-white px-4 py-2 rounded-xl text-xs font-bold inline-flex items-center justify-center">Reset</a>
        </div>
    </form>

    <!-- Tabel Sesi -->
    <div class="card-3d rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-red-900/10 text-sm">
                <thead class="bg-zinc-950 text-white text-xs uppercase font-bold">
                    <tr>
                        <th class="px-5 py-3.5 text-left">Klien &amp; Kampus</th>
                        <th class="px-5 py-3.5 text-left">Paket &amp; Kuota</th>
                        <th class="px-5 py-3.5 text-center">Foto Terpilih</th>
                        <th class="px-5 py-3.5 text-center">Status</th>
                        <th class="px-5 py-3.5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-red-900/10 bg-white">
                    @forelse($galleries as $gal)
                        @php $st = $gal->statusPresentation(); @endphp
                        <tr class="hover:bg-red-50/40 transition-colors">
                            <td class="px-5 py-4">
                                <div class="font-bold text-zinc-950">{{ $gal->nama_klien }}</div>
                                <div class="text-xs text-zinc-500">
                                    {{ $gal->kampus ?: '-' }}
                                    @if($gal->tanggal_sesi)
                                        &middot; {{ $gal->tanggal_sesi->format('d M Y') }}
                                    @endif
                                </div>
                                <div class="text-[11px] font-mono text-zinc-400 mt-0.5">/pilih/{{ $gal->token }}</div>
                            </td>
                            <td class="px-5 py-4">
                                <div class="font-semibold text-zinc-900">{{ $gal->package?->nama_paket ?? '-' }}</div>
                                <div class="text-xs text-zinc-600">
                                    Kuota: <strong>{{ $gal->totalKuota() }}</strong> foto
                                    @if($gal->extra_edit > 0)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-red-50 border border-red-200 text-[#8C1D18] text-[10px] font-bold ml-1">
                                            +{{ $gal->extra_edit }} extra ({{ $gal->formattedExtraCost() }})
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-4 text-center whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-zinc-950 text-white">
                                    {{ $gal->selected_photos_count }} / {{ $gal->totalKuota() }}
                                </span>
                                <div class="text-[11px] text-zinc-400 mt-0.5">Total {{ $gal->photos_count }} foto</div>
                            </td>
                            <td class="px-5 py-4 text-center whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold border {{ $st['badge'] }}">
                                    {{ $st['label'] }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-center whitespace-nowrap">
                                <div class="flex flex-wrap items-center justify-center gap-1.5">
                                    <a href="{{ route('admin.galleries.show', $gal) }}"
                                       class="btn-3d-dark px-3 py-1.5 rounded-lg text-xs font-bold">
                                        Kelola
                                    </a>
                                    <a href="{{ route('client.select', $gal->token) }}" target="_blank" rel="noopener"
                                       class="btn-3d-white px-3 py-1.5 rounded-lg text-xs font-bold">
                                        Link Klien
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-zinc-500">
                                Belum ada sesi galeri klien. Klik <strong>Buat Sesi Klien Baru</strong> untuk memulai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($galleries->hasPages())
            <div class="px-5 py-4 border-t border-red-900/10 bg-white">
                {{ $galleries->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
