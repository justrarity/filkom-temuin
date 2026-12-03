@extends('layouts.panel')
@section('title', 'Laporan ' . $report->code)
@section('heading', $report->item_name)
@section('subheading', $report->code . ' · dilaporkan oleh ' . ($report->user->name ?? '-'))

@section('actions')
    <a href="{{ route('security.reports.index') }}" class="btn btn-outline">← Kembali</a>
    @if($report->status !== 'dicatat')
        <a href="{{ route('security.items.create', ['dari_laporan' => $report->id]) }}" class="btn btn-orange">Jadikan Data Barang</a>
    @elseif($report->item)
        <a href="{{ route('security.items.show', $report->item) }}" class="btn btn-orange">Lihat Data Barang</a>
    @endif
@endsection

@section('content')
@if($report->status === 'dicatat')
    <div class="alert alert-success">Laporan ini sudah dicatat sebagai data barang temuan.</div>
@else
    <div class="info-note">
        Periksa barangnya, lalu klik <b>Jadikan Data Barang</b>. Isian form pencatatan akan terisi otomatis dari laporan ini.
    </div>
@endif

<div class="detail-grid">
    <div class="panel-card">
        @if($report->photo)
            <img src="{{ asset('storage/' . $report->photo) }}" alt="Foto {{ $report->item_name }}" class="detail-photo">
        @else
            <div class="no-photo">OB tidak melampirkan foto</div>
        @endif
    </div>

    <div class="panel-card">
        <span class="badge {{ $report->status_class }}" style="margin-bottom:14px">{{ $report->status_label }}</span>

        <h2 style="font-size:16px; margin-bottom:8px">Isi Laporan</h2>
        <table class="detail-table">
            <tr><td>Pelapor</td><td>{{ $report->user->name ?? '-' }}</td></tr>
            <tr><td>Waktu laporan</td><td>{{ $report->created_at->format('d M Y, H:i') }} WIB</td></tr>
            <tr><td>Nama / jenis barang</td><td><b>{{ $report->item_name }}</b></td></tr>
            <tr><td>Kategori</td><td>{{ $report->category->name ?? '-' }}</td></tr>
            <tr><td>Warna</td><td>{{ $report->color ?: '-' }}</td></tr>
            <tr><td>Lokasi ditemukan</td><td>{{ $report->location }}</td></tr>
            <tr><td>Waktu ditemukan</td><td>{{ $report->found_at ? $report->found_at->format('d M Y, H:i') . ' WIB' : '-' }}</td></tr>
            <tr><td>Deskripsi</td><td>{{ $report->description }}</td></tr>
        </table>
    </div>
</div>
@endsection