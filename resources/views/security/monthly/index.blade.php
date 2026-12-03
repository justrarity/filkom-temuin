@extends('layouts.panel')
@section('title', 'Laporan Bulanan')
@section('heading', 'Laporan Bulanan')
@section('subheading', 'Rekapitulasi barang temuan dan pengambilan barang per bulan.')

@section('actions')
    <button type="button" class="btn btn-orange" onclick="window.print()">Cetak / Simpan PDF</button>
@endsection

@section('content')
<style>
    .print-only { display: none; }
    .stat-cards.four { grid-template-columns: repeat(4, 1fr); }
    .stat-cards.four .stat-card:nth-child(4) { border-left-color: var(--navy); }
    .report-grid { display: grid; grid-template-columns: 1.6fr 1fr; gap: 18px; margin-top: 18px; align-items: start; }
    .report-block { margin-top: 18px; }
    .panel-card table { box-shadow: none; min-width: 0; font-size: 14px; }
    .sum-row td { font-weight: 800; background: var(--gray-100); }

    /* Grafik batang */
    .chart-scroll { overflow-x: auto; }
    .chart { display: grid; grid-template-columns: repeat(12, 1fr); gap: 6px; min-width: 560px; }
    .chart-col { display: block; text-align: center; padding: 8px 2px 6px; border-radius: 10px;
                 text-decoration: none; transition: background .15s; }
    .chart-col:hover { background: var(--gray-100); }
    .chart-col.current { background: var(--orange-soft); }
    .chart-bars { height: 208px; padding-top: 18px; box-sizing: border-box;
                  display: flex; align-items: flex-end; justify-content: center; gap: 4px; }
    .bar { width: 40%; max-width: 22px; border-radius: 6px 6px 0 0; position: relative; }
    .bar.found { background: var(--blue); }
    .bar.picked { background: var(--orange); }
    .bar::before { content: attr(data-v); position: absolute; top: -16px; left: 50%; transform: translateX(-50%);
                   font-size: 11px; font-weight: 800; color: var(--navy); }
    .chart-label { margin-top: 6px; font-size: 12px; font-weight: 700; color: var(--gray-500); }
    .chart-col.current .chart-label { color: #c2570a; }
    .legend { display: flex; gap: 18px; font-size: 13px; font-weight: 700; color: var(--navy); margin-bottom: 8px; }
    .legend i { display: inline-block; width: 12px; height: 12px; border-radius: 3px; margin-right: 6px; vertical-align: -1px; }

    .source-row { display: flex; justify-content: space-between; padding: 10px 0;
                  border-bottom: 1px solid var(--gray-100); font-size: 14.5px; }
    .source-row:last-child { border-bottom: 0; }
    .source-row b { font-family: var(--font-heading); color: var(--navy); }

    @media (max-width: 900px) {
        .stat-cards.four { grid-template-columns: 1fr 1fr; }
        .report-grid { grid-template-columns: 1fr; }
    }

    @media print {
        .sidebar, .top-actions, .toolbar, .panel-top, .no-print { display: none !important; }
        .panel { display: block; }
        .panel-main { padding: 0; }
        body { background: #fff; }
        .print-only { display: block; }
        * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .panel-card, .stat-card { box-shadow: none; border: 1px solid #cbd5e6; break-inside: avoid; }
        .stat-cards.four { grid-template-columns: repeat(4, 1fr); }
        .report-grid { grid-template-columns: 1.6fr 1fr; }
    }
</style>

{{-- Kop laporan (hanya tampil saat dicetak) --}}
<div class="print-only" style="margin-bottom:18px; padding-bottom:12px; border-bottom:2px solid #0f1f4b">
    <h2 style="font-size:20px; margin-bottom:2px">Laporan Bulanan Barang Temuan</h2>
    <div>FILKOM TemuIn · Fakultas Ilmu Komputer, Universitas Brawijaya</div>
    <div><b>Periode: {{ $periode }}</b></div>
    <div style="font-size:12px; color:#64748b">Dicetak oleh {{ auth()->user()->name }} pada {{ now()->format('d/m/Y, H:i') }} WIB</div>
</div>

<form method="GET" class="toolbar">
    <label class="date-field">Bulan
        <select name="bulan" onchange="this.form.submit()">
            @foreach($namaBulan as $no => $nama)
                <option value="{{ $no }}" @selected($bulan == $no)>{{ $nama }}</option>
            @endforeach
        </select>
    </label>
    <label class="date-field">Tahun
        <select name="tahun" onchange="this.form.submit()">
            @foreach($daftarTahun as $t)
                <option value="{{ $t }}" @selected($tahun == $t)>{{ $t }}</option>
            @endforeach
        </select>
    </label>
    @if(! ($bulan == now()->month && $tahun == now()->year))
        <a href="{{ route('security.monthly.index') }}" class="btn btn-outline">Bulan ini</a>
    @endif
</form>

<h2 style="font-size:20px; margin-bottom:12px">Periode: {{ $periode }}</h2>

@if($totalDitemukan == 0 && $totalDiambil == 0 && $totalLaporanOb == 0)
    <div class="info-note">Belum ada data barang, pengambilan, atau laporan OB pada periode ini.</div>
@endif

<div class="stat-cards four">
    <div class="stat-card"><b>{{ $totalDitemukan }}</b><span>Barang ditemukan</span></div>
    <div class="stat-card"><b>{{ $totalDiambil }}</b><span>Barang diambil</span></div>
    <div class="stat-card"><b>{{ $belumDiambil }}</b><span>Belum diambil</span></div>
    <div class="stat-card"><b>{{ $totalLaporanOb }}</b><span>Laporan dari OB</span></div>
</div>
<span class="hint" style="margin-top:-8px; margin-bottom:6px">
    Barang ditemukan dan Belum diambil dihitung dari tanggal ditemukan. Barang diambil dihitung dari tanggal pengambilan.
    Laporan dari OB dihitung dari tanggal laporan dikirim.
</span>

{{-- Grafik per bulan --}}
<section class="panel-card report-block">
    <h2>Barang Temuan per Bulan, {{ $tahun }}</h2>
    <div class="legend">
        <span><i style="background:var(--blue)"></i>Ditemukan</span>
        <span><i style="background:var(--orange)"></i>Diambil</span>
    </div>
    <div class="chart-scroll">
        <div class="chart">
            @foreach($grafik as $g)
                <a href="{{ route('security.monthly.index', ['bulan' => $g['bulan'], 'tahun' => $tahun]) }}"
                   class="chart-col {{ $g['bulan'] == $bulan ? 'current' : '' }}"
                   title="{{ $namaBulan[$g['bulan']] }} {{ $tahun }}">
                    <div class="chart-bars">
                        <div class="bar found" data-v="{{ $g['ditemukan'] ?: '' }}"
                             style="height: {{ $g['ditemukan'] ? max(4, round($g['ditemukan'] / $maks * 100)) : 0 }}%"></div>
                        <div class="bar picked" data-v="{{ $g['diambil'] ?: '' }}"
                             style="height: {{ $g['diambil'] ? max(4, round($g['diambil'] / $maks * 100)) : 0 }}%"></div>
                    </div>
                    <div class="chart-label">{{ mb_substr($namaBulan[$g['bulan']], 0, 3) }}</div>
                </a>
            @endforeach
        </div>
    </div>
    <span class="hint no-print">Klik salah satu bulan pada grafik untuk melihat rekapnya.</span>
</section>

{{-- Kategori dan asal barang --}}
<div class="report-grid">
    <section class="panel-card">
        <h2>Statistik per Kategori</h2>
        <table>
            <thead>
                <tr>
                    <th>Kategori</th>
                    <th>Ditemukan</th>
                    <th>Sudah diambil</th>
                    <th>Belum diambil</th>
                </tr>
            </thead>
            <tbody>
            @foreach($perKategori as $k)
                <tr>
                    <td>{{ $k->ikon }} {{ $k->nama }}</td>
                    <td><b>{{ $k->total }}</b></td>
                    <td>{{ $k->diambil }}</td>
                    <td>{{ $k->belum }}</td>
                </tr>
            @endforeach
                <tr class="sum-row">
                    <td>Total</td>
                    <td>{{ $perKategori->sum('total') }}</td>
                    <td>{{ $perKategori->sum('diambil') }}</td>
                    <td>{{ $perKategori->sum('belum') }}</td>
                </tr>
            </tbody>
        </table>
    </section>

    <section class="panel-card">
        <h2>Asal Barang</h2>
        @foreach($asal as $label => $jumlah)
            <div class="source-row"><span>{{ $label }}</span><b>{{ $jumlah }}</b></div>
        @endforeach
        <span class="hint">Berdasarkan kategori pelapor pada barang yang ditemukan di bulan ini.</span>
    </section>
</div>

{{-- Aktivitas pengambilan --}}
<section class="panel-card report-block">
    <h2>Ringkasan Aktivitas Pengambilan</h2>
    <table>
        <thead>
            <tr>
                <th>Waktu</th>
                <th>ID Barang</th>
                <th>Barang</th>
                <th>Pengambil</th>
                <th>Petugas</th>
            </tr>
        </thead>
        <tbody>
        @forelse($pengambilan as $p)
            <tr>
                <td style="white-space:nowrap">{{ $p->picked_at->format('d/m/Y, H:i') }}</td>
                <td style="white-space:nowrap">{{ $p->item->code }}</td>
                <td>{{ $p->item->name }}</td>
                <td>{{ $p->taker_name }}</td>
                <td>{{ $p->verifier->name ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5" style="text-align:center; padding:26px; color:var(--gray-500)">
                    Belum ada pengambilan barang pada {{ $periode }}.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
    <span class="hint">Total pengambilan pada {{ $periode }}: <b>{{ $pengambilan->count() }}</b></span>
</section>
@endsection