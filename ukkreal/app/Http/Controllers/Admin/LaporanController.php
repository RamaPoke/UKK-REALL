<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Display laporan pengaduan with filters and search
     */
    public function index(Request $request)
    {
        $query = Pengaduan::with(['user', 'petugas', 'item.listLokasi.lokasi']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tgl_pengaduan', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tgl_pengaduan', '<=', $request->tanggal_selesai);
        }

        // Filter by month
        if ($request->filled('bulan')) {
            $query->whereMonth('tgl_pengaduan', $request->bulan);
        }

        // Filter by year
        if ($request->filled('tahun')) {
            $query->whereYear('tgl_pengaduan', $request->tahun);
        }

        // Filter by petugas (for admin)
        if ($request->filled('petugas_id') && Auth::use2r()->role === 'admin') {
            $query->where('id_petugas', $request->petugas_id);
        }

        // Search by description or user name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('deskripsi', 'like', "%{$search}%")
                    ->orWhere('nama_pengaduan', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Sort
        $sortBy = $request->get('sort_by', 'tgl_pengaduan');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Paginate
        $pengaduans = $query->paginate(20)->appends($request->query());

        // Statistics
        $totalPengaduan = Pengaduan::count();
        $pengaduanBelumDitangani = Pengaduan::where('status', 'Diajukan')->count();
        $pengaduanDiproses = Pengaduan::where('status', 'Diproses')->count();
        $pengaduanSelesai = Pengaduan::where('status', 'Selesai')->count();

        // Monthly statistics for chart
        $monthlyStats = Pengaduan::select(
            DB::raw('MONTH(tgl_pengaduan) as month'),
            DB::raw('COUNT(*) as total'),
            DB::raw('SUM(CASE WHEN status = "Selesai" THEN 1 ELSE 0 END) as selesai'),
            DB::raw('SUM(CASE WHEN status = "Diproses" THEN 1 ELSE 0 END) as diproses')
        )
            ->whereYear('tgl_pengaduan', date('Y'))
            ->groupBy(DB::raw('MONTH(tgl_pengaduan)'))
            ->get();

        // Get all petugas for filter (admin only)
        $petugasList = [];
        if (Auth::user()->role === 'admin') {
            $petugasList = \App\Models\Petugas::all();
        }

        return view('admin.laporan.index', compact(
            'pengaduans',
            'totalPengaduan',
            'pengaduanBelumDitangani',
            'pengaduanDiproses',
            'pengaduanSelesai',
            'monthlyStats',
            'petugasList'
        ));
    }

    /**
     * Export laporan to Excel/CSV
     */
    public function export(Request $request)
    {
        $query = Pengaduan::with(['user', 'petugas', 'item']);

        // Apply same filters as index
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tgl_pengaduan', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tgl_pengaduan', '<=', $request->tanggal_selesai);
        }

        $pengaduans = $query->orderBy('created_at', 'desc')->get();

        // Generate CSV
        $filename = 'laporan_pengaduan_' . date('Ymd_His') . '.csv';

        $callback = function () use ($pengaduans, $request) {
            $file = fopen('php://output', 'w');

            // Add UTF-8 BOM untuk Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // Header Info
            fputcsv($file, ['LAPORAN PENGADUAN SARPRAS']);
            fputcsv($file, ['Tanggal Export: ' . date('d/m/Y H:i:s')]);
            fputcsv($file, ['Total Data: ' . $pengaduans->count()]);

            // Filter info
            if ($request->filled('status')) {
                fputcsv($file, ['Filter Status: ' . $request->status]);
            }
            if ($request->filled('tanggal_mulai') || $request->filled('tanggal_selesai')) {
                $periode = ($request->filled('tanggal_mulai') ? date('d/m/Y', strtotime($request->tanggal_mulai)) : '-') .
                    ' s/d ' .
                    ($request->filled('tanggal_selesai') ? date('d/m/Y', strtotime($request->tanggal_selesai)) : '-');
                fputcsv($file, ['Periode: ' . $periode]);
            }

            fputcsv($file, []); // Empty row

            // Header Kolom
            fputcsv($file, [
                'No',
                'Tanggal',
                'Pelapor',
                'Deskripsi',
                'Lokasi',
                'Status',
                'Petugas'
            ]);

            // Data rows
            foreach ($pengaduans as $index => $pengaduan) {
                $row = [
                    $index + 1,
                    $pengaduan->created_at->format('d/m/Y H:i'),
                    $pengaduan->user->name ?? '-',
                    $pengaduan->deskripsi ?? '-',
                    $pengaduan->lokasi ?? '-',
                    $pengaduan->status ?? '-',
                    $pengaduan->petugas->name ?? '-'
                ];

                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * Print laporan
     */
    public function print(Request $request)
    {
        $query = Pengaduan::with(['user', 'petugas', 'item.listLokasi.lokasi']);

        // Apply filters
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tgl_pengaduan', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tgl_pengaduan', '<=', $request->tanggal_selesai);
        }

        $pengaduans = $query->get();

        return view('admin.laporan.print', compact('pengaduans'));
    }
}
