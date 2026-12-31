<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pilih Foto Edit — {{ $gallery->nama_klien }} | Action Wisuda</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-action-wisuda-maroon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @include('partials.brand-styles')
</head>
<body class="bg-brand-canvas text-zinc-900 min-h-screen flex flex-col overflow-x-hidden">
@php
    $isLocked = $gallery->isLocked();
    $st = $gallery->statusPresentation();
    $pct = $totalKuota > 0 ? min(100, round(($selectedCount / $totalKuota) * 100)) : 0;
@endphp

    <!-- Sticky Header 3D Merah-Hitam-Putih -->
    <header class="bg-white/95 backdrop-blur-md border-b border-red-900/15 sticky top-0 z-30 shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-3 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
                <div class="logo-badge-3d h-12 w-12 rounded-2xl p-1 shrink-0 flex items-center justify-center overflow-hidden">
                    <img src="{{ asset('images/logo-action-wisuda-maroon.png') }}" alt="Action Wisuda" class="h-full w-full object-contain">
                </div>
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="font-editorial text-lg sm:text-xl font-bold text-zinc-950 truncate">{{ $gallery->nama_klien }}</h1>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $st['badge'] }}">{{ $st['label'] }}</span>
                    </div>
                    <p class="text-xs text-zinc-600 truncate">
                        Paket: <strong class="text-[#661814]">{{ $gallery->package?->nama_paket }}</strong>
                        @if($gallery->kampus) &middot; {{ $gallery->kampus }} @endif
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 sm:gap-3">
                <!-- Indikator Kuota 3D -->
                <div class="card-3d-dark text-white px-4 py-2 rounded-2xl flex items-center gap-3">
                    <div>
                        <div class="text-[10px] uppercase tracking-wider text-red-200/80 font-bold">Kuota Foto Edit</div>
                        <div class="text-sm sm:text-base font-extrabold leading-tight">
                            <span id="quotaSelected">{{ $selectedCount }}</span>
                            <span class="text-zinc-400 font-semibold">/ <span id="quotaMax">{{ $totalKuota }}</span></span>
                        </div>
                    </div>
                    <div class="w-20 h-2.5 rounded-full bg-black/60 border border-white/10 overflow-hidden">
                        <div id="quotaProgressBar" class="h-full bg-gradient-to-r from-[#8C1D18] to-[#EF4444] transition-all duration-300" style="width: {{ $pct }}%;"></div>
                    </div>
                </div>

                @if($gallery->drive_folder_url)
                    <a href="{{ $gallery->drive_folder_url }}" target="_blank" rel="noopener"
                       class="btn-3d-white inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl text-xs font-bold">
                        <i class="fab fa-google-drive text-[#8C1D18]"></i>
                        <span class="hidden sm:inline">Buka Drive Mentahan</span>
                    </a>
                @endif

                @unless($isLocked)
                    <button type="button" onclick="bukaModalKirim()"
                            class="btn-3d-red inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-extrabold">
                        <i class="fas fa-paper-plane"></i>
                        <span>Kirim Pilihan</span>
                    </button>
                @endunless
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-6 space-y-5">
        @if(session('success'))
            <div class="card-3d rounded-2xl border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-900 flex items-center gap-2.5">
                <i class="fas fa-check-circle text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="card-3d rounded-2xl border-red-300 bg-red-50 px-4 py-3 text-sm font-semibold text-[#661814] flex items-center gap-2.5">
                <i class="fas fa-exclamation-circle text-[#8C1D18]"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($isLocked)
            <div class="card-3d-maroon rounded-2xl p-4 sm:p-5 text-xs sm:text-sm text-white flex items-start gap-3">
                <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center shrink-0">
                    <i class="fas fa-lock text-white"></i>
                </div>
                <div>
                    <strong class="block text-sm">Daftar pilihan foto sudah terkirim &amp; dikunci.</strong>
                    <span class="text-red-100/90">
                        Tim editor Action Wisuda sedang memproses {{ $selectedCount }} foto pilihan Anda
                        @if($gallery->extra_edit > 0)
                            (termasuk <strong>+{{ $gallery->extra_edit }} extra foto</strong> senilai <strong>{{ $gallery->formattedExtraCost() }}</strong>)
                        @endif
                        dengan estimasi 5&ndash;14 hari kerja. Jika perlu perubahan, silakan hubungi admin Action Wisuda.
                    </span>
                </div>
            </div>
        @endif

        <!-- Panel Extra Foto Edit (Kelipatan 4 Foto / Rp 20.000) -->
        <section class="card-3d rounded-3xl p-4 sm:p-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-red-50 border border-red-900/15 text-[#661814] text-[11px] font-extrabold uppercase tracking-wider">
                        <i class="fas fa-layer-group text-[#8C1D18]"></i>
                        Extra Foto Edit &bull; Kelipatan {{ $extraStep }} Foto / Rp {{ number_format($extraPricePerStep, 0, ',', '.') }}
                    </div>
                    <h2 class="font-editorial text-lg sm:text-xl font-bold text-zinc-950">
                        Butuh Tambahan Kuota Foto Edit?
                    </h2>
                    <p class="text-xs text-zinc-600 leading-relaxed max-w-2xl">
                        Anda dapat langsung menambah atau mengurangi kuota extra foto secara mandiri dengan kelipatan
                        <strong class="text-[#661814]">{{ $extraStep }} foto seharga Rp {{ number_format($extraPricePerStep, 0, ',', '.') }}</strong>
                        (setara Rp 5.000/foto). Biaya tambahan dihitung otomatis sesuai kelipatan yang Anda pilih.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 shrink-0">
                    <!-- Ringkasan Kuota & Biaya Extra -->
                    <div class="card-3d-dark text-white rounded-2xl px-4 py-3 grid grid-cols-3 gap-2 sm:gap-3 text-center w-full sm:w-auto sm:min-w-[270px]">
                        <div>
                            <div class="text-[10px] uppercase tracking-wider text-zinc-400 font-bold">Kuota Paket</div>
                            <div id="baseQuotaVal" class="text-sm sm:text-base font-extrabold text-white mt-0.5">{{ $gallery->kuota_edit }}</div>
                        </div>
                        <div class="border-x border-white/10 px-2">
                            <div class="text-[10px] uppercase tracking-wider text-red-200/80 font-bold">Extra Foto</div>
                            <div id="extraCountVal" class="text-sm sm:text-base font-extrabold text-red-300 mt-0.5">+{{ $gallery->extra_edit }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] uppercase tracking-wider text-zinc-400 font-bold">Biaya Extra</div>
                            <div id="extraCostVal" class="text-sm sm:text-base font-extrabold {{ $extraCost > 0 ? 'text-white' : 'text-zinc-400' }} mt-0.5">
                                {{ $gallery->formattedExtraCost() }}
                            </div>
                        </div>
                    </div>

                    @unless($isLocked)
                        <div class="grid grid-cols-2 sm:flex items-center gap-2">
                            <button type="button" id="btnRemoveExtra" onclick="ubahExtraKuota('remove')"
                                    @disabled($gallery->extra_edit <= 0)
                                    class="btn-3d-white px-3.5 py-3 rounded-xl text-xs font-extrabold inline-flex items-center justify-center gap-1.5"
                                    title="Kurangi {{ $extraStep }} extra foto">
                                <i class="fas fa-minus"></i>
                                <span>{{ $extraStep }} Foto</span>
                            </button>
                            <button type="button" id="btnAddExtra" onclick="ubahExtraKuota('add')"
                                    class="btn-3d-red px-4 py-3 rounded-xl text-xs font-extrabold inline-flex items-center justify-center gap-1.5">
                                <i class="fas fa-plus"></i>
                                <span>{{ $extraStep }} Foto (Rp 20rb)</span>
                            </button>
                        </div>
                    @endunless
                </div>
            </div>
        </section>

        <!-- Toolbar Filter & Pencarian -->
        <div class="card-3d rounded-2xl p-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex flex-wrap gap-2">
                <button type="button" data-filter="all" onclick="setFilter('all')"
                        class="filter-btn btn-3d-dark px-3.5 py-2 rounded-xl text-xs font-bold">
                    Semua (<span id="filterAllCount">{{ $photos->count() }}</span>)
                </button>
                <button type="button" data-filter="selected" onclick="setFilter('selected')"
                        class="filter-btn btn-3d-white px-3.5 py-2 rounded-xl text-xs font-bold">
                    Dipilih (<span id="filterSelectedCount">{{ $selectedCount }}</span>)
                </button>
                <button type="button" data-filter="unselected" onclick="setFilter('unselected')"
                        class="filter-btn btn-3d-white px-3.5 py-2 rounded-xl text-xs font-bold">
                    Belum Dipilih (<span id="filterUnselectedCount">{{ max(0, $photos->count() - $selectedCount) }}</span>)
                </button>
            </div>

            <div class="relative sm:w-72">
                <i class="fas fa-search text-zinc-400 text-xs absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                <input id="photoSearchInput" type="text" placeholder="Cari nama file foto..."
                       class="input-brand w-full pl-9 pr-3.5 py-2 rounded-xl border border-zinc-300 bg-white text-xs outline-none">
            </div>
        </div>

        <!-- Grid Galeri Foto -->
        @if($photos->isNotEmpty())
            <div id="photoGrid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-2.5 sm:gap-4">
                @foreach($photos as $idx => $photo)
                    @php
                        $preview = $photo->previewUrl();
                        $driveView = $photo->driveViewUrl();
                    @endphp
                    <article data-photo-card
                             data-photo-id="{{ $photo->id }}"
                             data-index="{{ $idx }}"
                             data-name="{{ strtolower($photo->nama_file) }}"
                             data-selected="{{ $photo->is_selected ? '1' : '0' }}"
                             data-preview="{{ $preview ?? '' }}"
                             data-drive-url="{{ $driveView ?? '' }}"
                             data-note="{{ $photo->catatan_edit ?? '' }}"
                             class="photo-card card-3d card-3d-hover group relative rounded-2xl border-2 overflow-hidden {{ $photo->is_selected ? 'border-[#8C1D18] ring-2 ring-[#8C1D18]/25' : 'border-zinc-200/90' }}">

                        <!-- Thumbnail / Placeholder -->
                        <div class="aspect-[4/5] bg-zinc-950/5 relative overflow-hidden cursor-pointer" onclick="bukaLightbox({{ $photo->id }})">
                            @if($preview)
                                <img src="{{ $preview }}" alt="{{ $photo->nama_file }}" loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                                     onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');">
                                <div class="hidden w-full h-full flex flex-col items-center justify-center p-3 text-center text-zinc-400 bg-zinc-100">
                                    <i class="fas fa-image text-3xl mb-2"></i>
                                    <span class="text-[11px] font-mono break-all text-zinc-600">{{ $photo->nama_file }}</span>
                                </div>
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center p-3 text-center text-zinc-400">
                                    <i class="fas fa-camera text-3xl mb-2 text-[#661814]/40"></i>
                                    <span class="text-[11px] font-mono break-all text-zinc-600">{{ $photo->nama_file }}</span>
                                </div>
                            @endif

                            <!-- Badge Nomor / Terpilih -->
                            <div class="select-badge absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold shadow-sm {{ $photo->is_selected ? 'bg-gradient-to-r from-[#8C1D18] to-[#661814] text-white' : 'bg-black/75 text-white' }}">
                                {{ $photo->is_selected ? 'TERPILIH' : '#' . ($idx + 1) }}
                            </div>

                            <!-- Tombol Zoom -->
                            <button type="button" onclick="event.stopPropagation(); bukaLightbox({{ $photo->id }})"
                                    class="absolute top-2.5 right-2.5 w-8 h-8 rounded-full bg-black/70 hover:bg-[#8C1D18] text-white text-xs flex items-center justify-center shadow-sm transition-colors"
                                    title="Perbesar &amp; Catatan Edit">
                                <i class="fas fa-expand"></i>
                            </button>
                        </div>

                        <!-- Info & Tombol Pilih -->
                        <div class="p-3 space-y-2 bg-white">
                            <div class="flex items-center justify-between gap-1.5">
                                <span class="text-[11px] font-mono font-bold text-zinc-900 truncate" title="{{ $photo->nama_file }}">{{ $photo->nama_file }}</span>
                                @if($driveView)
                                    <a href="{{ $driveView }}" target="_blank" rel="noopener" class="text-[#8C1D18] hover:text-[#661814] text-xs shrink-0" title="Lihat file asli di Drive">
                                        <i class="fab fa-google-drive"></i>
                                    </a>
                                @endif
                            </div>

                            @if($photo->catatan_edit)
                                <div class="photo-note-preview text-[10px] text-[#661814] bg-red-50 border border-red-200/70 rounded-lg px-2 py-1 truncate">
                                    <i class="fas fa-sticky-note mr-1"></i><span>{{ $photo->catatan_edit }}</span>
                                </div>
                            @else
                                <div class="photo-note-preview hidden text-[10px] text-[#661814] bg-red-50 border border-red-200/70 rounded-lg px-2 py-1 truncate"></div>
                            @endif

                            @unless($isLocked)
                                <button type="button" onclick="toggleFoto({{ $photo->id }})"
                                        class="toggle-btn w-full py-2 rounded-xl text-xs font-extrabold {{ $photo->is_selected ? 'btn-3d-red' : 'btn-3d-dark' }}">
                                    <i class="fas {{ $photo->is_selected ? 'fa-check-circle' : 'fa-plus-circle' }} mr-1"></i>
                                    <span>{{ $photo->is_selected ? 'Dipilih' : 'Pilih Foto' }}</span>
                                </button>
                            @endunless
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="card-3d rounded-3xl p-12 text-center space-y-2">
                <i class="fas fa-images text-4xl text-[#661814]/30"></i>
                <h2 class="font-bold text-zinc-900 text-base">Daftar Foto Belum Tersedia</h2>
                <p class="text-xs text-zinc-500">Admin sedang menyiapkan daftar foto dari Google Drive. Silakan muat ulang beberapa saat lagi.</p>
            </div>
        @endif
    </main>

    <!-- Lightbox Modal Preview & Catatan Edit -->
    <div id="lightboxModal" onclick="if (event.target === this) tutupLightbox()"
         class="hidden fixed inset-0 z-50 bg-black/90 backdrop-blur-xs flex items-center justify-center p-3 sm:p-6">
        <div class="card-3d-dark text-white rounded-3xl max-w-4xl w-full overflow-hidden flex flex-col max-h-[92vh]">
            <div class="px-5 py-3.5 border-b border-white/10 flex items-center justify-between gap-3">
                <div class="min-w-0">
                    <div id="lbTitle" class="font-mono text-sm font-bold truncate">Nama File</div>
                    <div id="lbCounter" class="text-[11px] text-red-200/80">1 / 1</div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <a id="lbDriveLink" href="#" target="_blank" rel="noopener" class="hidden btn-3d-white px-3 py-1.5 rounded-xl text-xs font-bold">
                        <i class="fab fa-google-drive text-[#8C1D18] mr-1"></i> File Asli
                    </a>
                    <button type="button" onclick="tutupLightbox()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-[#8C1D18] text-white flex items-center justify-center transition-colors">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>

            <div class="flex-1 bg-black flex items-center justify-center relative min-h-[260px] overflow-hidden p-3">
                <button type="button" onclick="navLightbox(-1)" class="absolute left-2 sm:left-3 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-black/70 hover:bg-[#8C1D18] border border-white/15 text-white flex items-center justify-center z-10 transition-colors">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <img id="lbImage" src="" alt="" class="max-h-[55vh] max-w-full object-contain rounded-lg"
                     onerror="this.classList.add('hidden'); document.getElementById('lbNoPreview').classList.remove('hidden');">
                <div id="lbNoPreview" class="hidden text-center text-zinc-400 space-y-2 p-6">
                    <i class="fas fa-image text-4xl"></i>
                    <p class="text-xs">Preview gambar tidak tersedia. Buka melalui tombol File Asli Google Drive di atas.</p>
                </div>
                <button type="button" onclick="navLightbox(1)" class="absolute right-2 sm:right-3 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-black/70 hover:bg-[#8C1D18] border border-white/15 text-white flex items-center justify-center z-10 transition-colors">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>

            <div class="p-4 sm:p-5 bg-zinc-950/90 border-t border-white/10 flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
                <input id="lbNoteInput" type="text" maxlength="500" @disabled($isLocked)
                       placeholder="Catatan edit khusus foto ini (misal: hapus orang di belakang / cerahkan)..."
                       class="flex-1 rounded-xl bg-white/10 border border-white/15 px-3.5 py-2.5 text-xs text-white placeholder-zinc-400 outline-none focus:border-[#B9241D]">
                <div class="grid grid-cols-2 sm:flex gap-2 shrink-0">
                    @unless($isLocked)
                        <button type="button" id="lbSaveNoteBtn" onclick="simpanCatatanLightbox()" class="btn-3d-white px-4 py-2 rounded-xl text-xs font-bold">
                            Simpan Catatan
                        </button>
                        <button type="button" id="lbToggleBtn" onclick="toggleDariLightbox()" class="btn-3d-red px-4 py-2 rounded-xl text-xs font-extrabold">
                            Pilih Foto
                        </button>
                    @endunless
                </div>
            </div>
        </div>
    </div>

    <!-- Form Tersembunyi untuk Submit Pilihan Final -->
    <form id="formSubmitPilihan" action="{{ route('client.submit', $gallery->token) }}" method="POST" class="hidden">
        @csrf
        <input type="hidden" name="catatan_klien" id="hiddenCatatanKlien">
    </form>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const token = @json($gallery->token);
        const isLocked = @json($isLocked);
        const extraStep = @json($extraStep);
        const extraPricePerStep = @json($extraPricePerStep);

        let currentFilter = 'all';
        let currentLbPhotoId = null;
        let currentExtraEdit = @json((int) $gallery->extra_edit);
        let currentExtraCost = @json((int) $extraCost);
        let currentBaseKuota = @json((int) $gallery->kuota_edit);
        let currentTotalKuota = @json((int) $totalKuota);
        const inFlightPhotos = new Set();
        let isUpdatingExtra = false;

        function formatRupiah(num) {
            return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
        }

        function getCards() {
            return Array.from(document.querySelectorAll('[data-photo-card]'));
        }

        function getVisibleCards() {
            return getCards().filter((card) => !card.classList.contains('hidden'));
        }

        function updateQuotaUI(selectedCount, totalKuota) {
            currentTotalKuota = Number(totalKuota);
            const totalPhotos = getCards().length;
            document.getElementById('quotaSelected').textContent = selectedCount;
            document.getElementById('quotaMax').textContent = totalKuota;
            document.getElementById('filterSelectedCount').textContent = selectedCount;
            document.getElementById('filterUnselectedCount').textContent = Math.max(0, totalPhotos - Number(selectedCount));
            const pct = totalKuota > 0 ? Math.min(100, Math.round((selectedCount / totalKuota) * 100)) : 0;
            document.getElementById('quotaProgressBar').style.width = pct + '%';
        }

        function updateExtraUI(data) {
            currentBaseKuota = Number(data.kuota_dasar);
            currentExtraEdit = Number(data.extra_edit);
            currentExtraCost = Number(data.extra_cost);

            document.getElementById('baseQuotaVal').textContent = currentBaseKuota;
            document.getElementById('extraCountVal').textContent = '+' + currentExtraEdit;
            const costEl = document.getElementById('extraCostVal');
            costEl.textContent = data.extra_cost_formatted || formatRupiah(currentExtraCost);
            costEl.className = 'text-sm sm:text-base font-extrabold mt-0.5 ' + (currentExtraCost > 0 ? 'text-white' : 'text-zinc-400');

            const removeBtn = document.getElementById('btnRemoveExtra');
            if (removeBtn) {
                removeBtn.disabled = currentExtraEdit <= 0 || isUpdatingExtra;
            }
            updateQuotaUI(data.selected_count, data.total_kuota);
        }

        function applyCardState(card, isSelected) {
            card.setAttribute('data-selected', isSelected ? '1' : '0');
            card.classList.toggle('border-[#8C1D18]', isSelected);
            card.classList.toggle('ring-2', isSelected);
            card.classList.toggle('ring-[#8C1D18]/25', isSelected);
            card.classList.toggle('border-zinc-200/90', !isSelected);

            const badge = card.querySelector('.select-badge');
            if (badge) {
                const idx = Number(card.getAttribute('data-index') || 0) + 1;
                badge.textContent = isSelected ? 'TERPILIH' : '#' + idx;
                badge.className = 'select-badge absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold shadow-sm ' + (isSelected ? 'bg-gradient-to-r from-[#8C1D18] to-[#661814] text-white' : 'bg-black/75 text-white');
            }

            const btn = card.querySelector('.toggle-btn');
            if (btn) {
                btn.className = 'toggle-btn w-full py-2 rounded-xl text-xs font-extrabold ' + (isSelected ? 'btn-3d-red' : 'btn-3d-dark');
                btn.innerHTML = `<i class="fas ${isSelected ? 'fa-check-circle' : 'fa-plus-circle'} mr-1"></i><span>${isSelected ? 'Dipilih' : 'Pilih Foto'}</span>`;
            }
        }

        async function ubahExtraKuota(action) {
            if (isLocked || isUpdatingExtra) return false;
            isUpdatingExtra = true;

            const addBtn = document.getElementById('btnAddExtra');
            const removeBtn = document.getElementById('btnRemoveExtra');
            if (addBtn) addBtn.disabled = true;
            if (removeBtn) removeBtn.disabled = true;

            try {
                const res = await fetch(`/pilih/${token}/extra-quota`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ action })
                });
                const data = await res.json();

                if (!res.ok || !data.ok) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Tidak Dapat Mengubah Extra Foto',
                        text: data.message || 'Gagal memperbarui extra kuota.',
                        confirmButtonColor: '#8C1D18'
                    });
                    return false;
                }

                updateExtraUI(data);
                Swal.fire({
                    icon: 'success',
                    title: 'Extra Kuota Diperbarui',
                    text: data.message,
                    timer: 1600,
                    showConfirmButton: false
                });
                return true;
            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: 'Koneksi Bermasalah',
                    text: 'Gagal memperbarui extra foto. Silakan coba lagi.',
                    confirmButtonColor: '#8C1D18'
                });
                return false;
            } finally {
                isUpdatingExtra = false;
                if (addBtn) addBtn.disabled = false;
                if (removeBtn) removeBtn.disabled = currentExtraEdit <= 0;
            }
        }

        async function toggleFoto(photoId) {
            const key = String(photoId);
            if (isLocked || inFlightPhotos.has(key)) return;

            const card = document.querySelector(`[data-photo-card][data-photo-id="${key}"]`);
            if (!card) return;

            const btn = card.querySelector('.toggle-btn');
            const lbBtn = document.getElementById('lbToggleBtn');
            inFlightPhotos.add(key);
            if (btn) btn.disabled = true;
            if (lbBtn) lbBtn.disabled = true;

            try {
                const res = await fetch(`/pilih/${token}/toggle/${key}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();

                if (!res.ok || !data.ok) {
                    if (data.quota_full) {
                        const result = await Swal.fire({
                            icon: 'warning',
                            title: 'Kuota Paket Sudah Penuh',
                            html: `<p class="text-sm text-zinc-700">${data.message}</p>`,
                            showCancelButton: true,
                            confirmButtonColor: '#8C1D18',
                            cancelButtonColor: '#181010',
                            confirmButtonText: `Tambah +${extraStep} Foto (${formatRupiah(extraPricePerStep)})`,
                            cancelButtonText: 'Tutup'
                        });

                        if (result.isConfirmed) {
                            inFlightPhotos.delete(key);
                            if (btn) btn.disabled = false;
                            if (lbBtn) lbBtn.disabled = false;
                            const added = await ubahExtraKuota('add');
                            if (added) {
                                return toggleFoto(photoId);
                            }
                        }
                        return;
                    }

                    Swal.fire({
                        icon: 'warning',
                        title: 'Batas Kuota Paket',
                        text: data.message || 'Tidak dapat memilih foto.',
                        confirmButtonColor: '#8C1D18'
                    });
                    return;
                }

                applyCardState(card, data.is_selected);
                updateQuotaUI(data.selected_count, data.total_kuota);
                applyFilters();

                if (!document.getElementById('lightboxModal').classList.contains('hidden')) {
                    syncLightboxButtons();
                }
            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: 'Koneksi Bermasalah',
                    text: 'Gagal menyimpan pilihan foto. Silakan coba lagi.',
                    confirmButtonColor: '#8C1D18'
                });
            } finally {
                inFlightPhotos.delete(key);
                if (btn) btn.disabled = false;
                if (lbBtn) lbBtn.disabled = false;
            }
        }

        function setFilter(mode) {
            currentFilter = mode;
            document.querySelectorAll('.filter-btn').forEach((b) => {
                const active = b.getAttribute('data-filter') === mode;
                b.className = 'filter-btn px-3.5 py-2 rounded-xl text-xs font-bold ' + (active ? 'btn-3d-dark' : 'btn-3d-white');
            });
            applyFilters();
        }

        function applyFilters() {
            const q = (document.getElementById('photoSearchInput')?.value || '').trim().toLowerCase();
            getCards().forEach((card) => {
                const isSel = card.getAttribute('data-selected') === '1';
                const name = card.getAttribute('data-name') || '';
                const matchFilter = currentFilter === 'all' || (currentFilter === 'selected' && isSel) || (currentFilter === 'unselected' && !isSel);
                const matchSearch = q === '' || name.includes(q);
                card.classList.toggle('hidden', !(matchFilter && matchSearch));
            });
        }

        document.getElementById('photoSearchInput')?.addEventListener('input', applyFilters);

        function bukaLightbox(photoId) {
            const visible = getVisibleCards();
            const cards = visible.length ? visible : getCards();
            const foundIdx = cards.findIndex((c) => c.getAttribute('data-photo-id') === String(photoId));
            const card = foundIdx >= 0 ? cards[foundIdx] : document.querySelector(`[data-photo-card][data-photo-id="${photoId}"]`);
            if (!card) return;

            currentLbPhotoId = card.getAttribute('data-photo-id');
            const displayIdx = foundIdx >= 0 ? foundIdx : 0;
            const preview = card.getAttribute('data-preview') || '';
            const driveUrl = card.getAttribute('data-drive-url') || '';

            document.getElementById('lbTitle').textContent = card.querySelector('.font-mono')?.textContent || '';
            document.getElementById('lbCounter').textContent = `${displayIdx + 1} / ${cards.length}`;
            document.getElementById('lbNoteInput').value = card.getAttribute('data-note') || '';

            const img = document.getElementById('lbImage');
            const noPrev = document.getElementById('lbNoPreview');
            if (preview) {
                img.src = preview;
                img.classList.remove('hidden');
                noPrev.classList.add('hidden');
            } else {
                img.removeAttribute('src');
                img.classList.add('hidden');
                noPrev.classList.remove('hidden');
            }

            const driveLink = document.getElementById('lbDriveLink');
            if (driveUrl) {
                driveLink.href = driveUrl;
                driveLink.classList.remove('hidden');
            } else {
                driveLink.classList.add('hidden');
            }

            syncLightboxButtons();
            document.getElementById('lightboxModal').classList.remove('hidden');
        }

        function syncLightboxButtons() {
            if (!currentLbPhotoId) return;
            const card = document.querySelector(`[data-photo-card][data-photo-id="${currentLbPhotoId}"]`);
            const btn = document.getElementById('lbToggleBtn');
            if (!card || !btn) return;

            const isSel = card.getAttribute('data-selected') === '1';
            btn.textContent = isSel ? 'Batalkan Pilihan' : 'Pilih Foto';
            btn.className = 'px-4 py-2 rounded-xl text-xs font-extrabold ' + (isSel ? 'btn-3d-dark' : 'btn-3d-red');
        }

        function navLightbox(delta) {
            const visible = getVisibleCards();
            const cards = visible.length ? visible : getCards();
            if (!cards.length) return;
            const currentPos = cards.findIndex((c) => c.getAttribute('data-photo-id') === String(currentLbPhotoId));
            const basePos = currentPos >= 0 ? currentPos : 0;
            const nextPos = (basePos + delta + cards.length) % cards.length;
            bukaLightbox(cards[nextPos].getAttribute('data-photo-id'));
        }

        function tutupLightbox() {
            document.getElementById('lightboxModal').classList.add('hidden');
        }

        function toggleDariLightbox() {
            if (!currentLbPhotoId) return;
            toggleFoto(currentLbPhotoId);
        }

        async function simpanCatatanLightbox() {
            if (!currentLbPhotoId || isLocked) return;
            const card = document.querySelector(`[data-photo-card][data-photo-id="${currentLbPhotoId}"]`);
            if (!card) return;

            const saveBtn = document.getElementById('lbSaveNoteBtn');
            const note = document.getElementById('lbNoteInput').value;
            if (saveBtn) saveBtn.disabled = true;

            try {
                const res = await fetch(`/pilih/${token}/note/${currentLbPhotoId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ catatan_edit: note })
                });
                const data = await res.json();

                if (!res.ok || !data.ok) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Menyimpan Catatan',
                        text: data.message || 'Terjadi kesalahan saat menyimpan catatan.',
                        confirmButtonColor: '#8C1D18'
                    });
                    return;
                }

                card.setAttribute('data-note', data.catatan_edit || '');
                const previewEl = card.querySelector('.photo-note-preview');
                if (previewEl) {
                    if (data.catatan_edit) {
                        previewEl.innerHTML = '<i class="fas fa-sticky-note mr-1"></i><span></span>';
                        previewEl.querySelector('span').textContent = data.catatan_edit;
                        previewEl.classList.remove('hidden');
                    } else {
                        previewEl.classList.add('hidden');
                    }
                }
                Swal.fire({ icon: 'success', title: 'Tersimpan', text: data.message, timer: 1300, showConfirmButton: false });
            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: 'Koneksi Bermasalah',
                    text: 'Gagal menyimpan catatan edit. Silakan coba lagi.',
                    confirmButtonColor: '#8C1D18'
                });
            } finally {
                if (saveBtn) saveBtn.disabled = false;
            }
        }

        function bukaModalKirim() {
            const count = Number(document.getElementById('quotaSelected').textContent || 0);
            const max = Number(document.getElementById('quotaMax').textContent || 0);
            if (count < 1) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Belum Ada Foto Dipilih',
                    text: 'Silakan pilih minimal 1 foto sebelum mengirim daftar pilihan.',
                    confirmButtonColor: '#8C1D18'
                });
                return;
            }

            const extraLine = currentExtraEdit > 0
                ? `<div class="mt-2 rounded-xl bg-red-50 border border-red-200 px-3 py-2 text-xs text-[#661814] font-semibold">
                       Extra Foto: +${currentExtraEdit} foto (${formatRupiah(currentExtraCost)})
                   </div>`
                : '';

            Swal.fire({
                title: `Kirim ${count} Foto Pilihan?`,
                html: `<div class="text-sm text-zinc-700 text-left space-y-1">
                           <p>Anda memilih <strong>${count}</strong> dari total kuota <strong>${max} foto</strong> (paket awal ${currentBaseKuota} foto).</p>
                           ${extraLine}
                           <p class="text-xs text-zinc-500 pt-1">Setelah dikirim, daftar pilihan akan dikunci dan langsung diproses oleh editor Action Wisuda.</p>
                       </div>`,
                input: 'textarea',
                inputLabel: 'Catatan Tambahan untuk Editor (Opsional)',
                inputPlaceholder: 'Contoh: Tone warna hangat, mohon rapikan rambut di foto grup...',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#8C1D18',
                cancelButtonColor: '#181010',
                confirmButtonText: 'Ya, Kirim Sekarang',
                cancelButtonText: 'Periksa Lagi'
            }).then((res) => {
                if (res.isConfirmed) {
                    document.getElementById('hiddenCatatanKlien').value = res.value || '';
                    document.getElementById('formSubmitPilihan').submit();
                }
            });
        }

        document.addEventListener('keydown', (e) => {
            const modal = document.getElementById('lightboxModal');
            if (!modal || modal.classList.contains('hidden')) return;
            const activeTag = document.activeElement?.tagName;
            if (e.key === 'Escape') {
                tutupLightbox();
            } else if (activeTag !== 'INPUT' && activeTag !== 'TEXTAREA') {
                if (e.key === 'ArrowLeft') navLightbox(-1);
                if (e.key === 'ArrowRight') navLightbox(1);
            }
        });
    </script>
</body>
</html>
