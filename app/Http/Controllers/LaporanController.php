<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function pendapatan(Request $request)
    {
        $tahun = (int) $request->input(
            'tahun',
            now()->year
        );

        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = now()->year;
        }

        // Data pendapatan setiap bulan.
        $dataBulanan = Pembayaran::query()
            ->selectRaw('MONTH(tanggal_pembayaran) as bulan')
            ->selectRaw('SUM(jumlah_pembayaran) as total')
            ->where('status_pembayaran', 'berhasil')
            ->whereYear('tanggal_pembayaran', $tahun)
            ->groupByRaw('MONTH(tanggal_pembayaran)')
            ->pluck('total', 'bulan');

        $namaBulan = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        // Membuat data grafik Januari sampai Desember.
        $grafikPendapatan = collect(range(1, 12))
            ->map(function ($bulan) use (
                $dataBulanan,
                $namaBulan
            ) {
                return [
                    'bulan' => $namaBulan[$bulan],
                    'total' => (float) (
                        $dataBulanan[$bulan] ?? 0
                    ),
                ];
            });

        // Total pendapatan.
        $totalPendapatan = (float) Pembayaran::where(
            'status_pembayaran',
            'berhasil'
        )
            ->whereYear('tanggal_pembayaran', $tahun)
            ->sum('jumlah_pembayaran');

        // Jumlah transaksi berhasil.
        $jumlahTransaksi = Pembayaran::where(
            'status_pembayaran',
            'berhasil'
        )
            ->whereYear('tanggal_pembayaran', $tahun)
            ->count();

        // Rata-rata pendapatan per transaksi.
        $rataRataPendapatan = $jumlahTransaksi > 0
            ? $totalPendapatan / $jumlahTransaksi
            : 0;

        // Daftar transaksi.
        $pembayarans = Pembayaran::with([
            'pemesanan.customer',
            'pemesanan.kamar'
        ])
            ->where('status_pembayaran', 'berhasil')
            ->whereYear('tanggal_pembayaran', $tahun)
            ->latest('tanggal_pembayaran')
            ->get();

        return view('laporan.pendapatan', compact(
            'tahun',
            'grafikPendapatan',
            'totalPendapatan',
            'jumlahTransaksi',
            'rataRataPendapatan',
            'pembayarans'
        ));
    }
}
