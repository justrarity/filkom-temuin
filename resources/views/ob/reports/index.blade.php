@extends('layouts.panel')
@section('title', 'Laporan Saya')
@section('heading', 'Laporan Saya')
@section('subheading', 'Pantau status laporan barang temuan yang sudah Anda kirim.')

@section('actions')
    <a href="{{ route('ob.reports.create') }}" class="btn btn-orange">+ Buat Laporan</a>
@endsection

@section('content')
<div class="stat-cards">
    <div class="stat-card"><b>{{ $total }}</b><span>Laporan terkirim</span></div>
    <div class="stat-card"><b>{{ $menunggu }}</b><span>Menunggu Security</span></div>
    <div class="stat-card"><b>{{ $dicatat }}</b><span>Sudah dicatat</span></div>
</div>

<div class="table-wrap">
    <table style="min-width:820px">
        <thead>
            <tr>
                <th>ID Laporan</th>
                <th>Barang</th>
                <th>Kategori</th>
                <th>Ditemukan di</th>
                <th>Waktu Laporan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        @forelse($reports as $r)
            <tr>
                <td style="white-space:nowrap">{{ $r->code }}</td>
                <td><b>{{ $r->item_name }}</b></td>
                <td>{{ $r->category->name ?? '-' }}</td>
                <td>{{ $r->location }}</td>
                <td style="white-space:nowrap">{{ $r->created_at->format('d/m/Y, H:i') }}</td>
                <td><span class="badge {{ $r->status_class }}">{{ $r->status_label }}</span></td>
            </tr>
        @empty
            <tr>
                <td colspan="6" style="text-align:center; padding:36px; color:var(--gray-500)">
                    Belum ada laporan. Klik <b>+ Buat Laporan</b> untuk melaporkan barang temuan.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="list-footer">
    <span class="item-meta">
        Menampilkan {{ $reports->firstItem() ?? 0 }} sampai {{ $reports->lastItem() ?? 0 }}
        dari {{ $reports->total() }} laporan
    </span>
    @include('partials.pager', ['items' => $reports])
</div>
@endsection