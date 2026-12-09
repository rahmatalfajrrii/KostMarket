<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class PembayaranController extends Controller
{
    /**
     * Menampilkan pembayaran sesuai hak akses pengguna.
     */
    public function index()
    {
        $user = Auth::user();

        $query = Pembayaran::with([
            'pemesanan.customer',
            'pemesanan.kamar',
            'verifikator',
        ])->latest();

        if ($user->role === 'pelanggan') {
            $customerId = $user->customer?->id;

            abort_unless($customerId, 403);

            $query->whereHas('pemesanan', function ($q) use ($customerId) {
                $q->where('customer_id', $customerId);
            });
        } elseif ($user->role === 'pemilik') {
            $query->whereHas('pemesanan.kamar.kos', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        } else {
            abort_unless($user->role === 'admin', 403);
        }

        $pembayarans = $query->get();

        return view('pembayarans.index', compact('pembayarans'));
    }

    /**
     * Form pengajuan pembayaran khusus pelanggan.
     */
    public function create()
    {
        abort_unless(Auth::user()->role === 'pelanggan', 403);

        $customerId = Auth::user()->customer?->id;

        abort_unless($customerId, 403);

        $pemesanans = Pemesanan::with(['customer', 'kamar'])
            ->where('customer_id', $customerId)
            ->where('status', 'dikonfirmasi')
            ->latest()
            ->get()
            ->filter(function ($pemesanan) {
                $sudahDibayar = $pemesanan->pembayarans()
                    ->whereIn('status_pembayaran', ['menunggu', 'berhasil'])
                    ->sum('jumlah_pembayaran');

                return $sudahDibayar < $pemesanan->total_harga;
            });

        return view('pembayarans.create', compact('pemesanans'));
    }

    /**
     * Pelanggan mengajukan pembayaran.
     * Status selalu menunggu dan tidak diambil dari input pengguna.
     */
    public function store(Request $request)
    {
        abort_unless(Auth::user()->role === 'pelanggan', 403);

        $customerId = Auth::user()->customer?->id;

        abort_unless($customerId, 403);

        $data = $request->validate([
            'pemesanan_id' => ['required', 'exists:pemesanans,id'],
            'tanggal_pembayaran' => ['required', 'date', 'before_or_equal:today'],
            'jumlah_pembayaran' => ['required', 'numeric', 'gt:0'],
            'metode_pembayaran' => ['required', 'in:transfer,tunai,e-wallet'],
            'bukti_pembayaran' => [
                'required_if:metode_pembayaran,transfer,e-wallet',
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048',
            ],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $buktiPath = null;

        if ($request->hasFile('bukti_pembayaran')) {
            $buktiPath = $request->file('bukti_pembayaran')
                ->store('bukti-pembayaran', 'public');
        }

        try {
            DB::transaction(function () use ($data, $customerId, $buktiPath) {
                $pemesanan = Pemesanan::where('id', $data['pemesanan_id'])
                    ->where('customer_id', $customerId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($pemesanan->status !== 'dikonfirmasi') {
                    throw ValidationException::withMessages([
                        'pemesanan_id' => 'Pembayaran hanya dapat diajukan untuk pemesanan yang sudah dikonfirmasi.',
                    ]);
                }

                $totalPengajuan = $pemesanan->pembayarans()
                    ->whereIn('status_pembayaran', ['menunggu', 'berhasil'])
                    ->sum('jumlah_pembayaran');

                $sisaTagihan = (float) $pemesanan->total_harga
                    - (float) $totalPengajuan;

                if ((float) $data['jumlah_pembayaran'] > $sisaTagihan) {
                    throw ValidationException::withMessages([
                        'jumlah_pembayaran' => 'Jumlah pembayaran melebihi sisa tagihan.',
                    ]);
                }

                Pembayaran::create([
                    'pemesanan_id' => $pemesanan->id,
                    'tanggal_pembayaran' => $data['tanggal_pembayaran'],
                    'jumlah_pembayaran' => $data['jumlah_pembayaran'],
                    'metode_pembayaran' => $data['metode_pembayaran'],
                    'bukti_pembayaran' => $buktiPath,
                    'status_pembayaran' => 'menunggu',
                    'diverifikasi_oleh' => null,
                    'tanggal_verifikasi' => null,
                    'keterangan' => $data['keterangan'] ?? null,
                ]);
            });
        } catch (Throwable $e) {
            if ($buktiPath) {
                Storage::disk('public')->delete($buktiPath);
            }

            throw $e;
        }

        return redirect()
            ->route('pembayarans.index')
            ->with('success', 'Pengajuan pembayaran berhasil dikirim dan menunggu verifikasi admin.');
    }

    /**
     * Detail pembayaran.
     */
    public function show(Pembayaran $pembayaran)
    {
        $this->authorizePembayaran($pembayaran);

        $pembayaran->load([
            'pemesanan.customer',
            'pemesanan.kamar',
            'pemesanan.pembayarans',
            'verifikator',
        ]);

        return view('pembayarans.show', compact('pembayaran'));
    }

    /**
     * Verifikasi pembayaran hanya oleh admin.
     */
    public function verifikasi(Request $request, Pembayaran $pembayaran)
    {
        abort_unless(Auth::user()->role === 'admin', 403);

        $data = $request->validate([
            'status_pembayaran' => ['required', 'in:berhasil,gagal'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($pembayaran, $data) {
            $pembayaran = Pembayaran::whereKey($pembayaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pembayaran->status_pembayaran !== 'menunggu') {
                throw ValidationException::withMessages([
                    'status_pembayaran' => 'Pembayaran ini sudah diverifikasi sebelumnya.',
                ]);
            }

            if ($data['status_pembayaran'] === 'berhasil') {
                $pemesanan = Pemesanan::whereKey($pembayaran->pemesanan_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $totalBerhasil = $pemesanan->pembayarans()
                    ->where('status_pembayaran', 'berhasil')
                    ->where('id', '!=', $pembayaran->id)
                    ->sum('jumlah_pembayaran');

                if (
                    (float) $totalBerhasil + (float) $pembayaran->jumlah_pembayaran
                    > (float) $pemesanan->total_harga
                ) {
                    throw ValidationException::withMessages([
                        'status_pembayaran' => 'Pembayaran tidak dapat disetujui karena melebihi sisa tagihan.',
                    ]);
                }
            }

            $pembayaran->update([
                'status_pembayaran' => $data['status_pembayaran'],
                'diverifikasi_oleh' => Auth::id(),
                'tanggal_verifikasi' => now(),
                'keterangan' => $data['keterangan'] ?? $pembayaran->keterangan,
            ]);
        });

        return redirect()
            ->route('pembayarans.index')
            ->with('success', 'Pembayaran berhasil diverifikasi.');
    }

    /**
     * Pembayaran tidak boleh diedit melalui form CRUD umum.
     */
    public function edit(Pembayaran $pembayaran)
    {
        abort(403, 'Pembayaran tidak dapat diedit melalui halaman ini.');
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        abort(403, 'Pembayaran tidak dapat diedit melalui halaman ini.');
    }

    /**
     * Pembayaran tidak boleh dihapus melalui form CRUD umum.
     */
    public function destroy(Pembayaran $pembayaran)
    {
        abort(403, 'Pembayaran tidak dapat dihapus melalui halaman ini.');
    }

    /**
     * Memastikan pengguna hanya melihat pembayaran yang berhak diakses.
     */
    private function authorizePembayaran(Pembayaran $pembayaran): void
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return;
        }

        if ($user->role === 'pelanggan') {
            $customerId = $user->customer?->id;

            abort_unless(
                $customerId &&
                    $pembayaran->pemesanan()->where('customer_id', $customerId)->exists(),
                403
            );

            return;
        }

        if ($user->role === 'pemilik') {
            $milikPemilik = $pembayaran->pemesanan()
                ->whereHas('kamar.kos', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->exists();

            abort_unless($milikPemilik, 403);

            return;
        }

        abort(403);
    }
}
