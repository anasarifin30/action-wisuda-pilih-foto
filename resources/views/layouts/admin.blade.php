<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel - Action Wisuda')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-action-wisuda-maroon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @include('partials.brand-styles')
    @stack('styles')
</head>
<body class="bg-brand-canvas text-zinc-900 min-h-screen overflow-x-hidden">
    <!-- Backdrop Mobile/Tablet -->
    <div id="sidebarBackdrop" onclick="closeMobileSidebar()"
         class="fixed inset-0 z-40 bg-black/60 backdrop-blur-xs hidden lg:hidden"></div>

    <!-- Fixed Sidebar Terlock di Samping & Bisa Ditutup -->
    <aside id="adminSidebar"
           class="fixed inset-y-0 left-0 z-50 w-64 h-dvh bg-brand-sidebar text-white flex flex-col shadow-2xl border-r border-white/10 transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0">
        <div class="px-4 py-4 border-b border-white/10 flex items-center justify-between gap-2 shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
                <div class="logo-badge-3d h-10 w-10 rounded-2xl p-1 shrink-0 flex items-center justify-center overflow-hidden">
                    <img src="{{ asset('images/logo-action-wisuda-maroon.png') }}" alt="Action Wisuda" class="h-full w-full object-contain">
                </div>
                <div class="min-w-0">
                    <div class="font-editorial text-base font-bold tracking-tight text-white truncate">Action Wisuda</div>
                    <div class="text-[11px] text-red-200/75 truncate">Manajemen Pilih Foto</div>
                </div>
            </a>

            <button id="sidebarCloseBtn" type="button" onclick="toggleSidebar()"
                    class="w-8 h-8 rounded-xl bg-white/10 hover:bg-[#B9241D] border border-white/15 text-white flex items-center justify-center shrink-0 transition-colors"
                    title="Tutup Sidebar" aria-label="Tutup Sidebar">
                <i class="fas fa-times lg:hidden text-xs"></i>
                <i class="fas fa-angles-left hidden lg:inline text-xs"></i>
            </button>
        </div>

        <nav class="p-4 space-y-2 flex-1 overflow-y-auto">
            @php
                $isGalleryList = request()->routeIs('admin.dashboard') || request()->routeIs('admin.galleries.show');
                $isGalleryCreate = request()->routeIs('admin.galleries.create');
                $isPackages = request()->routeIs('admin.packages.*');
            @endphp

            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-bold transition-all {{ $isGalleryList ? 'btn-3d-red' : 'text-zinc-300 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-images w-4 text-center"></i>
                <span>Sesi Galeri Klien</span>
            </a>

            <a href="{{ route('admin.galleries.create') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-bold transition-all {{ $isGalleryCreate ? 'btn-3d-red' : 'text-zinc-300 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-plus-circle w-4 text-center"></i>
                <span>Buat Sesi Baru</span>
            </a>

            <a href="{{ route('admin.packages.index') }}"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-bold transition-all {{ $isPackages ? 'btn-3d-red' : 'text-zinc-300 hover:bg-white/10 hover:text-white' }}">
                <i class="fas fa-box-open w-4 text-center"></i>
                <span>Paket &amp; Kuota Edit</span>
            </a>

            <a href="{{ route('home') }}" target="_blank" rel="noopener"
               class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold text-zinc-300 hover:bg-white/10 hover:text-white transition-all">
                <i class="fas fa-external-link-alt w-4 text-center"></i>
                <span>Halaman Depan</span>
            </a>
        </nav>

        <div class="p-4 border-t border-white/10 flex items-center justify-between gap-2 bg-black/25 shrink-0">
            <div class="min-w-0">
                <div class="text-xs font-bold text-white truncate">{{ Auth::user()->name ?? 'Admin' }}</div>
                <div class="text-[11px] text-red-200/70 truncate">{{ Auth::user()->email ?? '' }}</div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="px-3 py-2 rounded-xl bg-white/10 hover:bg-[#B9241D] border border-white/15 text-zinc-200 hover:text-white text-xs font-bold transition-colors" title="Keluar">
                    <i class="fas fa-sign-out-alt"></i>
                </button>
            </form>
        </div>
    </aside>

    <!-- Area Konten Utama -->
    <div id="adminMainWrapper" class="min-h-screen flex flex-col transition-[padding] duration-300 ease-in-out lg:pl-64 overflow-x-hidden">
        <!-- Sticky Topbar dengan Tombol Buka/Tutup Sidebar -->
        <header class="sticky top-0 z-30 bg-white/95 backdrop-blur-md border-b border-red-900/15 px-4 sm:px-6 h-14 flex items-center justify-between gap-3 shadow-2xs">
            <div class="flex items-center gap-3 min-w-0">
                <button id="sidebarToggleBtn" type="button" onclick="toggleSidebar()"
                        class="btn-3d-white w-9 h-9 rounded-xl flex items-center justify-center shrink-0 text-sm"
                        title="Buka atau Tutup Sidebar" aria-label="Buka atau Tutup Sidebar" aria-expanded="true">
                    <i class="fas fa-bars text-[#661814]"></i>
                </button>

                <div id="topbarBrandBadge" class="flex items-center gap-2 min-w-0 lg:hidden">
                    <div class="logo-badge-3d h-8 w-8 rounded-xl p-1 flex items-center justify-center shrink-0">
                        <img src="{{ asset('images/logo-action-wisuda-maroon.png') }}" alt="Action Wisuda" class="h-full w-full object-contain">
                    </div>
                    <span class="font-editorial text-sm font-bold text-zinc-950 truncate">Action Wisuda</span>
                </div>

                <span class="hidden sm:inline-block text-xs font-semibold text-zinc-500 truncate">
                    @yield('title', 'Admin Panel - Action Wisuda')
                </span>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                @unless(request()->routeIs('admin.galleries.create'))
                    <a href="{{ route('admin.galleries.create') }}"
                       class="hidden sm:inline-flex btn-3d-red items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold">
                        <i class="fas fa-plus"></i> Sesi Baru
                    </a>
                @endunless
                <span class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-red-50 border border-red-900/15 text-xs font-bold text-[#661814]">
                    <i class="fas fa-user-shield text-[#8C1D18]"></i>
                    {{ Auth::user()->name ?? 'Admin' }}
                </span>
            </div>
        </header>

        <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
            @if(session('success'))
                <div class="card-3d mb-5 rounded-2xl border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900 flex items-center gap-2.5">
                    <i class="fas fa-check-circle text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="card-3d mb-5 rounded-2xl border-red-300 bg-red-50 px-4 py-3 text-sm font-medium text-[#661814] flex items-center gap-2.5">
                    <i class="fas fa-exclamation-circle text-[#8C1D18]"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="card-3d mb-5 rounded-2xl border-red-300 bg-red-50 px-4 py-3 text-sm text-[#661814]">
                    <div class="font-bold mb-1 flex items-center gap-2">
                        <i class="fas fa-exclamation-triangle text-[#8C1D18]"></i> Terdapat kesalahan input:
                    </div>
                    <ul class="list-disc pl-5 space-y-0.5 text-xs">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>
        (function () {
            const STORAGE_KEY = 'aw_sidebar_closed';
            const sidebar = document.getElementById('adminSidebar');
            const wrapper = document.getElementById('adminMainWrapper');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggleBtn = document.getElementById('sidebarToggleBtn');
            const topbarBrand = document.getElementById('topbarBrandBadge');

            let mobileOpen = false;

            function isDesktop() {
                return window.innerWidth >= 1024;
            }

            function syncSidebarLayout() {
                if (!sidebar || !wrapper) return;

                if (isDesktop()) {
                    mobileOpen = false;
                    document.body.classList.remove('overflow-hidden');
                    backdrop?.classList.add('hidden');

                    const closed = localStorage.getItem(STORAGE_KEY) === '1';
                    sidebar.classList.remove('-translate-x-full', 'translate-x-0');
                    sidebar.classList.toggle('lg:-translate-x-full', closed);
                    sidebar.classList.toggle('lg:translate-x-0', !closed);

                    wrapper.classList.toggle('lg:pl-0', closed);
                    wrapper.classList.toggle('lg:pl-64', !closed);

                    if (topbarBrand) {
                        topbarBrand.classList.toggle('lg:hidden', !closed);
                        topbarBrand.classList.toggle('lg:flex', closed);
                    }
                    toggleBtn?.setAttribute('aria-expanded', closed ? 'false' : 'true');
                } else {
                    sidebar.classList.remove('lg:-translate-x-full', 'lg:translate-x-0');
                    sidebar.classList.toggle('translate-x-0', mobileOpen);
                    sidebar.classList.toggle('-translate-x-full', !mobileOpen);
                    backdrop?.classList.toggle('hidden', !mobileOpen);
                    document.body.classList.toggle('overflow-hidden', mobileOpen);

                    if (topbarBrand) {
                        topbarBrand.classList.add('lg:hidden');
                        topbarBrand.classList.remove('lg:flex');
                    }
                    toggleBtn?.setAttribute('aria-expanded', mobileOpen ? 'true' : 'false');
                }
            }

            window.toggleSidebar = function () {
                if (isDesktop()) {
                    const nextClosed = localStorage.getItem(STORAGE_KEY) !== '1';
                    localStorage.setItem(STORAGE_KEY, nextClosed ? '1' : '0');
                } else {
                    mobileOpen = !mobileOpen;
                }
                syncSidebarLayout();
            };

            window.closeMobileSidebar = function () {
                if (!isDesktop() && mobileOpen) {
                    mobileOpen = false;
                    syncSidebarLayout();
                }
            };

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !isDesktop() && mobileOpen) {
                    window.closeMobileSidebar();
                }
            });

            window.addEventListener('resize', syncSidebarLayout);
            syncSidebarLayout();
        })();
    </script>

    @stack('scripts')
</body>
</html>
