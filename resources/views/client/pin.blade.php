<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi PIN - {{ $gallery->nama_klien }} | Action Wisuda</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-action-wisuda-maroon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    @include('partials.brand-styles')
</head>
<body class="min-h-screen bg-brand-hero flex items-center justify-center p-4">
    <div class="w-full max-w-md card-3d rounded-3xl p-7 sm:p-8 space-y-5 text-center">
        <div class="logo-badge-3d h-20 w-20 mx-auto rounded-2xl p-1.5 flex items-center justify-center overflow-hidden">
            <img src="{{ asset('images/logo-action-wisuda-maroon.png') }}" alt="Action Wisuda" class="h-full w-full object-contain">
        </div>
        <div>
            <span class="px-3 py-1 rounded-full bg-red-50 border border-red-200 text-[#661814] text-[11px] font-extrabold uppercase tracking-wider">
                Galeri Privat Klien
            </span>
            <h1 class="font-editorial text-2xl font-bold text-zinc-950 mt-2.5">{{ $gallery->nama_klien }}</h1>
            <p class="text-xs text-zinc-600 mt-1">Masukkan PIN akses yang diberikan oleh admin Action Wisuda untuk membuka galeri foto Anda.</p>
        </div>

        @if($errors->any())
            <div class="rounded-xl bg-red-50 border border-red-200 px-3 py-2 text-xs font-semibold text-[#661814]">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('client.verify-pin', $gallery->token) }}" method="POST" class="space-y-4">
            @csrf
            <div class="relative">
                <input id="pinInput" type="password" name="pin" required autofocus placeholder="Masukkan PIN Akses"
                       class="input-brand w-full text-center tracking-widest font-bold rounded-xl border border-zinc-300 bg-white pl-10 pr-10 py-3 text-base outline-none">
                <button type="button" onclick="togglePinVisibility(this)"
                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-zinc-400 hover:text-[#661814] text-sm"
                        aria-label="Tampilkan atau sembunyikan PIN">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
            <button type="submit" class="btn-3d-red w-full rounded-xl font-bold py-3 text-sm">
                <i class="fas fa-unlock-alt mr-1.5"></i> Buka Galeri Foto
            </button>
        </form>
    </div>

    <script>
        function togglePinVisibility(btn) {
            const input = document.getElementById('pinInput');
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
