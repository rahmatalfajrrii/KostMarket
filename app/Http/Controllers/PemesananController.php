<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Kamar;
use App\Models\Pemesanan;
use App\Services\KamarStatusService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PemesananController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $query = Pemesanan::with([
            'customer',
            'kamar',
            'kamar.kos'
        ]);

        if ($user->role === 'admin') {

            // Admin melihat seluruh pemesanan
            $pemesanans = $query->latest()->get();
        } elseif ($user->role === 'pemilik') {

            // Pemilik hanya melihat pemesanan kamar di kos miliknya
            $pemesanans = $query
                ->whereHas('kamar.kos', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->latest()
                ->get();
        } elseif ($user->role === 'pelanggan') {

            // Pelanggan hanya melihat pemesanannya sendiri
            $customer = $user->customer;

            if (!$customer) {
                abort(403, 'Profil pelanggan tidak ditemukan.');
            }

            $pemesanans = $query
                ->where('customer_id', $customer->id)
                ->latest()
                ->get();
        } else {

            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return view('pemesanans.index', compact('pemesanans'));
    }

    public function create(Request $request)
    {
        $user = Auth::user();

        // Pemilik tidak membuat pemesanan melalui form ini.
        if ($user->role === 'pemilik') {
            abort(403, 'Pemilik tidak memiliki akses membuat pemesanan.');
        }

        // Perbarui status kamar berdasarkan kondisi pemesanan.
        KamarStatusService::syncAll();

        // Admin dapat melihat semua kamar.
        // Pelanggan hanya dapat melihat kamar yang tersedia.
        $queryKamar = Kamar::with('kos')
            ->orderBy('nomor_kamar');

        if ($user->role === 'pelanggan') {
            $queryKamar->where('status', 'tersedia');
        }

        $kamars = $queryKamar->get();

        // Admin dapat memilih pelanggan.
        if ($user->role === 'admin') {
            $customers = Customer::orderBy('nama_customer')->get();
        } else {
            $customer = $user->customer;

            if (!$customer) {
                abort(403, 'Profil pelanggan tidak ditemukan.');
            }

            $customers = collect([$customer]);
        }

        // Ambil kamar yang dipilih dari katalog.
        $kamarTerpilihId = $request->query('kamar_id');

        // Pastikan kamar tersebut memang tersedia dalam daftar pilihan.
        if (!$kamars->contains('id', (int) $kamarTerpilihId)) {
            $kamarTerpilihId = null;
        }

        return view('pemesanans.create', compact(
            'customers',
            'kamars',
            'kamarTerpilihId'
        ));
    }


    public function store(Request $request)
    {
        $user = Auth::user();

        // Pemilik tidak boleh membuat pemesanan untuk dirinya sendiri.
        if ($user->role === 'pemilik') {
            abort(403, 'Pemilik tidak memiliki akses membuat pemesanan.');
        }

        $data = $request->validate([
            'kamar_id' => 'required|exists:kamars,id',
            'tanggal_masuk' => 'required|date|after_or_equal:today',
            'tanggal_keluar' => 'required|date|after:tanggal_masuk',
            'catatan' => 'nullable|string|max:1000',
        ]);

        // Admin boleh menentukan pelanggan.
        if ($user->role === 'admin') {
            $request->validate([
                'customer_id' => 'required|exists:customers,id',
            ]);

            $customerId = $request->customer_id;
        } elseif ($user->role === 'pelanggan') {

            // Pelanggan otomatis menggunakan profil akunnya sendiri.
            $customer = $user->customer;

            if (!$customer) {
                abort(403, 'Profil pelanggan tidak ditemukan.');
            }

            $customerId = $customer->id;
        } else {
            abort(403, 'Anda tidak memiliki akses.');
        }

        DB::transaction(function () use ($data, $customerId) {

            // Mengunci kamar selama proses pemesanan.
            $kamar = Kamar::whereKey($data['kamar_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Memeriksa bentrok tanggal pemesanan.
            // Kamar boleh dipesan untuk tanggal mendatang
            // selama tidak ada pemesanan aktif pada rentang tanggal tersebut.
            $this->ensureRoomAvailable($data);

            $masuk = Carbon::parse($data['tanggal_masuk'])->startOfDay();
            $keluar = Carbon::parse($data['tanggal_keluar'])->startOfDay();

            $jumlahHari = (int) $masuk->diffInDays($keluar);

            $harga = (float) $kamar->harga;
            $tipeSewa = $kamar->tipe_sewa;

            $totalHarga = 0;
            $jumlahPeriode = 0;

            if ($tipeSewa === 'harian') {

                // Tarif harian: harga dikali jumlah hari.
                $jumlahPeriode = $jumlahHari;
                $totalHarga = $harga * $jumlahHari;

                $hargaPerHari = $harga;
            } elseif ($tipeSewa === 'bulanan') {

                // Menghitung jumlah bulan penuh.
                $cursor = $masuk->copy();
                $bulanPenuh = 0;

                while (true) {

                    $berikutnya = $cursor->copy()->addMonthNoOverflow();

                    if ($berikutnya->greaterThan($keluar)) {
                        break;
                    }

                    $cursor = $berikutnya;
                    $bulanPenuh++;
                }

                // Menghitung sisa hari setelah bulan penuh.
                $hariSisa = (int) $cursor->diffInDays($keluar);

                // Satu bulan penuh dikenakan harga bulanan.
                $totalHarga = $bulanPenuh * $harga;

                // Sisa hari dihitung secara proporsional.
                if ($hariSisa > 0) {

                    $jumlahHariDalamBulan = $cursor->daysInMonth;

                    $biayaSisa = (
                        $hariSisa / $jumlahHariDalamBulan
                    ) * $harga;

                    $totalHarga += $biayaSisa;
                }

                $jumlahPeriode = $bulanPenuh;

                // Menyimpan rata-rata harga per hari
                // untuk kompatibilitas dengan kolom lama.
                $hargaPerHari = $totalHarga / $jumlahHari;
            } else {
                throw ValidationException::withMessages([
                    'kamar_id' => 'Jenis tarif kamar tidak valid.'
                ]);
            }

            $totalHarga = round($totalHarga, 2);
            $hargaPerHari = round($hargaPerHari, 2);

            // Membuat pemesanan baru.
            $pemesanan = Pemesanan::create([
                'customer_id' => $customerId,
                'kamar_id' => $kamar->id,

                'tanggal_pemesanan' => now()->toDateString(),
                'tanggal_masuk' => $data['tanggal_masuk'],
                'tanggal_keluar' => $data['tanggal_keluar'],

                // Kolom lama tetap digunakan.
                'jumlah_malam' => $jumlahHari,
                'harga_per_malam' => $hargaPerHari,

                // Kolom baru.
                'tipe_sewa' => $tipeSewa,
                'jumlah_periode' => $jumlahPeriode,

                'total_harga' => $totalHarga,

                // Menunggu persetujuan pemilik.
                'status' => 'menunggu',

                'catatan' => $data['catatan'] ?? null,
            ]);

            KamarStatusService::sync((int) $pemesanan->kamar_id);
        });

        return redirect()
            ->route('pemesanans.index')
            ->with('success', 'Pemesanan berhasil dibuat dan menunggu konfirmasi pemilik.');
    }


    public function konfirmasi(Pemesanan $pemesanan)
    {
        $user = Auth::user();

        // Pastikan pesanan berasal dari kos milik pemilik yang login.
        $pemesanan = Pemesanan::whereKey($pemesanan->id)
            ->whereHas('kamar.kos', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->firstOrFail();

        DB::transaction(function () use ($pemesanan) {
            $pesanan = Pemesanan::whereKey($pemesanan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pesanan->status !== 'menunggu') {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan ini sudah diproses dan tidak dapat dikonfirmasi kembali.',
                ]);
            }

            // Kunci kamar agar pemeriksaan ketersediaan lebih aman.
            Kamar::whereKey($pesanan->kamar_id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureRoomAvailable([
                'kamar_id' => $pesanan->kamar_id,
                'tanggal_masuk' => $pesanan->tanggal_masuk,
                'tanggal_keluar' => $pesanan->tanggal_keluar,
            ], $pesanan->id);

            $pesanan->update([
                'status' => 'dikonfirmasi',
            ]);
        });

        KamarStatusService::sync($pemesanan->kamar_id);

        return redirect()->back()->with(
            'success',
            'Pesanan berhasil dikonfirmasi.'
        );
    }


    public function tolak(Pemesanan $pemesanan)
    {
        $user = Auth::user();

        // Pastikan pesanan berasal dari kos milik pemilik yang login.
        $pemesanan = Pemesanan::whereKey($pemesanan->id)
            ->whereHas('kamar.kos', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->firstOrFail();

        DB::transaction(function () use ($pemesanan) {
            $pesanan = Pemesanan::whereKey($pemesanan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pesanan->status !== 'menunggu') {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan ini sudah diproses dan tidak dapat ditolak kembali.',
                ]);
            }

            $pesanan->update([
                'status' => 'dibatalkan',
            ]);
        });

        KamarStatusService::sync($pemesanan->kamar_id);

        return redirect()->back()->with(
            'success',
            'Pesanan berhasil ditolak.'
        );
    }



    public function show(Pemesanan $pemesanan)
    {
        $user = Auth::user();

        if ($user->role === 'pelanggan') {
            $customer = $user->customer;

            if (!$customer || $pemesanan->customer_id !== $customer->id) {
                abort(403, 'Anda tidak memiliki akses ke pemesanan ini.');
            }
        } elseif ($user->role === 'pemilik') {

            $milikPemilik = $pemesanan->kamar()
                ->whereHas('kos', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->exists();

            if (!$milikPemilik) {
                abort(403, 'Pemesanan ini bukan milik kos Anda.');
            }
        } elseif ($user->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses.');
        }

        $pemesanan->load([
            'customer',
            'kamar',
            'pembayarans'
        ]);

        return view('pemesanans.show', compact('pemesanan'));
    }



    public function edit(Pemesanan $pemesanan)
    {
        $user = Auth::user();

        if ($user->role === 'pelanggan') {
            abort(403, 'Pelanggan tidak memiliki akses mengedit pemesanan.');
        } elseif ($user->role === 'pemilik') {

            $milikPemilik = $pemesanan->kamar()
                ->whereHas('kos', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                })
                ->exists();

            if (!$milikPemilik) {
                abort(403, 'Pemesanan ini bukan milik kos Anda.');
            }
        } elseif ($user->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses.');
        }

        $pemesanan->load(['customer', 'kamar']);

        if ($user->role === 'admin') {
            $customers = Customer::orderBy('nama_customer')->get();
            $kamars = Kamar::orderBy('nomor_kamar')->get();
        } else {
            $customers = Customer::whereHas('pemesanans', function ($query) use ($pemesanan) {
                $query->where('id', $pemesanan->id);
            })->get();

            $kamars = Kamar::whereHas('kos', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->orderBy('nomor_kamar')->get();
        }

        return view('pemesanans.edit', compact(
            'pemesanan',
            'customers',
            'kamars'
        ));
    }



    public function update(Request $request, Pemesanan $pemesanan)
    {
        $user = Auth::user();

        // Hanya admin yang boleh mengubah data transaksi.
        // Pemilik nantinya menggunakan fitur konfirmasi/penolakan khusus.
        if ($user->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses mengubah pemesanan.');
        }

        $data = $this->validateData($request, true);

        if ($pemesanan->pembayarans()
            ->where('status_pembayaran', 'berhasil')
            ->exists()
        ) {
            throw ValidationException::withMessages([
                'status' => 'Pemesanan tidak dapat diubah karena sudah memiliki pembayaran berhasil.'
            ]);
        }

        $kamarLamaId = (int) $pemesanan->kamar_id;
        $kamarBaruId = (int) $data['kamar_id'];

        DB::transaction(function () use (
            $data,
            $pemesanan,
            $kamarBaruId
        ) {
            $kamar = Kamar::whereKey($kamarBaruId)
                ->lockForUpdate()
                ->firstOrFail();

            $this->ensureRoomAvailable(
                $data,
                $pemesanan->id
            );

            $masuk = Carbon::parse($data['tanggal_masuk'])->startOfDay();
            $keluar = Carbon::parse($data['tanggal_keluar'])->startOfDay();

            $jumlahHari = (int) $masuk->diffInDays($keluar);

            $harga = (float) $kamar->harga;
            $tipeSewa = $kamar->tipe_sewa;

            $totalHarga = 0;
            $jumlahPeriode = 0;

            if ($tipeSewa === 'harian') {
                $jumlahPeriode = $jumlahHari;
                $totalHarga = $harga * $jumlahHari;
                $hargaPerHari = $harga;
            } elseif ($tipeSewa === 'bulanan') {
                $cursor = $masuk->copy();
                $bulanPenuh = 0;

                while (true) {
                    $berikutnya = $cursor->copy()->addMonthNoOverflow();

                    if ($berikutnya->greaterThan($keluar)) {
                        break;
                    }

                    $cursor = $berikutnya;
                    $bulanPenuh++;
                }

                $hariSisa = (int) $cursor->diffInDays($keluar);

                $totalHarga = $bulanPenuh * $harga;

                if ($hariSisa > 0) {
                    $jumlahHariDalamBulan = $cursor->daysInMonth;

                    $totalHarga += (
                        $hariSisa / $jumlahHariDalamBulan
                    ) * $harga;
                }

                $jumlahPeriode = $bulanPenuh;
                $hargaPerHari = $totalHarga / $jumlahHari;
            } else {
                throw ValidationException::withMessages([
                    'kamar_id' => 'Jenis tarif kamar tidak valid.'
                ]);
            }

            $pemesanan->update([
                'customer_id' => $data['customer_id'],
                'kamar_id' => $kamarBaruId,

                'tanggal_masuk' => $data['tanggal_masuk'],
                'tanggal_keluar' => $data['tanggal_keluar'],

                'jumlah_malam' => $jumlahHari,
                'harga_per_malam' => round($hargaPerHari, 2),

                'tipe_sewa' => $tipeSewa,
                'jumlah_periode' => $jumlahPeriode,

                'total_harga' => round($totalHarga, 2),

                'status' => $data['status'] ?? $pemesanan->status,
                'catatan' => $data['catatan'] ?? null,
            ]);
        });

        KamarStatusService::sync($kamarLamaId);
        KamarStatusService::sync($kamarBaruId);

        return redirect()
            ->route('pemesanans.index')
            ->with(
                'success',
                'Pemesanan berhasil diperbarui dan status kamar telah disesuaikan.'
            );
    }



    public function destroy(Pemesanan $pemesanan)
    {
        $user = Auth::user();

        // Hanya admin yang boleh menghapus pemesanan.
        if ($user->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses menghapus pemesanan.');
        }

        // Lindungi transaksi yang sudah memiliki pembayaran.
        if ($pemesanan->pembayarans()->exists()) {
            return back()->with(
                'error',
                'Pemesanan tidak dapat dihapus karena masih memiliki data pembayaran.'
            );
        }

        $kamarId = (int) $pemesanan->kamar_id;

        DB::transaction(function () use ($pemesanan) {
            $pemesanan->delete();
        });

        KamarStatusService::sync($kamarId);

        return redirect()
            ->route('pemesanans.index')
            ->with(
                'success',
                'Pemesanan berhasil dihapus dan status kamar diperbarui.'
            );
    }


    private function validateData(
        Request $request,
        bool $updating = false
    ): array {

        return $request->validate([
            'customer_id' => [
                'required',
                'exists:customers,id'
            ],

            'kamar_id' => [
                'required',
                'exists:kamars,id'
            ],

            'tanggal_masuk' => [
                'required',
                'date',
                'after_or_equal:today'
            ],

            'tanggal_keluar' => [
                'required',
                'date',
                'after:tanggal_masuk'
            ],

            'catatan' => [
                'nullable',
                'string',
                'max:1000'
            ],

            'status' => [
                'sometimes',
                'required',
                'in:menunggu,dikonfirmasi,dibatalkan,selesai'
            ],
        ]);
    }

    private function ensureRoomAvailable(
        array $data,
        ?int $ignoreId = null
    ): void {

        $query = Pemesanan::where(
            'kamar_id',
            $data['kamar_id']
        )
            ->whereIn('status', [
                'menunggu',
                'dikonfirmasi'
            ])
            ->whereDate(
                'tanggal_masuk',
                '<',
                $data['tanggal_keluar']
            )
            ->whereDate(
                'tanggal_keluar',
                '>',
                $data['tanggal_masuk']
            );

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'kamar_id' => 'Kamar sudah dipesan pada tanggal tersebut.'
            ]);
        }
    }
}
