@extends('layouts.app')
@section('title', 'FILKOM TemuIn - Temukan barangmu kembali')

@section('content')
<style>
    .filters { grid-template-columns: 1fr 220px 190px 190px; }
    .row.row-done { opacity: .6; border-left-color: var(--gray-300); background: var(--gray-100); }
    .row.row-done:hover { opacity: 1; }
    #katalog { margin-bottom: 56px; }
    #hasil { transition: opacity .15s; }
    #hasil.memuat { opacity: .45; }
    .empty .btn { margin-top: 14px; }
    @media (max-width: 800px) { .filters { grid-template-columns: 1fr; } }
</style>

<section class="hero">
    <div>
        <span class="hero-tag">Lost &amp; Found FILKOM UB</span>
        <h1>Temukan barangmu <em>kembali.</em></h1>
        <p>Cek daftar barang temuan di lingkungan FILKOM UB dan ambil barangmu
           setelah dicek langsung oleh petugas.</p>
    </div>
    <div class="hero-art">
        <img src="{{ asset('images/logo FILKOM TemuIn.PNG') }}" alt="Maskot harimau detektif FILKOM">
    </div>
</section>

<section class="stats">
    <div class="stat"><b>{{ $totalFound }}</b><span>Barang ditemukan</span></div>
    <div class="stat"><b>{{ $totalReturned }}</b><span>Barang sudah diambil</span></div>
</section>

{{-- ====== KATALOG BARANG TEMUAN ====== --}}
<section id="katalog">
    <h2>Katalog Barang Temuan</h2>
    <p class="item-meta">Foto dan ciri khusus barang tidak ditampilkan agar tidak disalahgunakan. Pemeriksaan dilakukan langsung di lokasi penyimpanan.</p>

    <form method="GET" action="{{ route('home') }}#katalog" class="filters" id="form-katalog">
        <div class="search-field">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.5" y2="16.5"></line>
            </svg>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kata kunci barang..." autocomplete="off">
        </div>
        <select name="category">
            <option value="">Kategori: Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>Kategori: {{ $cat->name }}</option>
            @endforeach
        </select>
        <select name="status">
            <option value="">Status: Semua</option>
            <option value="belum_diambil" @selected(request('status') == 'belum_diambil')>Status: Belum Diambil</option>
            <option value="sudah_diambil" @selected(request('status') == 'sudah_diambil')>Status: Sudah Diambil</option>
        </select>
        <select name="sort">
            <option value="terbaru" @selected(request('sort') != 'terlama')>Urutkan: Terbaru</option>
            <option value="terlama" @selected(request('sort') == 'terlama')>Urutkan: Terlama</option>
        </select>
    </form>

    <div id="hasil">
        <div class="list">
        @forelse($items as $item)
            <a href="{{ route('catalog.show', $item) }}" class="row {{ $item->status === 'sudah_diambil' ? 'row-done' : '' }}">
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
                @if(request('q'))
                    <h3>Tidak ada barang untuk “{{ request('q') }}”</h3>
                    <p>Barang yang kamu cari belum tercatat di katalog. Coba kata kunci lain, atau cek lagi nanti.</p>
                @else
                    <h3>Barang tidak ditemukan</h3>
                    <p>Tidak ada barang yang sesuai dengan filter yang dipilih.</p>
                @endif
                <a href="{{ route('home') }}#katalog" class="btn btn-outline btn-small">Tampilkan semua barang</a>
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
    </div>
</section>
{{-- ====== AKHIR KATALOG ====== --}}

<section>
    <h2>Cara menggunakan layanan</h2>
    <div class="steps" style="margin-top:18px">
        <div class="step"><div class="step-num">1</div><h3>Cari di katalog</h3>
            <p>Telusuri barang temuan berdasarkan nama, kategori, atau lokasi.</p></div>
        <div class="step"><div class="step-num">2</div><h3>Datang ke lokasi penyimpanan</h3>
            <p>Lihat keterangan lokasi pada barang di katalog, lalu datangi tempat tersebut.</p></div>
        <div class="step"><div class="step-num">3</div><h3>Cek &amp; ambil barangmu</h3>
            <p>Periksa barangnya langsung. Jika benar milikmu, petugas mencatat datamu dan memotret serah terima.</p></div>
    </div>
</section>

<section class="info-box" style="justify-content:center; text-align:center;">
    <div>
        <h3>Menemukan barang?</h3>
        <p>Serahkan langsung ke Security di <b>Lobby Gedung F</b>. Petugas akan mencatatnya ke sistem.</p>
    </div>
</section>

<script>
    (function () {
        var form  = document.getElementById('form-katalog');
        var hasil = document.getElementById('hasil');
        var input = form.querySelector('input[name="q"]');
        var jeda  = 350;      // jeda (milidetik) setelah berhenti mengetik
        var timer = null;
        var urutan = 0;       // untuk mengabaikan respons lama

        function cari() {
            var params = new URLSearchParams(new FormData(form));
            var url = form.action.split('#')[0] + '?' + params.toString();
            var saya = ++urutan;

            hasil.classList.add('memuat');

            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (r) { return r.text(); })
                .then(function (html) {
                    if (saya !== urutan) return; // ada pencarian yang lebih baru
                    var doc  = new DOMParser().parseFromString(html, 'text/html');
                    var baru = doc.getElementById('hasil');
                    if (baru) {
                        hasil.innerHTML = baru.innerHTML;
                        history.replaceState(null, '', url + '#katalog');
                    }
                })
                .catch(function () { form.submit(); }) // jika gagal, kirim form seperti biasa
                .finally(function () {
                    if (saya === urutan) hasil.classList.remove('memuat');
                });
        }

        input.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(cari, jeda);
        });

        form.querySelectorAll('select').forEach(function (s) {
            s.addEventListener('change', cari);
        });

        // Enter menyaring seketika tanpa memuat ulang halaman
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            clearTimeout(timer);
            cari();
        });
    })();
</script>
@endsection