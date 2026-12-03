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

    /* Grafik batang (khusus tampilan web) */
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

    /* ===== Styling Dokumen Cetak / PDF ===== */
    @media print {
        @page { size: A4 portrait; margin: 15mm 16mm; }
        .sidebar, .top-actions, .panel-top, .no-print { display: none !important; }
        .panel { display: block; }
        .panel-main { padding: 0; }
        body { background: #fff; color: #0f172a; font-size: 11.5px; line-height: 1.45; }
        .print-only { display: block !important; }
        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }

        .doc-header { border-bottom: 2.5px solid #0f1f4b; padding-bottom: 10px; margin-bottom: 16px; }
        .doc-header h1 { font-size: 17px; color: #0f1f4b; margin: 0 0 2px; text-transform: uppercase; letter-spacing: .03em; }
        .doc-header .instansi { font-size: 12.5px; font-weight: 700; color: #334155; }
        .doc-meta { display: flex; justify-content: space-between; margin-top: 8px; font-size: 11px; color: #475569; }

        .doc-section { margin-bottom: 16px; }
        .doc-section h3 { font-size: 12.5px; color: #0f1f4b; margin: 0 0 6px; text-transform: uppercase; letter-spacing: .02em; }
        .doc-two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 16px; break-inside: avoid; }

        .doc-table { width: 100%; border-collapse: collapse; box-shadow: none !important; border-radius: 0 !important; min-width: 0 !important; font-size: 11px; }
        .doc-table th, .doc-table td { border: 1px solid #94a3b8; padding: 5px 8px; text-align: left; color: #0f172a; }
        .doc-table th { background: #f1f5f9 !important; color: #0f1f4b !important; font-weight: 800; }
        .doc-table td.num, .doc-table th.num { text-align: center; }
        .doc-table tr.total-row td { background: #f8fafc !important; font-weight: 800; }
        .doc-table tr { break-inside: avoid; }

        .doc-sign { margin-top: 28px; display: flex; justify-content: flex-end; break-inside: avoid; }
        .doc-sign-box { width: 220px; text-align: center; font-size: 11.5px; }
        .doc-sign-space { height: 58px; }
    }
</style>

{{-- =====================================================================
     1. TAMPILAN LAYAR WEB (Dashboard & Grafik Interaktif)
     ===================================================================== --}}
<div class="no-print">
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
        <span class="hint">Klik salah satu bulan pada grafik untuk melihat rekapnya.</span>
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
</div>

{{-- =====================================================================
     2. TAMPILAN DOKUMEN CETAK / PDF (Hanya muncul saat window.print())
     ===================================================================== --}}
<div class="print-only">
    <div class="doc-header">
        <h1>Laporan Bulanan Inventaris Barang Temuan</h1>
        <div class="instansi">FILKOM TemuIn · Unit Keamanan Fakultas Ilmu Komputer, Universitas Brawijaya</div>
        <div class="doc-meta">
            <span>Periode Laporan: <b>{{ $periode }}</b></span>
            <span>Dicetak: {{ now()->format('d/m/Y, H:i') }} WIB ({{ auth()->user()->name }})</span>
        </div>
    </div>

    {{-- Bagian I: Ringkasan & Asal Barang --}}
    <div class="doc-two-col">
        <div>
            <h3>I. Ringkasan Rekapitulasi</h3>
            <table class="doc-table">
                <thead>
                    <tr>
                        <th>Keterangan</th>
                        <th class="num" style="width:80px">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td>Total Barang Ditemukan</td><td class="num"><b>{{ $totalDitemukan }}</b></td></tr>
                    <tr><td>Barang Sudah Diambil</td><td class="num"><b>{{ $totalDiambil }}</b></td></tr>
                    <tr><td>Barang Belum Diambil</td><td class="num"><b>{{ $belumDiambil }}</b></td></tr>
                    <tr><td>Laporan Masuk dari OB</td><td class="num"><b>{{ $totalLaporanOb }}</b></td></tr>
                </tbody>
            </table>
        </div>

        <div>
            <h3>II. Asal Laporan Barang Temuan</h3>
            <table class="doc-table">
                <thead>
                    <tr>
                        <th>Kategori Pelapor</th>
                        <th class="num" style="width:80px">Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($asal as $label => $jumlah)
                        <tr><td>{{ $label }}</td><td class="num"><b>{{ $jumlah }}</b></td></tr>
                    @endforeach
                    <tr class="total-row">
                        <td>Total</td>
                        <td class="num">{{ array_sum($asal) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Bagian III: Statistik per Kategori --}}
    <div class="doc-section">
        <h3>III. Rekapitulasi Berdasarkan Kategori Barang</h3>
        <table class="doc-table">
            <thead>
                <tr>
                    <th style="width:36px" class="num">No</th>
                    <th>Kategori Barang</th>
                    <th class="num" style="width:100px">Ditemukan</th>
                    <th class="num" style="width:100px">Sudah Diambil</th>
                    <th class="num" style="width:100px">Belum Diambil</th>
                </tr>
            </thead>
            <tbody>
                @foreach($perKategori as $i => $k)
                    <tr>
                        <td class="num">{{ $i + 1 }}</td>
                        <td>{{ $k->nama }}</td>
                        <td class="num">{{ $k->total }}</td>
                        <td class="num">{{ $k->diambil }}</td>
                        <td class="num">{{ $k->belum }}</td>
                    </tr>
                @endforeach
                <tr class="total-row">
                    <td colspan="2">Total Keseluruhan</td>
                    <td class="num">{{ $perKategori->sum('total') }}</td>
                    <td class="num">{{ $perKategori->sum('diambil') }}</td>
                    <td class="num">{{ $perKategori->sum('belum') }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    {{-- Bagian IV: Daftar Barang Temuan --}}
    <div class="doc-section">
        <h3>IV. Daftar Barang Temuan ({{ $periode }})</h3>
        <table class="doc-table">
            <thead>
                <tr>
                    <th style="width:32px" class="num">No</th>
                    <th style="width:82px">ID Barang</th>
                    <th style="width:82px">Tgl Temuan</th>
                    <th>Nama Barang</th>
                    <th style="width:110px">Kategori</th>
                    <th style="width:80px">Pelapor</th>
                    <th style="width:95px">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarBarang as $i => $item)
                    <tr>
                        <td class="num">{{ $i + 1 }}</td>
                        <td>{{ $item->code }}</td>
                        <td>{{ \Illuminate\Support\Carbon::parse($item->found_at)->format('d/m/Y') }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->category->name ?? '-' }}</td>
                        <td style="text-transform:capitalize">{{ $item->reporter->type ?? '-' }}</td>
                        <td>{{ $item->status === 'sudah_diambil' ? 'Sudah Diambil' : 'Belum Diambil' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:12px">Tidak ada barang ditemukan pada {{ $periode }}.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Bagian V: Daftar Pengambilan Barang --}}
    <div class="doc-section">
        <h3>V. Daftar Pengambilan Barang ({{ $periode }})</h3>
        <table class="doc-table">
            <thead>
                <tr>
                    <th style="width:32px" class="num">No</th>
                    <th style="width:105px">Waktu Ambil</th>
                    <th style="width:82px">ID Barang</th>
                    <th>Nama Barang</th>
                    <th>Nama Pengambil</th>
                    <th style="width:115px">Petugas</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengambilan as $i => $p)
                    <tr>
                        <td class="num">{{ $i + 1 }}</td>
                        <td>{{ $p->picked_at->format('d/m/Y, H:i') }}</td>
                        <td>{{ $p->item->code }}</td>
                        <td>{{ $p->item->name }}</td>
                        <td>{{ $p->taker_name }}</td>
                        <td>{{ $p->verifier->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding:12px">Tidak ada aktivitas pengambilan pada {{ $periode }}.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Kolom Tanda Tangan --}}
    <div class="doc-sign">
        <div class="doc-sign-box">
            <div>Malang, {{ now()->translatedFormat('d F Y') }}</div>
            <div>Petugas Keamanan FILKOM UB,</div>
            <div class="doc-sign-space"></div>
            <div><b><u>{{ auth()->user()->name }}</u></b></div>
        </div>
    </div>
</div>
@endsection