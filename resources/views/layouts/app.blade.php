<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'FILKOM TemuIn')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Nunito+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        html { scroll-behavior: smooth; scroll-padding-top: 110px; }

        /* Navbar menempel di atas */
        .navbar { position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 8px rgba(15, 31, 75, .08);
                  gap: 16px; flex-wrap: wrap; padding: 10px 28px; }

        /* Identitas: logo FILKOM | maskot + nama + official + Universitas Brawijaya */
        .brand { display: flex; align-items: center; gap: 16px; }
        .brand .logo-filkom { height: 44px; width: auto; display: block; }
        .brand .logo-maskot { height: 50px; width: auto; display: block; }
        .brand-divider { width: 1px; height: 34px; background: var(--gray-300); flex-shrink: 0; }

        .brand-text { display: flex; flex-direction: column; gap: 4px; }
        .brand-title { display: flex; align-items: center; gap: 8px; line-height: 1;
                       font-family: var(--font-heading); font-size: 19px; font-weight: 800; color: var(--navy); }
        .brand-title b { color: var(--orange); font-weight: 800; }

        /* Lencana OFFICIAL (kecil) */
        .official { display: inline-flex; align-items: center; gap: 3px; line-height: 1;
                    font-family: var(--font-body);
                    background: #dbeafe; color: #1e40af; font-size: 8px; font-weight: 800;
                    letter-spacing: .08em; padding: 3px 7px 3px 5px; border-radius: 999px; }
        .official svg { width: 9px; height: 9px; }

        /* Universitas Brawijaya: huruf diratakan agar selebar baris judul */
        .brand-sub { display: flex; justify-content: space-between; width: 100%;
                     font-size: 10.5px; font-weight: 800; line-height: 1;
                     text-transform: uppercase; color: var(--gray-500); }
        .brand-sub .sp { width: .8em; }

        @media (max-width: 1000px) {
            .brand-sub { display: none; }
        }
        @media (max-width: 800px) {
            .brand-divider { display: none; }
        }
        @media (max-width: 600px) {
            html { scroll-padding-top: 140px; }
            .navbar { padding: 8px 16px; }
            .official { display: none; }
            .brand { gap: 10px; }
            .brand .logo-filkom { height: 32px; }
            .brand .logo-maskot { height: 40px; }
            .brand-title { font-size: 16px; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('home') }}" class="brand">
            <img src="{{ asset('images/logo-filkom.png') }}" alt="Logo FILKOM UB" class="logo-filkom"
                 onerror="this.style.display='none'; this.nextElementSibling.style.display='none';">
            <span class="brand-divider"></span>
            <img src="{{ asset('images/logo FILKOM TemuIn.PNG') }}" alt="Maskot FILKOM TemuIn" class="logo-maskot">
            <span class="brand-text">
                <span class="brand-title">
                    <span>FILKOM <b>TemuIn</b></span>
                    <span class="official">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="5 12.5 10 17.5 19 7.5"></polyline></svg>
                        OFFICIAL
                    </span>
                </span>
                <span class="brand-sub" aria-label="Universitas Brawijaya">
                    @foreach(mb_str_split('UNIVERSITAS BRAWIJAYA') as $huruf)
                        @if($huruf === ' ')
                            <span class="sp" aria-hidden="true"></span>
                        @else
                            <span aria-hidden="true">{{ $huruf }}</span>
                        @endif
                    @endforeach
                </span>
            </span>
        </a>
        <div class="nav-links">
            <a href="{{ route('home') }}">Beranda</a>
            <a href="{{ route('home') }}#katalog">Katalog Barang</a>
            @auth
                @if(auth()->user()->role === 'security')
                    <a href="{{ url('/security/items') }}">Dashboard</a>
                @else
                    <a href="{{ url('/ob/laporan/buat') }}">Dashboard</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline btn-small">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-small">Login Petugas</a>
            @endauth
        </div>
    </nav>

    <main class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>

    <footer class="footer">
        <b>FILKOM TemuIn</b> · Temukan barangmu kembali.<br>
        Fakultas Ilmu Komputer, Universitas Brawijaya © 2026
    </footer>
</body>
</html>