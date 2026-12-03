@extends('layouts.panel')
@section('title', 'Data Barang Temuan')
@section('heading', 'Data Barang Temuan')
@section('subheading', 'Kelola barang yang ditemukan di lingkungan FILKOM UB.')

@section('actions')
    <a href="{{ route('security.items.create') }}" class="btn btn-orange">+ Tambah Barang</a>
@endsection

@section('content')
<div class="stat-cards">
    <div class="stat-card"><b>{{ $total }}</b><span>Total barang temuan</span></div>
    <div class="stat-card"><b>{{ $belum }}</b><span>Belum diambil</span></div>
    <div class="stat-card"><b>{{ $sudah }}</b><span>Sudah diambil</span></div>
</div>

<form method="GET" class="toolbar">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, warna, atau lokasi ditemukan...">
    <select name="category" onchange="this.form.submit()">
        <option value="">Semua kategori</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->name }}</option>
        @endforeach
    </select>
    <select name="status" onchange="this.form.submit()">
        <option value="">Semua status</option>
        <option value="belum_diambil" @selected(request('status') == 'belum_diambil')>Belum Diambil</option>
        <option value="sudah_diambil" @selected(request('status') == 'sudah_diambil')>Sudah Diambil</option>
    </select>
    <select name="sort" onchange="this.form.submit()">
        <option value="terbaru" @selected(request('sort') != 'terlama')>Urutkan: Terbaru</option>
        <option value="terlama" @selected(request('sort') == 'terlama')>Urutkan: Terlama</option>
    </select>
    <button class="btn">Cari</button>
    @if(request()->hasAny(['q', 'category', 'status', 'sort']))
        <a href="{{ route('security.items.index') }}" class="btn btn-outline">Reset</a>
    @endif
</form>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Barang</th>
                <th>Kategori</th>
                <th>Warna</th>
                <th>Ditemukan di</th>
                <th>Tanggal</th>
                <th>Penyimpanan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($items as $item)
            <tr>
                <td style="white-space:nowrap">{{ $item->code }}</td>
                <td><b>{{ $item->name }}</b></td>
                <td>{{ $item->category->name }}</td>
                <td>{{ $item->color }}</td>
                <td>{{ $item->found_location }}</td>
                <td>{{ $item->found_at->format('d/m/Y') }}</td>
                <td>{{ $item->storageLocation->name }}</td>
                <td><span class="badge {{ $item->status_class }}">{{ $item->status_label }}</span></td>
                <td>
                    <div class="actions">
                        <a href="{{ route('security.items.show', $item) }}" class="btn btn-outline btn-small">Detail</a>
                        <a href="{{ route('security.items.edit', $item) }}" class="btn btn-small">Ubah</a>
                        @if($item->status !== 'sudah_diambil')
                            <a href="{{ route('security.pickups.create', $item) }}" class="btn btn-orange btn-small">Diambil</a>
                            <form method="POST" action="{{ route('security.items.destroy', $item) }}"
                                  onsubmit="return confirm('Hapus barang ini? Data tidak dapat dikembalikan.')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-small">Hapus</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9" style="text-align:center; padding:36px; color:var(--gray-500)">
                    @if(request()->hasAny(['q', 'category', 'status']))
                        Tidak ada barang yang sesuai pencarian.
                    @else
                        Belum ada data barang. Klik <b>+ Tambah Barang</b> untuk mulai mencatat.
                    @endif
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="list-footer">
    <span class="item-meta">
        Menampilkan {{ $items->firstItem() ?? 0 }} sampai {{ $items->lastItem() ?? 0 }}
        dari {{ $items->total() }} barang
    </span>
    @include('partials.pager', ['items' => $items])
</div>
@endsection