@extends('layouts.panel')
@section('title', $item->name)
@section('heading', $item->name)
@section('subheading', $item->code)

@section('actions')
    <a href="{{ route('security.items.index') }}" class="btn btn-outline">← Kembali</a>
    @if($item->status !== 'sudah_diambil')
        <a href="{{ route('security.pickups.create', $item) }}" class="btn btn-orange">Catat Pengambilan</a>
    @endif
    <a href="{{ route('security.items.edit', $item) }}" class="btn">Ubah Data</a>
@endsection

@section('content')
<div class="internal-note">
    Halaman ini hanya untuk petugas. Foto, ciri-ciri khusus, deskripsi, dan data pelapor tidak ditampilkan di katalog publik.
</div>

<div class="detail-grid">
    <div class="panel-card">
        @if($item->photo)
            <img src="{{ asset('storage/' . $item->photo) }}" alt="Foto {{ $item->name }}" class="detail-photo">
        @else
            <div class="no-photo">Belum ada foto</div>
        @endif
    </div>

    <div class="panel-card">
        <span class="badge {{ $item->status_class }}" style="margin-bottom:14px">{{ $item->status_label }}</span>

        <h2 style="font-size:16px; margin-bottom:8px">Data Barang</h2>
        <table class="detail-table" style="margin-bottom:20px">
            <tr><td>Kategori</td><td>{{ $item->category->name }}</td></tr>
            <tr><td>Warna</td><td>{{ $item->color }}</td></tr>
            <tr><td>Lokasi ditemukan</td><td>{{ $item->found_location }}</td></tr>
            <tr><td>Waktu ditemukan</td><td>{{ $item->found_at->format('d M Y, H:i') }} WIB</td></tr>
            <tr><td>Lokasi penyimpanan</td><td>{{ $item->storageLocation->name }}</td></tr>
            <tr><td>Deskripsi</td><td>{{ $item->description ?: '-' }}</td></tr>
            <tr><td>Ciri-ciri khusus</td><td>{{ $item->special_features ?: '-' }}</td></tr>
        </table>

        <h2 style="font-size:16px; margin-bottom:8px">Data Pelapor</h2>
        <table class="detail-table" style="margin-bottom:20px">
            @if($item->reporter)
                <tr><td>Nama</td><td>{{ $item->reporter->name }}</td></tr>
                <tr><td>Nomor HP</td><td>{{ $item->reporter->phone }}</td></tr>
                <tr><td>Kategori pelapor</td><td>{{ $item->reporter->type === 'ob' ? 'OB' : ucfirst($item->reporter->type) }}</td></tr>
            @else
                <tr><td colspan="2">Belum ada data pelapor.</td></tr>
            @endif
            @if($item->obReport)
                <tr>
                    <td>Laporan asal</td>
                    <td>
                        <a href="{{ route('security.reports.show', $item->obReport) }}" class="link-photo">{{ $item->obReport->code }}</a>
                        (dikirim {{ $item->obReport->created_at->format('d/m/Y, H:i') }})
                    </td>
                </tr>
            @endif
        </table>

        @if($item->pickup)
            <h2 style="font-size:16px; margin-bottom:8px">Data Pengambilan</h2>
            <table class="detail-table">
                <tr><td>Nama pengambil</td><td>{{ $item->pickup->taker_name }}</td></tr>
                <tr><td>NIM / nomor HP</td><td>{{ $item->pickup->taker_identity }}</td></tr>
                <tr><td>Waktu pengambilan</td><td>{{ $item->pickup->picked_at->format('d M Y, H:i') }} WIB</td></tr>
                <tr><td>Petugas</td><td>{{ $item->pickup->verifier->name ?? '-' }}</td></tr>
                <tr><td>Catatan</td><td>{{ $item->pickup->notes ?: '-' }}</td></tr>
                <tr>
                    <td>Foto serah terima</td>
                    <td>
                        @if($item->pickup->photo)
                            <a href="{{ asset('storage/' . $item->pickup->photo) }}" target="_blank" class="link-photo">Lihat foto</a>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            </table>
        @endif
    </div>
</div>
@endsection