<?php

namespace App\Http\Controllers\Security;

use App\Http\Controllers\Controller;
use App\Models\ObReport;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    // Daftar laporan OB sekaligus riwayat notifikasi
    public function index(Request $request)
    {
        $reports = ObReport::with(['user', 'category'])
            ->when($request->q, function ($query, $v) {
                $query->where(function ($w) use ($v) {
                    $w->where('item_name', 'like', "%$v%")
                      ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%$v%"));
                });
            })
            ->when($request->tampil === 'belum', fn($q) => $q->where('is_read', false))
            ->when($request->tampil === 'sudah', fn($q) => $q->where('is_read', true))
            ->when($request->status, fn($q, $v) => $q->where('status', $v))
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return view('security.reports.index', [
            'reports'  => $reports,
            'total'    => ObReport::count(),
            'unread'   => ObReport::where('is_read', false)->count(),
            'menunggu' => ObReport::where('status', 'baru')->count(),
        ]);
    }

    // Detail laporan. Saat dibuka, laporan otomatis ditandai sudah dibaca
    public function show(ObReport $report)
    {
        if (! $report->is_read) {
            $report->update(['is_read' => true]);
        }

        $report->load(['user', 'category']);
        return view('security.reports.show', compact('report'));
    }

    public function markRead(ObReport $report)
    {
        $report->update(['is_read' => true]);

        return back()->with('success', 'Laporan ' . $report->code . ' ditandai sudah dibaca.');
    }

    public function markAllRead()
    {
        $jumlah = ObReport::where('is_read', false)->update(['is_read' => true]);

        return back()->with('success', $jumlah . ' laporan ditandai sudah dibaca.');
    }
}