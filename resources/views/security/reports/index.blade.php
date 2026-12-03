@extends('layouts.panel')
@section('title', 'Laporan OB')
@section('heading', 'Laporan OB')
@section('subheading', 'Laporan barang temuan dari Pelapor OB. Laporan baru ditandai Baru.')

@section('actions')
    @if($unread > 0)
        <form method="POST" action="{{ route('security.reports.read-all') }}">
            @csrf
            <button class="btn btn-outline">Tandai semua dibaca</button>
        </form>
    @endif
@endsection

@section('content')
<div class="stat-cards">
    <div class="stat-card"><b>{{ $total }}</b><span>Total laporan</span></div>
    <div class="stat-card"><b>{{ $unread }}</b><span>Belum dibaca</span></div>
    <div class="stat-card"><b>{{ $menunggu }}</b><span>Menunggu dicatat</span></div>
</div>

<form method="GET" class="toolbar">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari jenis barang atau nama pelapor...">
    <select name="tampil" onchange="this.form.submit()">
        <option value="">Semua notifikasi</option>
        <option value="belum" @selected(request('tampil') == 'belum')>Belum dibaca</option>
        <option value="sudah" @selected(request('tampil') == 'sudah')>Sudah dibaca</option>
    </select>
    <select name="status" onchange="this.form.submit()">
        <option value="">Semua status laporan</option>
        <option value="baru" @selected(request('status') == 'baru')>Menunggu Security</option>
        <option value="dicatat" @selected(request('status') == 'dicatat')>Sudah Dicatat</option>
    </select>
    <button class="btn">Cari</button>
    @if(request()->hasAny(['q', 'tampil', 'status']))
        <a href="{{ route('security.reports.index') }}" class="btn btn-outline">Reset</a>
    @endif
</form>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Notifikasi</th>
                <th>ID Laporan</th>
                <th>Pelapor</th>
                <th>Jenis Barang</th>
                <th>Kategori</th>
                <th>Waktu Laporan</th>
                <th>Status Laporan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($reports as $r)
            <tr class="{{ $r->is_read ? '' : 'unread-row' }}">
                <td>
                    @if($r->is_read)
                        <span class="tag-read">Dibaca</span>
                    @else
                        <span class="tag-new">Baru</span>
                    @endif
                </td>
                <td style="white-space:nowrap">{{ $r->code }}</td>
                <td>{{ $r->user->name ?? '-' }}</td>
                <td><b>{{ $r->item_name }}</b></td>
                <td>{{ $r->category->name ?? '-' }}</td>
                <td style="white-space:nowrap">{{ $r->created_at->format('d/m/Y, H:i') }}</td>
                <td><span class="badge {{ $r->status_class }}">{{ $r->status_label }}</span></td>
                <td>
                    <div class="actions">
                        <a href="{{ route('security.reports.show', $r) }}" class="btn btn-small">Lihat Laporan</a>
                        @if(! $r->is_read)
                            <form method="POST" action="{{ route('security.reports.read', $r) }}">
                                @csrf
                                <button class="btn btn-outline btn-small">Tandai dibaca</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" style="text-align:center; padding:36px; color:var(--gray-500)">
                    @if(request()->hasAny(['q', 'tampil', 'status']))
                        Tidak ada laporan yang sesuai pencarian.
                    @else
                        Belum ada laporan dari Pelapor OB.
                    @endif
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