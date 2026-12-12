<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Customer;
use App\Models\Kamar;
use App\Models\Pemesanan;
use App\Models\Pembayaran;
use App\Models\Kos;
use App\Services\KamarStatusService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            return redirect()->intended('/dashboard')
                ->with('success', 'Login berhasil!');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // Menampilkan halaman register
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses register


    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:pemilik,pelanggan',
            'no_hp' => 'required_if:role,pelanggan|nullable|string|max:20',
            'alamat' => 'nullable|string|max:1000',
            'password' => 'required|min:8|confirmed',
        ]);

        DB::transaction(function () use ($validated) {

            // Membuat akun pengguna
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'password' => Hash::make($validated['password']),
            ]);
            
            // Jika mendaftar sebagai pelanggan,
            // buat profil Customer secara otomatis.
            if ($validated['role'] === 'pelanggan') {
                Customer::create([
                    'user_id' => $user->id,
                    'nama_customer' => $validated['name'],
                    'email' => $validated['email'],
                    'no_hp' => $validated['no_hp'],
                    'alamat' => $validated['alamat'] ?? null,
                ]);
            }
        });

        return redirect('/login')
            ->with('success', 'Registrasi berhasil. Silakan login.');
    }



    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')
            ->with('success', 'Berhasil logout.');
    }

    // Halaman dashboard

    
    public function dashboard()
{
    KamarStatusService::syncAll();

    $user = Auth::user();

    $basePemesanan = Pemesanan::query();
    $baseKamar = Kamar::query();
    $basePembayaran = Pembayaran::query();
    // DATA KHUSUS DASHBOARD PEMILIK
    $totalKosSaya = 0;
    $pemesananMasuk = 0;
    $pemesananTerbaru = collect();

    // PEMBATASAN DATA BERDASARKAN ROLE
    if ($user->role === 'pemilik') {

        $basePemesanan->whereHas('kamar.kos', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        });

        $baseKamar->whereHas('kos', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        });

        $basePembayaran->whereHas('pemesanan.kamar.kos', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        });

        $totalCustomer = Customer::whereHas('pemesanans.kamar.kos', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        })->count();
        // Total kos milik pemilik
        $totalKosSaya = Kos::where('user_id', $user->id)->count();

        // Jumlah pemesanan yang masuk dan menunggu konfirmasi
        $pemesananMasuk = (clone $basePemesanan)
            ->where('status', 'menunggu')
            ->count();

        // Lima pemesanan terbaru milik pemilik
        $pemesananTerbaru = (clone $basePemesanan)
            ->with('kamar', 'customer')
            ->latest()
            ->take(5)
            ->get();
    } elseif ($user->role === 'pelanggan') {

        $customerId = $user->customer?->id;

        $basePemesanan->where('customer_id', $customerId);

        $basePembayaran->whereHas('pemesanan', function ($q) use ($customerId) {
            $q->where('customer_id', $customerId);
        });

        $totalCustomer = $customerId ? 1 : 0;

    } else {

        $totalCustomer = Customer::count();
    }

    // DATA KHUSUS DASHBOARD PELANGGAN
    $kamarSaya = null;
    $statusSewa = 'Belum ada penyewaan';
    $sisaTagihan = 0;
    $informasiMasaSewa = null;
    $riwayatPembayaran = collect();

    if ($user->role === 'pelanggan' && $customerId) {

        // Mengambil seluruh pemesanan milik pelanggan
        $pemesananPelanggan = Pemesanan::with([
            'kamar.kos',
            'pembayarans'
        ])
        ->where('customer_id', $customerId)
        ->latest()
        ->get();

        // Mengambil pemesanan yang sudah dikonfirmasi
        $pemesananAktifPelanggan = $pemesananPelanggan
            ->where('status', 'dikonfirmasi')
            ->first();

        // Mengambil kamar yang sedang disewa
        if ($pemesananAktifPelanggan) {
            $kamarSaya = $pemesananAktifPelanggan->kamar;
        }

        // Mengambil status dan informasi masa sewa
        $pemesananTerbaru = $pemesananAktifPelanggan
            ?? $pemesananPelanggan->first();

        if ($pemesananTerbaru) {
            $statusSewa = ucfirst($pemesananTerbaru->status);
            $informasiMasaSewa = $pemesananTerbaru;
        }

        // Menghitung seluruh sisa tagihan yang belum dibayar
        $sisaTagihan = $pemesananPelanggan
            ->where('status', '!=', 'dibatalkan')
            ->sum(function ($pemesanan) {
                $totalDibayar = $pemesanan->pembayarans
                    ->where('status_pembayaran', 'berhasil')
                    ->sum('jumlah_pembayaran');

                return max(
                    (float) $pemesanan->total_harga - (float) $totalDibayar,
                    0
                );
            });

        // Mengambil lima riwayat pembayaran terbaru
        $riwayatPembayaran = $pemesananPelanggan
            ->flatMap(function ($pemesanan) {
                return $pemesanan->pembayarans;
            })
            ->sortByDesc('created_at')
            ->take(5)
            ->values();
    }

    // STATISTIK DASHBOARD
    $totalKamar = (clone $baseKamar)->count();

    $pemesananAktif = (clone $basePemesanan)
        ->whereIn('status', ['menunggu', 'dikonfirmasi'])
        ->count();

    // PENDAPATAN KHUSUS PEMILIK KOS
    $pendapatanBulanIni = 0;

    if ($user->role === 'pemilik') {
        $pendapatanBulanIni = (clone $basePembayaran)
            ->where('status_pembayaran', 'berhasil')
            ->whereMonth('tanggal_pembayaran', now()->month)
            ->whereYear('tanggal_pembayaran', now()->year)
            ->sum('jumlah_pembayaran');
    }

    // GRAFIK JUMLAH TRANSAKSI 12 BULAN TERAKHIR
    $awalPeriode = now()->startOfMonth()->subMonths(11);

    $dataTransaksi = (clone $basePemesanan)
        ->whereDate('created_at', '>=', $awalPeriode)
        ->whereDate('created_at', '<=', now())
        ->get(['created_at']);

    $grafikTransaksi = collect();

    for ($i = 0; $i < 12; $i++) {

        $bulan = $awalPeriode->copy()->addMonths($i);

        $total = $dataTransaksi->filter(function ($item) use ($bulan) {
            $tanggal = Carbon::parse($item->created_at);

            return $tanggal->month === $bulan->month
                && $tanggal->year === $bulan->year;
        })->count();

        $grafikTransaksi->push([
            'bulan' => $bulan->format('M'),
            'total' => $total,
        ]);
    }

    // STATUS KAMAR
    $statusKamar = (clone $baseKamar)
        ->selectRaw('status, COUNT(*) as jumlah')
        ->groupBy('status')
        ->get();

    // AKTIVITAS TERBARU
    $aktivitas = collect();

    $queryCustomer = $user->role === 'admin'
        ? Customer::query()
        : Customer::whereHas('pemesanans.kamar.kos', function ($q) use ($user) {
            $q->where('user_id', $user->id);
        });

    foreach ($queryCustomer->latest()->take(4)->get() as $customer) {
        $aktivitas->push([
            'judul' => 'Customer baru',
            'detail' => $customer->nama_customer,
            'status' => 'Baru',
            'tanggal' => $customer->created_at,
        ]);
    }

    foreach (
        (clone $basePemesanan)
            ->with('kamar', 'customer')
            ->latest()
            ->take(4)
            ->get() as $pemesanan
    ) {
        $aktivitas->push([
            'judul' => 'Pemesanan kamar ' . ($pemesanan->kamar->nomor_kamar ?? '-'),
            'detail' => $pemesanan->customer->nama_customer ?? '-',
            'status' => ucfirst($pemesanan->status),
            'tanggal' => $pemesanan->created_at,
        ]);
    }

    foreach (
        (clone $basePembayaran)
            ->with('pemesanan.customer')
            ->latest()
            ->take(4)
            ->get() as $pembayaran
    ) {
        $aktivitas->push([
            'judul' => 'Pembayaran ' . $pembayaran->status_pembayaran,
            'detail' => $pembayaran->pemesanan->customer->nama_customer ?? '-',
            'status' => ucfirst($pembayaran->status_pembayaran),
            'tanggal' => $pembayaran->created_at,
        ]);
    }

    foreach ((clone $baseKamar)->latest()->take(4)->get() as $kamar) {
        $aktivitas->push([
            'judul' => 'Kamar ' . $kamar->nomor_kamar . ' diperbarui',
            'detail' => 'Data kamar',
            'status' => ucfirst($kamar->status),
            'tanggal' => $kamar->updated_at,
        ]);
    }

    $aktivitas = $aktivitas
        ->sortByDesc('tanggal')
        ->take(4)
        ->values();

    return view('dashboard', compact(
    'totalCustomer',
    'totalKamar',
    'pemesananAktif',
    'pendapatanBulanIni',
    'grafikTransaksi',
    'statusKamar',
    'aktivitas',
    'kamarSaya',
    'statusSewa',
    'sisaTagihan',
    'informasiMasaSewa',
    'riwayatPembayaran',
    'totalKosSaya',
    'pemesananMasuk',
    'pemesananTerbaru',
));
}
}