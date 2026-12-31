<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Action Wisuda — Pemilihan Foto Edit Klien</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-action-wisuda-maroon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    @include('partials.brand-styles')
</head>
<body class="min-h-screen bg-brand-canvas text-zinc-900 flex flex-col overflow-x-hidden">
    <header class="bg-white/95 backdrop-blur-md border-b border-red-900/15 sticky top-0 z-30 shadow-sm">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="logo-badge-3d h-11 w-11 rounded-2xl p-1 flex items-center justify-center overflow-hidden">
                    <img src="{{ asset('images/logo-action-wisuda-maroon.png') }}" alt="Logo Action Wisuda" class="h-full w-full object-contain">
                </div>
                <div>
                    <div class="font-editorial text-base font-bold text-zinc-950 leading-tight">Action Wisuda</div>
                    <span class="hidden sm:inline-block text-[10px] font-bold uppercase tracking-widest text-[#8C1D18]">Client Photo Selection</span>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn-3d-red inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold">
                        <i class="fas fa-sliders-h"></i> Panel Admin
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-3d-dark inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-bold">
                        <i class="fas fa-lock"></i> Masuk Admin
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-10 space-y-12">
        <!-- Hero 3D -->
        <section class="bg-brand-hero card-3d-dark rounded-3xl text-white p-8 sm:p-12 relative overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
                <div class="lg:col-span-8 space-y-4">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 text-red-100 border border-white/20 text-xs font-bold uppercase tracking-wider">
                        <i class="fas fa-camera-retro text-red-300"></i> Action Wisuda Yogyakarta
                    </span>
                    <h1 class="font-editorial text-3xl sm:text-5xl font-bold leading-tight">
                        Pilih Foto Terbaikmu untuk Proses Editing.
                    </h1>
                    <p class="text-sm sm:text-base text-red-100/85 leading-relaxed max-w-2xl">
                        Semua file mentahan sesi wisudamu dikirim melalui Google Drive. Gunakan tautan pribadi dari admin Action Wisuda untuk menandai foto pilihan sesuai kuota paketmu, atau tambah extra foto kapan saja.
                    </p>
                    <div class="pt-2 flex flex-wrap gap-2.5 text-xs text-white/95">
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-black/40 border border-white/15">
                            <i class="fab fa-google-drive text-red-300"></i> Terhubung Google Drive
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-black/40 border border-white/15">
                            <i class="fas fa-check-double text-red-300"></i> Kuota Otomatis Sesuai Paket
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-black/40 border border-white/15">
                            <i class="fas fa-layer-group text-red-300"></i> Extra Foto 4 Foto / Rp 20.000
                        </span>
                    </div>
                </div>

                <div class="lg:col-span-4 flex justify-center lg:justify-end">
                    <div class="logo-badge-3d w-32 h-32 sm:w-44 sm:h-44 lg:w-52 lg:h-52 rounded-3xl p-4 flex items-center justify-center">
                        <img src="{{ asset('images/logo-action-wisuda-maroon.png') }}" alt="Action Wisuda" class="w-full h-full object-contain">
                    </div>
                </div>
            </div>
        </section>

        <!-- Daftar Paket Resmi -->
        <section class="space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                <div>
                    <h2 class="font-editorial text-2xl sm:text-3xl font-bold text-zinc-950">Daftar Paket &amp; Kuota Edit Foto</h2>
                    <p class="text-sm text-zinc-600 mt-1">Jumlah foto yang dapat dipilih otomatis mengikuti paket sesi wisuda Anda.</p>
                </div>
                <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-2xl bg-red-50 border border-red-900/15 text-xs font-bold text-[#661814]">
                    <i class="fas fa-plus-circle text-[#8C1D18]"></i>
                    Extra Edit: Kelipatan 4 Foto / Rp 20.000
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach($packages as $pkg)
                    <article class="card-3d card-3d-hover rounded-3xl p-6 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-3">
                                <span class="px-3 py-1 rounded-full bg-gradient-to-r from-[#8C1D18] to-[#661814] text-white text-xs font-extrabold shadow-xs">
                                    {{ $pkg->kuota_edit }} Foto Edit
                                </span>
                                @if($pkg->durasi)
                                    <span class="text-xs font-semibold text-zinc-500">{{ $pkg->durasi }}</span>
                                @endif
                            </div>
                            <h3 class="font-editorial text-xl font-bold text-zinc-950">{{ $pkg->nama_paket }}</h3>
                            <div class="text-2xl font-extrabold text-[#661814] mt-2">{{ $pkg->formattedPrice() }}</div>
                            <p class="text-xs text-zinc-600 mt-3 leading-relaxed">{{ $pkg->deskripsi }}</p>
                        </div>
                        <div class="mt-5 pt-4 border-t border-red-900/10 text-[11px] text-zinc-500 flex items-center justify-between">
                            <span>All File via Google Drive</span>
                            <span class="font-bold text-zinc-900">Unlimited Shot</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <!-- Alur Singkat -->
        <section class="card-3d rounded-3xl p-6 sm:p-8">
            <h2 class="font-editorial text-xl sm:text-2xl font-bold text-zinc-950 mb-5">Alur Pemilihan Foto Klien</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-5 text-sm">
                <div class="space-y-2">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#8C1D18] to-[#661814] text-white font-extrabold flex items-center justify-center text-xs shadow-sm">1</div>
                    <div class="font-bold text-zinc-950">Terima Link Drive &amp; Link Pilih</div>
                    <p class="text-xs text-zinc-600">Maksimal 2x24 jam setelah sesi, admin mengirimkan tautan Drive mentahan dan tautan halaman pemilihan.</p>
                </div>
                <div class="space-y-2">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#8C1D18] to-[#661814] text-white font-extrabold flex items-center justify-center text-xs shadow-sm">2</div>
                    <div class="font-bold text-zinc-950">Tandai Foto &amp; Extra Kuota</div>
                    <p class="text-xs text-zinc-600">Pilih foto sesuai kuota paket (20, 30, atau 40 foto). Bisa tambah extra foto kelipatan 4 foto / Rp 20.000.</p>
                </div>
                <div class="space-y-2">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#8C1D18] to-[#661814] text-white font-extrabold flex items-center justify-center text-xs shadow-sm">3</div>
                    <div class="font-bold text-zinc-950">Kirim Daftar Pilihan</div>
                    <p class="text-xs text-zinc-600">Setelah klik Kirim Pilihan, daftar nama file otomatis diterima tim editor Action Wisuda.</p>
                </div>
                <div class="space-y-2">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#181010] to-[#090707] text-white font-extrabold flex items-center justify-center text-xs shadow-sm">4</div>
                    <div class="font-bold text-zinc-950">Proses Editing</div>
                    <p class="text-xs text-zinc-600">Estimasi 5&ndash;14 hari kerja (skintone, komposisi, remove objek, eksposure). File aktif di Drive selama 14 hari.</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-white/90 border-t border-red-900/15 py-5 text-center text-xs text-zinc-600">
        &copy; {{ date('Y') }} Action Wisuda Yogyakarta &middot; Instagram: <span class="font-bold text-[#661814]">@action.wisuda</span>
    </footer>
</body>
</html>
