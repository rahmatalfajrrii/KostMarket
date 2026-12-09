<?php

namespace App\Services;

use App\Models\Kamar;
use App\Models\Pemesanan;

class KamarStatusService
{
    /**
     * Memperbarui status seluruh kamar berdasarkan kondisi hari ini.
     */
    public static function syncAll(): void
    {
        Kamar::query()->pluck('id')->each(function ($id) {
            self::sync((int) $id);
        });
    }

    /**
     * Memperbarui status satu kamar berdasarkan kondisi hari ini.
     */
    public static function sync(int $kamarId): void
    {
        $kamar = Kamar::find($kamarId);

        if (!$kamar) {
            return;
        }

        $hariIni = now()->toDateString();

        $sedangDitempati = Pemesanan::where('kamar_id', $kamarId)
            ->where('status', 'dikonfirmasi')
            ->whereDate('tanggal_masuk', '<=', $hariIni)
            ->whereDate('tanggal_keluar', '>', $hariIni)
            ->exists();

        $kamar->update([
            'status' => $sedangDitempati
                ? 'terisi'
                : 'tersedia',
        ]);
    }
}
