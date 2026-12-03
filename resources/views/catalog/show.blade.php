@extends('layouts.app')
@section('title', $item->name)

@section('content')
<style>
    .btn-back { width: 44px; height: 44px; border-radius: 50%; border: 2px solid var(--navy);
                background: var(--white); color: var(--navy); display: inline-flex;
                align-items: center; justify-content: center; text-decoration: none;
                transition: background .15s, color .15s, transform .15s; box-shadow: var(--shadow); }
    .btn-back:hover { background: var(--navy); color: #fff; transform: translateX(-2px); }
    .btn-back svg { width: 20px; height: 20px; }
</style>

<a href="{{ route('home') }}#katalog" class="btn-back" id="btn-back"
   title="Kembali" aria-label="Kembali ke katalog">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <line x1="19" y1="12" x2="5" y2="12"></line>
        <polyline points="12 19 5 12 12 5"></polyline>
    </svg>
</a>

<div class="box" style="max-width:680px; margin-top:16px">
    <div style="display:flex; gap:16px; align-items:center; margin-bottom:18px">
        <div class="item-icon" style="margin-bottom:0">{{ $item->category->icon }}</div>
        <div>
            <h1 style="font-size:26px; margin-bottom:6px">{{ $item->name }}</h1>
            <span class="badge {{ $item->status_class }}">{{ $item->status_label }}</span>
        </div>
    </div>

    <table style="box-shadow:none; margin-bottom:20px">
        <tr><td style="width:40%; font-weight:700">Kategori</td><td>{{ $item->category->name }}</td></tr>
        <tr><td style="font-weight:700">Warna</td><td>{{ $item->color }}</td></tr>
        <tr><td style="font-weight:700">Lokasi ditemukan</td><td>{{ $item->found_location }}</td></tr>
        <tr><td style="font-weight:700">Waktu ditemukan</td><td>{{ $item->found_at->format('d M Y, H:i') }} WIB</td></tr>
        <tr><td style="font-weight:700">Lokasi penyimpanan</td><td>{{ $item->storageLocation->name }}</td></tr>
    </table>

    @if($item->status === 'sudah_diambil')
        <div class="alert alert-success">Barang ini sudah diambil oleh pemiliknya.</div>
    @else
        <div class="alert" style="background:#e0e7ff; color:#1e3a8a">
            <b>Cara mengambil barang:</b>
            <ol style="margin:8px 0 0 20px">
                <li>Datang ke <b>{{ $item->storageLocation->name }}</b>.</li>
                <li>Periksa barangnya langsung dan jelaskan cirinya.</li>
                <li>Jika benar milikmu, petugas akan mencatat datamu dan memotret serah terima.</li>
            </ol>
        </div>
    @endif

    <p class="item-meta">Foto dan ciri-ciri khusus barang tidak ditampilkan untuk menjaga keamanan.</p>
</div>

<script>
    // Jika datang dari halaman web ini, kembali ke halaman sebelumnya
    // (posisi scroll dan filter katalog tetap terjaga). Jika tidak, ke katalog di beranda.
    document.getElementById('btn-back').addEventListener('click', function (e) {
        try {
            if (document.referrer && new URL(document.referrer).origin === location.origin && history.length > 1) {
                e.preventDefault();
                history.back();
            }
        } catch (err) {}
    });
</script>
@endsection