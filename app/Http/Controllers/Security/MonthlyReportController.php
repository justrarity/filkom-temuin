<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Item;
use App\Models\ObReport;
use App\Models\Pickup;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class MonthlyReportController extends Controller
{
    private const NAMA_BULAN = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    public function index(Request $request)
    {
        // Periode yang dipilih (default: bulan ini)
        $tahunSekarang = now()->year;
        $bulan = (int) $request->input('bulan', now()->month);
        $tahun = (int) $request->input('tahun', $tahunSekarang);

        $awal = Item::min('found_at');
        $tahunAwal = $awal ? min(Carbon::parse($awal)->year, $tahunSekarang) : $tahunSekarang;

        if ($bulan < 1 || $bulan > 12) {
            $bulan = now()->month;
        }
        if ($tahun < $tahunAwal || $tahun > $tahunSekarang) {
            $tahun = $tahunSekarang;
        }

        // Ringkasan angka
        $ditemukan = Item::whereYear('found_at', $tahun)->whereMonth('found_at', $bulan);

        $totalDitemukan = (clone $ditemukan)->count();
        $belumDiambil   = (clone $ditemukan)->where('status', 'belum_diambil')->count();
        $totalDiambil   = Pickup::whereYear('picked_at', $tahun)->whereMonth('picked_at', $bulan)->count();
        $totalLaporanOb = ObReport::whereYear('created_at', $tahun)->whereMonth('created_at', $bulan)->count();

        // Statistik per kategori
        $baris = Item::whereYear('found_at', $tahun)->whereMonth('found_at', $bulan)
            ->selectRaw("category_id, COUNT(*) as total, SUM(CASE WHEN status = 'sudah_diambil' THEN 1 ELSE 0 END) as diambil")
            ->groupBy('category_id')
            ->get()
            ->keyBy('category_id');

        $perKategori = Category::all()->map(function ($c) use ($baris) {
            $r = $baris->get($c->id);
            $total = (int) ($r->total ?? 0);
            $diambil = (int) ($r->diambil ?? 0);

            return (object) [
                'nama'    => $c->name,
                'ikon'    => $c->icon,
                'total'   => $total,
                'diambil' => $diambil,
                'belum'   => $total - $diambil,
            ];
        })->sortByDesc('total')->values();

        // Asal barang (berdasarkan kategori pelapor)
        $tipe = Item::leftJoin('reporters', 'items.reporter_id', '=', 'reporters.id')
            ->whereYear('items.found_at', $tahun)->whereMonth('items.found_at', $bulan)
            ->selectRaw("COALESCE(reporters.type, 'lainnya') as tipe, COUNT(*) as total")
            ->groupBy('tipe')
            ->pluck('total', 'tipe');

        $asal = [
            'Mahasiswa' => (int) ($tipe['mahasiswa'] ?? 0),
            'Umum'      => (int) ($tipe['umum'] ?? 0),
            'OB'        => (int) ($tipe['ob'] ?? 0),
        ];

        // Grafik per bulan dalam satu tahun (kompatibel SQLite & MySQL)
        $ditemukanPerBulan = Item::whereYear('found_at', $tahun)
            ->pluck('found_at')
            ->countBy(fn($date) => Carbon::parse($date)->month);

        $diambilPerBulan = Pickup::whereYear('picked_at', $tahun)
            ->pluck('picked_at')
            ->countBy(fn($date) => Carbon::parse($date)->month);

        $grafik = collect(range(1, 12))->map(fn($m) => [
            'bulan'     => $m,
            'ditemukan' => (int) ($ditemukanPerBulan[$m] ?? 0),
            'diambil'   => (int) ($diambilPerBulan[$m] ?? 0),
        ]);
        $maks = max(1, $grafik->max('ditemukan'), $grafik->max('diambil'));

        // Daftar barang temuan pada bulan ini (untuk dokumen cetak/PDF)
        $daftarBarang = Item::with(['category', 'reporter'])
            ->whereYear('found_at', $tahun)->whereMonth('found_at', $bulan)
            ->orderBy('found_at')
            ->get();

        // Aktivitas pengambilan pada bulan ini
        $pengambilan = Pickup::with(['item', 'verifier'])
            ->whereYear('picked_at', $tahun)->whereMonth('picked_at', $bulan)
            ->orderBy('picked_at')
            ->get();

        return view('security.monthly.index', [
            'bulan'          => $bulan,
            'tahun'          => $tahun,
            'periode'        => self::NAMA_BULAN[$bulan] . ' ' . $tahun,
            'namaBulan'      => self::NAMA_BULAN,
            'daftarTahun'    => range($tahunSekarang, $tahunAwal),
            'totalDitemukan' => $totalDitemukan,
            'totalDiambil'   => $totalDiambil,
            'belumDiambil'   => $belumDiambil,
            'totalLaporanOb' => $totalLaporanOb,
            'perKategori'    => $perKategori,
            'asal'           => $asal,
            'grafik'         => $grafik,
            'maks'           => $maks,
            'daftarBarang'   => $daftarBarang,
            'pengambilan'    => $pengambilan,
        ]);
    }
}