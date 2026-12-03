@extends('layouts.app')
@section('title', $item->name)

@section('content')
<a href="{{ route('home') }}#katalog">← Kembali ke katalog</a>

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
@endsection