<style>
    :root {
        --aw-maroon-deep: #3A0A08;
        --aw-maroon: #661814;
        --aw-crimson: #8C1D18;
        --aw-crimson-bright: #B9241D;
        --aw-obsidian: #0B0808;
        --aw-charcoal: #1A1212;
        --aw-porcelain: #FAF6F5;
    }

    body {
        font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
    }

    .font-editorial {
        font-family: 'Playfair Display', Georgia, serif;
    }

    .bg-brand-canvas {
        background:
            radial-gradient(900px 500px at 8% -10%, rgba(185, 36, 29, 0.08), transparent 60%),
            radial-gradient(700px 420px at 95% 0%, rgba(102, 24, 20, 0.07), transparent 55%),
            linear-gradient(180deg, #FDFBFA 0%, #F6EFEF 100%);
    }

    .bg-brand-hero {
        background:
            radial-gradient(620px 320px at 88% 18%, rgba(185, 36, 29, 0.42), transparent 65%),
            radial-gradient(480px 320px at 10% 90%, rgba(102, 24, 20, 0.55), transparent 70%),
            linear-gradient(135deg, #090707 0%, #240908 46%, #661814 100%);
    }

    .bg-brand-sidebar {
        background:
            radial-gradient(280px 220px at 20% 0%, rgba(185, 36, 29, 0.28), transparent 70%),
            linear-gradient(180deg, #090707 0%, #1C0808 58%, #3B0C0A 100%);
    }

    .logo-badge-3d {
        background: linear-gradient(145deg, #7A1E19 0%, #661814 55%, #420D0B 100%);
        border: 1px solid rgba(255, 255, 255, 0.22);
        box-shadow:
            0 10px 20px -6px rgba(102, 24, 20, 0.55),
            0 3px 0 0 #2B0706,
            inset 0 1px 1px rgba(255, 255, 255, 0.35);
    }

    .card-3d {
        background: linear-gradient(180deg, #FFFFFF 0%, #FBF8F8 100%);
        border: 1px solid rgba(102, 24, 20, 0.12);
        box-shadow:
            0 16px 32px -14px rgba(26, 12, 12, 0.16),
            0 4px 0 0 rgba(102, 24, 20, 0.08),
            inset 0 1px 0 rgba(255, 255, 255, 0.95);
        transition: transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .card-3d-hover:hover {
        transform: translateY(-3px);
        border-color: rgba(140, 29, 24, 0.28);
        box-shadow:
            0 22px 38px -14px rgba(102, 24, 20, 0.24),
            0 6px 0 0 rgba(102, 24, 20, 0.13),
            inset 0 1px 0 rgba(255, 255, 255, 1);
    }

    .card-3d-dark {
        background: linear-gradient(145deg, #1E1111 0%, #100909 55%, #2D0B09 100%);
        border: 1px solid rgba(255, 255, 255, 0.12);
        box-shadow:
            0 18px 34px -12px rgba(9, 7, 7, 0.65),
            0 4px 0 0 #050303,
            inset 0 1px 0 rgba(255, 255, 255, 0.14);
    }

    .card-3d-maroon {
        background: linear-gradient(135deg, #7D1C17 0%, #661814 50%, #3E0B09 100%);
        border: 1px solid rgba(255, 255, 255, 0.18);
        box-shadow:
            0 18px 34px -12px rgba(102, 24, 20, 0.55),
            0 4px 0 0 #2A0706,
            inset 0 1px 0 rgba(255, 255, 255, 0.25);
    }

    .btn-3d-red {
        background: linear-gradient(180deg, #B9241D 0%, #8C1D18 55%, #661814 100%);
        color: #FFFFFF;
        border: 1px solid rgba(255, 255, 255, 0.18);
        box-shadow:
            0 4px 0 0 #3A0A08,
            0 10px 20px -6px rgba(140, 29, 24, 0.52),
            inset 0 1px 0 rgba(255, 255, 255, 0.34);
        transition: transform 0.14s ease, box-shadow 0.14s ease, filter 0.14s ease;
    }

    .btn-3d-red:hover:not(:disabled) {
        transform: translateY(-1px);
        filter: brightness(1.06);
        box-shadow:
            0 5px 0 0 #3A0A08,
            0 14px 24px -6px rgba(140, 29, 24, 0.62),
            inset 0 1px 0 rgba(255, 255, 255, 0.42);
    }

    .btn-3d-red:active:not(:disabled) {
        transform: translateY(2px);
        box-shadow:
            0 2px 0 0 #3A0A08,
            0 5px 10px -4px rgba(140, 29, 24, 0.45),
            inset 0 1px 0 rgba(255, 255, 255, 0.25);
    }

    .btn-3d-red:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        box-shadow: none;
    }

    .btn-3d-dark {
        background: linear-gradient(180deg, #272020 0%, #141010 60%, #090707 100%);
        color: #FFFFFF;
        border: 1px solid rgba(255, 255, 255, 0.14);
        box-shadow:
            0 4px 0 0 #000000,
            0 10px 18px -6px rgba(9, 7, 7, 0.45),
            inset 0 1px 0 rgba(255, 255, 255, 0.2);
        transition: transform 0.14s ease, box-shadow 0.14s ease, filter 0.14s ease;
    }

    .btn-3d-dark:hover:not(:disabled) {
        transform: translateY(-1px);
        filter: brightness(1.08);
        box-shadow:
            0 5px 0 0 #000000,
            0 14px 22px -6px rgba(9, 7, 7, 0.55),
            inset 0 1px 0 rgba(255, 255, 255, 0.28);
    }

    .btn-3d-dark:active:not(:disabled) {
        transform: translateY(2px);
        box-shadow:
            0 2px 0 0 #000000,
            0 4px 10px -4px rgba(9, 7, 7, 0.4);
    }

    .btn-3d-dark:disabled {
        opacity: 0.5;
        cursor: not-allowed;
        box-shadow: none;
    }

    .btn-3d-white {
        background: linear-gradient(180deg, #FFFFFF 0%, #F5ECEB 100%);
        color: #181010;
        border: 1px solid rgba(102, 24, 20, 0.22);
        box-shadow:
            0 3px 0 0 rgba(102, 24, 20, 0.18),
            0 8px 16px -6px rgba(26, 12, 12, 0.12),
            inset 0 1px 0 #FFFFFF;
        transition: transform 0.14s ease, box-shadow 0.14s ease, background 0.14s ease;
    }

    .btn-3d-white:hover:not(:disabled) {
        transform: translateY(-1px);
        background: linear-gradient(180deg, #FFFFFF 0%, #EFE2E1 100%);
        box-shadow:
            0 4px 0 0 rgba(102, 24, 20, 0.24),
            0 10px 20px -6px rgba(102, 24, 20, 0.18),
            inset 0 1px 0 #FFFFFF;
    }

    .btn-3d-white:active:not(:disabled) {
        transform: translateY(2px);
        box-shadow: 0 1px 0 0 rgba(102, 24, 20, 0.2);
    }

    .btn-3d-white:disabled {
        opacity: 0.45;
        cursor: not-allowed;
        box-shadow: none;
    }

    .input-brand:focus {
        border-color: #8C1D18;
        box-shadow: 0 0 0 3px rgba(140, 29, 24, 0.16);
    }
</style>
