@php
    $isSecurity = auth()->user()->role === 'security';
    $unreadReports = $isSecurity ? \App\Models\ObReport::where('is_read', false)->count() : 0;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel') - FILKOM TemuIn</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Nunito+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <style>
        /* ===== Kerangka panel ===== */
        .panel { display: flex; min-height: 100vh; }
        .sidebar { width: 260px; flex-shrink: 0; background: var(--navy); color: #c9d3ee; padding: 22px 16px;
                   display: flex; flex-direction: column; gap: 22px; position: sticky; top: 0;
                   height: 100vh; overflow-y: auto; }
        .side-brand { display: flex; align-items: center; gap: 12px; text-decoration: none; color: #fff; padding: 0 6px; }
        .side-brand img { height: 46px; width: auto; }
        .side-brand strong { display: block; font-family: var(--font-heading); font-size: 17px; line-height: 1.1; }
        .side-brand strong b { color: var(--orange); }
        .side-brand small { display: block; margin-top: 4px; font-size: 10.5px; color: #9fb0d8;
                            letter-spacing: .08em; text-transform: uppercase; font-weight: 700; }

        .side-nav { display: flex; flex-direction: column; gap: 4px; }
        .side-nav a, .side-nav .soon { display: flex; align-items: center; gap: 12px; padding: 11px 14px;
                                       border-radius: 10px; color: #c9d3ee; text-decoration: none;
                                       font-weight: 700; font-size: 14.5px; }
        .side-nav a:hover { background: rgba(255,255,255,.08); color: #fff; }
        .side-nav a.active { background: var(--orange); color: #fff; }
        .side-nav svg { width: 19px; height: 19px; flex-shrink: 0; }
        .side-nav .soon { opacity: .45; cursor: default; }
        .side-nav .soon em { margin-left: auto; font-style: normal; font-size: 10px; font-weight: 800;
                             letter-spacing: .06em; background: rgba(255,255,255,.14);
                             padding: 2px 8px; border-radius: 999px; }
        .nav-badge { margin-left: auto; background: var(--orange); color: #fff; font-size: 11px; font-weight: 800;
                     min-width: 22px; text-align: center; padding: 2px 8px; border-radius: 999px; }
        .side-nav a.active .nav-badge { background: #fff; color: var(--orange); }

        .side-foot { margin-top: auto; display: flex; flex-direction: column; gap: 12px;
                     padding-top: 16px; border-top: 1px solid rgba(255,255,255,.12); }
        .side-foot a.link { color: #c9d3ee; font-size: 13.5px; text-decoration: none; font-weight: 700; }
        .side-foot a.link:hover { color: #fff; }
        .who { font-size: 13px; line-height: 1.35; }
        .who b { display: block; color: #fff; font-size: 14px; }
        .side-foot .btn-outline { color: #fff !important; border-color: rgba(255,255,255,.5); width: 100%; }
        .side-foot .btn-outline:hover { background: #fff; color: var(--navy) !important; }

        .panel-main { flex: 1; min-width: 0; padding: 28px 32px 40px; }
        .panel-top { display: flex; justify-content: space-between; align-items: center; gap: 16px;
                     flex-wrap: wrap; margin-bottom: 22px; }
        .panel-top h1 { font-size: 26px; }
        .panel-top p { color: var(--gray-500); font-size: 14px; margin-top: 2px; }
        .top-actions { display: flex; gap: 10px; flex-wrap: wrap; }

        /* ===== Komponen panel ===== */
        .stat-cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-bottom: 20px; }
        .stat-card { background: var(--white); border-radius: var(--radius); box-shadow: var(--shadow);
                     padding: 14px 20px; border-left: 5px solid var(--blue); }
        .stat-card:nth-child(2) { border-left-color: var(--orange); }
        .stat-card:nth-child(3) { border-left-color: #16a34a; }
        .stat-card b { display: block; font-family: var(--font-heading); font-size: 28px; color: var(--navy); line-height: 1.2; }
        .stat-card span { color: var(--gray-500); font-size: 13.5px; font-weight: 700; }

        .toolbar { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; margin-bottom: 18px; }
        .toolbar input, .toolbar select { padding: 11px 14px; border: 1px solid var(--navy); border-radius: 10px;
                                          background: var(--white); font-family: inherit; font-size: 14.5px; color: var(--text); }
        .toolbar input[type="text"] { flex: 1; min-width: 220px; }
        .date-field { display: flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; color: var(--navy); }

        .table-wrap { overflow-x: auto; border-radius: var(--radius); box-shadow: var(--shadow); background: var(--white); }
        .table-wrap table { box-shadow: none; border-radius: 0; min-width: 1080px; font-size: 14px; }
        .table-wrap td { vertical-align: middle; }
        .actions { display: flex; gap: 6px; flex-wrap: nowrap; align-items: center; }
        .actions form { margin: 0; }
        .actions .btn { padding: 6px 12px; font-size: 12.5px; white-space: nowrap; }
        .btn-danger { background: #dc2626; }
        .btn-danger:hover { background: #b91c1c; }
        .link-photo { font-weight: 700; color: var(--blue); text-decoration: none; }
        .link-photo:hover { text-decoration: underline; }

        /* Lencana laporan dan penanda notifikasi */
        .badge-report-baru { background: #fef3c7; color: #92400e; }
        .badge-report-dicatat { background: #dcfce7; color: #166534; }
        .tag-new { display: inline-block; background: var(--orange); color: #fff; font-size: 10.5px; font-weight: 800;
                   letter-spacing: .05em; padding: 3px 10px; border-radius: 999px; }
        .tag-read { display: inline-block; background: var(--gray-100); color: var(--gray-500); font-size: 10.5px;
                    font-weight: 800; letter-spacing: .05em; padding: 3px 10px; border-radius: 999px; }
        .unread-row td { background: #fff8f1; }
        .unread-row td:first-child { box-shadow: inset 4px 0 0 var(--orange); }

        .panel-card { background: var(--white); border-radius: var(--radius); box-shadow: var(--shadow); padding: 24px; }
        .panel-card h2 { font-size: 18px; margin-bottom: 16px; }
        .form-grid { display: grid; grid-template-columns: 1.2fr 1fr; gap: 18px; align-items: start; }
        .form-actions { display: flex; gap: 10px; margin-top: 20px; }
        .hint { display: block; color: var(--gray-500); font-size: 12.5px; margin-top: 4px; }
        .field-error { display: block; color: #b91c1c; font-size: 13px; margin-top: 4px; font-weight: 600; }
        .is-invalid { border-color: #dc2626 !important; }
        .form-group textarea { min-height: 84px; resize: vertical; }
        .photo-preview { margin-top: 10px; }
        .photo-preview img { max-width: 100%; max-height: 220px; border-radius: 10px; border: 1px solid var(--gray-300); display: block; }
        .photo-preview span { display: block; font-size: 12.5px; color: var(--gray-500); margin-top: 4px; }
        .subhead { margin: 22px 0 12px; padding-top: 18px; border-top: 1px solid var(--gray-100); }

        .detail-grid { display: grid; grid-template-columns: 340px 1fr; gap: 20px; align-items: start; }
        .detail-photo { width: 100%; max-height: 380px; object-fit: cover; border-radius: 12px; display: block; }
        .no-photo { background: var(--gray-100); color: var(--gray-500); border-radius: 12px; padding: 60px 20px;
                    text-align: center; font-weight: 700; font-size: 14px; }
        .detail-table { box-shadow: none; }
        .detail-table td:first-child { width: 38%; font-weight: 700; color: var(--navy); }
        .internal-note { background: #fff7ed; color: #9a3412; border-radius: 10px; padding: 12px 16px;
                         font-size: 14px; margin-bottom: 18px; }
        .info-note { background: #e0e7ff; color: #1e3a8a; border-radius: 10px; padding: 12px 16px;
                     font-size: 14px; margin-bottom: 18px; }

        @media (max-width: 900px) {
            .panel { flex-direction: column; }
            .sidebar { width: 100%; height: auto; position: static; padding: 14px; gap: 14px; }
            .side-nav { flex-direction: row; flex-wrap: wrap; }
            .side-foot { margin-top: 0; }
            .panel-main { padding: 20px 16px 32px; }
            .stat-cards { grid-template-columns: 1fr; }
            .form-grid, .detail-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="panel">
    <aside class="sidebar">
        <a href="{{ $isSecurity ? route('security.items.index') : route('ob.reports.create') }}" class="side-brand">
            <img src="{{ asset('images/logo FILKOM TemuIn.PNG') }}" alt="Maskot FILKOM TemuIn">
            <span>
                <strong>FILKOM <b>TemuIn</b></strong>
                <small>{{ $isSecurity ? 'Panel Security' : 'Panel Pelapor OB' }}</small>
            </span>
        </a>

        <nav class="side-nav">
            @if($isSecurity)
                <a href="{{ route('security.items.index') }}" class="{{ request()->routeIs('security.items.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                    Data Barang Temuan
                </a>
                <a href="{{ route('security.pickups.index') }}" class="{{ request()->routeIs('security.pickups.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/><polyline points="12 7 12 12 15 14"/></svg>
                    Pengambilan & Riwayat
                </a>
                <a href="{{ route('security.reports.index') }}" class="{{ request()->routeIs('security.reports.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    Laporan OB
                    @if($unreadReports > 0)
                        <span class="nav-badge">{{ $unreadReports }}</span>
                    @endif
                </a>
                <a href="{{ route('security.monthly.index') }}" class="{{ request()->routeIs('security.monthly.*') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                    Laporan Bulanan
                </a>
            @else
                <a href="{{ route('ob.reports.create') }}" class="{{ request()->routeIs('ob.reports.create') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                    Buat Laporan
                </a>
                <a href="{{ route('ob.reports.index') }}" class="{{ request()->routeIs('ob.reports.index') ? 'active' : '' }}">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    Laporan Saya
                </a>
            @endif
        </nav>

        <div class="side-foot">
            <a href="{{ route('home') }}" class="link">← Lihat katalog publik</a>
            <div class="who">
                <b>{{ auth()->user()->name }}</b>
                {{ $isSecurity ? 'Security' : 'Pelapor OB' }}
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline btn-small">Keluar</button>
            </form>
        </div>
    </aside>

    <div class="panel-main">
        <header class="panel-top">
            <div>
                <h1>@yield('heading')</h1>
                @hasSection('subheading')
                    <p>@yield('subheading')</p>
                @endif
            </div>
            <div class="top-actions">@yield('actions')</div>
        </header>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</div>
</body>
</html>