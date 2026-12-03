@extends('layouts.app')
@section('title', 'Katalog Barang Temuan')

@section('content')
<h1>Katalog Barang Temuan</h1>
<p class="item-meta">Foto dan ciri khusus barang tidak ditampilkan agar tidak disalahgunakan. Pemeriksaan dilakukan langsung di lokasi penyimpanan.</p>

<form method="GET" class="filters">
    <div class="search-field">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
            <circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.5" y2="16.5"></line>
        </svg>
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kata kunci barang...">
    </div>
    <select name="category" onchange="this.form.submit()">
        <option value="">Kategori: Semua Kategori</option>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>Kategori: {{ $cat->name }}</option>
        @endforeach
    </select>
    <select name="sort" onchange="this.form.submit()">
        <option value="terbaru" @selected(request('sort') != 'terlama')>Urutkan: Terbaru</option>
        <option value="terlama" @selected(request('sort') == 'terlama')>Urutkan: Terlama</option>
    </select>
</form>

<div class="list">
@forelse($items as $item)
    <a href="{{ route('catalog.show', $item) }}" class="row">
        <div>
            <h3>{{ $item->name }}</h3>
            <div class="row-meta">
                <span>Kategori: {{ $item->category->name }}</span>
                <span>Warna: {{ $item->color }}</span>
                <span>Ditemukan di: {{ $item->found_location }}</span>
                <span>Tanggal: {{ $item->found_at->format('d/m/Y') }}</span>
            </div>
            <div class="row-meta">
                <span>Lokasi penyimpanan: {{ $item->storageLocation->name }}</span>
            </div>
        </div>
        <span class="badge {{ $item->status_class }}">{{ $item->status_label }}</span>
    </a>
@empty
    <div class="empty">
        <img src="{{ asset('images/logo FILKOM TemuIn.PNG') }}" alt="">
        <h3>Barang tidak ditemukan</h3>
        <p>Coba kata kunci atau kategori lain, atau cek lagi nanti.</p>
    </div>
@endforelse
</div>

<div class="list-footer">
    <span class="item-meta">
        Menampilkan {{ $items->firstItem() ?? 0 }} sampai {{ $items->lastItem() ?? 0 }}
        dari {{ $items->total() }} barang temuan
    </span>

    @if($items->hasPages())
        @php
            $current = $items->currentPage();
            $last = $items->lastPage();
            $pages = collect([1, $last]);
            for ($i = $current - 1; $i <= $current + 1; $i++) {
                if ($i > 1 && $i < $last) { $pages->push($i); }
            }
            $pages = $pages->unique()->sort()->values();
        @endphp
        <div class="pager">
            @if($items->onFirstPage())
                <span class="disabled">&lt;</span>
            @else
                <a href="{{ $items->previousPageUrl() }}">&lt;</a>
            @endif

            @foreach($pages as $idx => $p)
                @if($idx > 0 && $p - $pages[$idx - 1] > 1)
                    <span class="dots">...</span>
                @endif
                @if($p == $current)
                    <span class="active">{{ $p }}</span>
                @else
                    <a href="{{ $items->url($p) }}">{{ $p }}</a>
                @endif
            @endforeach

            @if($items->hasMorePages())
                <a href="{{ $items->nextPageUrl() }}">&gt;</a>
            @else
                <span class="disabled">&gt;</span>
            @endif
        </div>
    @endif
</div>
@endsection