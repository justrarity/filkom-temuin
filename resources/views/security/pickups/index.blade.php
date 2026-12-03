@extends('layouts.panel')
@section('title', 'Pengambilan & Riwayat')
@section('heading', 'Pengambilan & Riwayat')
@section('subheading', 'Riwayat barang yang sudah diambil oleh pemiliknya.')

@section('actions')
    <a href="{{ route('security.items.index', ['status' => 'belum_diambil']) }}" class="btn btn-orange">Pilih Barang yang Diambil</a>
@endsection

@section('content')
<div class="stat-cards">
    <div class="stat-card"><b>{{ $total }}</b><span>Total pengambilan</span></div>
    <div class="stat-card"><b>{{ $bulanIni }}</b><span>Pengambilan bulan ini</span></div>
    <div class="stat-card"><b>{{ $belumDiambil }}</b><span>Barang masih menunggu pemilik</span></div>
</div>

<form method="GET" class="toolbar">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama barang, nama pengambil, atau NIM/HP...">
    <label class="date-field">Dari <input type="date" name="dari" value="{{ request('dari') }}"></label>
    <label class="date-field">Sampai <input type="date" name="sampai" value="{{ request('sampai') }}"></label>
    <select name="sort" onchange="this.form.submit()">
        <option value="terbaru" @selected(request('sort') != 'terlama')>Urutkan: Terbaru</option>
        <option value="terlama" @selected(request('sort') == 'terlama')>Urutkan: Terlama</option>
    </select>
    <button class="btn">Cari</button>
    @if(request()->hasAny(['q', 'dari', 'sampai', 'sort']))
        <a href="{{ route('security.pickups.index') }}" class="btn btn-outline">Reset</a>
    @endif
</form>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID Barang</th>
                <th>Barang</th>
                <th>Pengambil</th>
                <th>NIM / HP</th>
                <th>Waktu Pengambilan</th>
                <th>Petugas</th>
                <th>Foto</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        @forelse($pickups as $p)
            <tr>
                <td style="white-space:nowrap">{{ $p->item->code }}</td>
                <td><a href="{{ route('security.items.show', $p->item) }}" class="link-photo">{{ $p->item->name }}</a></td>
                <td><b>{{ $p->taker_name }}</b></td>
                <td>{{ $p->taker_identity }}</td>
                <td style="white-space:nowrap">{{ $p->picked_at->format('d/m/Y, H:i') }}</td>
                <td>{{ $p->verifier->name ?? '-' }}</td>
                <td>
                    @if($p->photo)
                        <a href="{{ asset('storage/' . $p->photo) }}" target="_blank" class="link-photo">Lihat</a>
                    @else
                        -
                    @endif
                </td>
                <td><span class="badge badge-sudah_diambil">Sudah Diambil</span></td>
            </tr>
        @empty
            <tr>
                <td colspan="8" style="text-align:center; padding:36px; color:var(--gray-500)">
                    @if(request()->hasAny(['q', 'dari', 'sampai']))
                        Tidak ada riwayat yang sesuai pencarian.
                    @else
                        Belum ada riwayat pengambilan. Catat pengambilan dari halaman Data Barang Temuan.
                    @endif
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="list-footer">
    <span class="item-meta">
        Menampilkan {{ $pickups->firstItem() ?? 0 }} sampai {{ $pickups->lastItem() ?? 0 }}
        dari {{ $pickups->total() }} riwayat
    </span>
    @include('partials.pager', ['items' => $pickups])
</div>
@endsection