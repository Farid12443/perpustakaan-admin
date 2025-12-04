<?php

namespace App\Http\Controllers;

use App\Models\DataAnggotaModel;
use App\Models\DataBukuModel;
use App\Models\ReportsModel;

class StatistikController extends Controller
{
    public function index()
    {
        $totalAnggota = DataAnggotaModel::count();
        $totalBuku = DataBukuModel::count();
        $totalPeminjaman = ReportsModel::count();
        $peminjamanHariIni = ReportsModel::whereDate('tanggal_pinjam', today()->toDateString())->count();
        $totalDenda = ReportsModel::sum('denda');
        $bukuTerlambat = ReportsModel::where('status', 'terlambat')->count();

        // grafik peminjaman dan denda bulanan
        $peminjamanBulanan = ReportsModel::selectRaw('MONTH(tanggal_pinjam) as bulan, SUM(total_pinjam) as total')
            ->whereYear('tanggal_pinjam', date('Y'))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total', 'bulan');

        $dendaBulanan = ReportsModel::selectRaw('MONTH(tanggal_pinjam) as bulan, SUM(denda) as total_denda')
            ->whereYear('tanggal_pinjam', date('Y'))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total_denda', 'bulan');

        // Siapkan array 12 bulan (biar tidak bolong)
        $bulan = [];
        $grafikPeminjaman = [];
        $grafikDenda = [];

        for ($i = 1; $i <= 12; $i++) {
            $bulan[] = date('F', mktime(0, 0, 0, $i, 1));
            $grafikPeminjaman[] = $peminjamanBulanan[$i] ?? 0;
            $grafikDenda[] = $dendaBulanan[$i] ?? 0;
        }

        return view('index', compact(
            'totalAnggota',
            'totalBuku',
            'totalPeminjaman',
            'peminjamanHariIni',
            'totalDenda',
            'bukuTerlambat',
            'bulan',
            'grafikPeminjaman',
            'grafikDenda'
        ));
    }
}
