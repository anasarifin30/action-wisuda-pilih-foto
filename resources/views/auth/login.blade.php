<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin - Action Wisuda</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-action-wisuda-maroon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    @include('partials.brand-styles')
</head>
<body class="min-h-screen bg-brand-hero text-zinc-900 flex items-center justify-center p-4">
    <div class="w-full max-w-md card-3d rounded-3xl p-7 sm:p-9 space-y-6">
        <div class="text-center space-y-3">
            <div class="logo-badge-3d h-20 w-20 mx-auto rounded-2xl p-1.5 flex items-center justify-center overflow-hidden">
                <img src="{{ asset('images/logo-action-wisuda-maroon.png') }}" alt="Action Wisuda" class="h-full w-full object-contain">
            </div>
            <div>
                <h1 class="font-editorial text-2xl font-bold text-zinc-950">Panel Admin &amp; Editor</h1>
                <p class="text-xs text-zinc-600 mt-1">Kelola sesi Google Drive klien dan hasil pemilihan foto edit.</p>
            </div>
        </div>

        @if($errors->any())
            <div class="rounded-2xl bg-red-50 border border-red-200 px-4 py-3 text-xs text-[#661814] font-semibold">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-bold text-zinc-800 mb-1">Email Admin</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       placeholder="admin@actionwisuda.id"
                       class="input-brand w-full rounded-xl border border-zinc-300 bg-white px-4 py-2.5 text-sm outline-none">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-zinc-800 mb-1">Kata Sandi</label>
                <div class="relative">
                    <input id="password" type="password" name="password" required placeholder="••••••••"
                           class="input-brand w-full rounded-xl border border-zinc-300 bg-white pl-4 pr-10 py-2.5 text-sm outline-none">
                    <button type="button" onclick="togglePasswordVisibility('password', this)"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-[#661814] text-sm"
                            aria-label="Tampilkan atau sembunyikan kata sandi">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <label class="inline-flex items-center gap-2 text-xs text-zinc-600 cursor-pointer">
                <input type="checkbox" name="remember" class="rounded border-zinc-300 text-[#8C1D18]">
                <span>Ingat saya</span>
            </label>

            <button type="submit" class="btn-3d-red w-full rounded-xl font-bold py-3 text-sm">
                <i class="fas fa-sign-in-alt mr-1.5"></i> Masuk ke Panel Admin
            </button>
        </form>

        <div class="pt-3 border-t border-red-900/10 text-center">
            <a href="{{ route('home') }}" class="text-xs font-semibold text-zinc-600 hover:text-[#8C1D18]">
                &larr; Kembali ke Halaman Depan
            </a>
        </div>
    </div>

    <script>
        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn?.querySelector('i');
            if (!input) return;
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            if (icon) {
                icon.className = isHidden ? 'fas fa-eye-slash' : 'fas fa-eye';
            }
        }
    </script>
</body>
</html>
