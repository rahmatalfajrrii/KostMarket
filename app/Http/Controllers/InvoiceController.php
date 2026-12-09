<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function download(Pemesanan $pemesanan)
    {
        $user = Auth::user();

        if ($user->role === 'pelanggan') {
            abort_unless(
                $user->customer && $pemesanan->customer_id === $user->customer->id,
                403
            );
        } elseif ($user->role === 'pemilik') {
            abort_unless(
                $pemesanan->kamar()->whereHas('kos', fn ($q) => $q->where('user_id', $user->id))->exists(),
                403
            );
        } else {
            abort_unless($user->role === 'admin', 403);
        }

        $pemesanan->load([
            'customer',
            'kamar',
            'pembayarans'
        ]);

        $pdf = Pdf::loadView(
            'invoices.pemesanan',
            compact('pemesanan')
        )->setPaper('a4', 'portrait');

        return $pdf->download(
            'invoice-kostmarket-' . $pemesanan->id . '.pdf'
        );
    }
}
