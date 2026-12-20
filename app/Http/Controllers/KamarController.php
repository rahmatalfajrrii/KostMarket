<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Fasilitas;
use App\Services\KamarStatusService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Kos;
use Illuminate\Support\Facades\Auth;

class KamarController extends Controller
{
    // Menampilkan semua data kamar

    public function index()
    {
        KamarStatusService::syncAll();

        $user = Auth::user();

        $query = Kamar::with(['fotos', 'fasilitas', 'kos']);

        // Admin dapat melihat seluruh kamar
        if ($user->role === 'admin') {
            $kamars = $query->latest()->get();
        }
        // Pemilik hanya melihat kamar dari kos miliknya
        elseif ($user->role === 'pemilik') {
            $kamars = $query
                ->whereHas('kos', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })
                ->latest()
                ->get();
        } else {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return view('kamars.index', compact('kamars'));
    }


    // Menampilkan katalog kamar beserta foto dan fasilitas

    public function katalog(Request $request)
    {
        KamarStatusService::syncAll();

        $kos = Kos::with('kamars')
            ->orderBy('nama_kos')
            ->get();

        $kamars = collect();

        if ($request->filled('kos_id')) {
            $kosTerpilih = $kos->firstWhere('id', $request->kos_id);

            if ($kosTerpilih) {
                $queryKamar = Kamar::with(['fotos', 'fasilitas', 'kos'])
                    ->where('kos_id', $kosTerpilih->id);

                if (Auth::user()->role === 'pelanggan') {
                    $queryKamar->where('status', 'tersedia');
                }

                $kamars = $queryKamar->latest()->get();
            }
        }

        return view('kamars.katalog', compact('kamars', 'kos'));
    }


    // Menampilkan form tambah kamar
    public function create(Request $request)
    {
        $user = Auth::user();

        // Admin dapat memilih semua kos
        if ($user->role === 'admin') {
            $kos = Kos::orderBy('nama_kos')->get();
        } else {
            // Pemilik hanya dapat memilih kos miliknya sendiri
            $kos = Kos::where('user_id', $user->id)
                ->orderBy('nama_kos')
                ->get();
        }

        if ($kos->isEmpty()) {
            return redirect()->route('kos.create')
                ->with('error', 'Tambahkan data kos terlebih dahulu sebelum menambahkan kamar.');
        }

        $kosTerpilihId = $request->query('kos_id');
        if ($user->role === 'pemilik' && $kosTerpilihId) {
            abort_unless($kos->contains('id', (int) $kosTerpilihId), 403);
        }

        $fasilitas = Fasilitas::orderBy('nama_fasilitas')->get();

        return view('kamars.create', compact('fasilitas', 'kos', 'kosTerpilihId'));
    }

    // Menyimpan data kamar

    public function store(Request $request)
    {
        $user = Auth::user();

        // Hanya admin dan pemilik yang boleh menambahkan kamar
        if (!in_array($user->role, ['admin', 'pemilik'])) {
            abort(403, 'Anda tidak memiliki akses untuk menambahkan kamar.');
        }

        $validated = $request->validate([
            'kos_id' => 'required|integer|exists:kos,id',

            'nomor_kamar' => 'required|string|max:255|unique:kamars,nomor_kamar',
            'tipe_kamar' => 'required|string|max:255',
            'harga_harian' => 'required|numeric|min:0',
            'harga_mingguan' => 'required|numeric|min:0',
            'harga_bulanan' => 'required|numeric|min:0',
            'status' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',

            'fasilitas' => 'nullable|array',
            'fasilitas.*' => 'integer|exists:fasilitas,id',

            'fotos' => 'nullable|array',
            'fotos.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        // Periksa kepemilikan kos
        if ($user->role === 'admin') {
            $kos = Kos::findOrFail($validated['kos_id']);
        } else {
            $kos = Kos::where('id', $validated['kos_id'])
                ->where('user_id', $user->id)
                ->firstOrFail();
        }

        // Menjaga kompatibilitas dengan kolom harga lama.
        $validated['harga'] = $validated['harga_harian'];
        $validated['tipe_sewa'] = 'harian';
        $pilihanFasilitas = $validated['fasilitas'] ?? [];
        $fotoUploads = $validated['fotos'] ?? [];

        unset(
            $validated['kos_id'],
            $validated['fasilitas'],
            $validated['fotos']
        );

        // Simpan kamar dan hubungkan dengan kos
        $kamar = new Kamar($validated);
        $kamar->kos_id = $kos->id;
        $kamar->save();

        // Menghubungkan fasilitas dengan kamar
        $kamar->fasilitas()->sync($pilihanFasilitas);

        // Menyimpan foto kamar
        foreach ($fotoUploads as $foto) {
            $path = $foto->store('kamar', 'public');

            $kamar->fotos()->create([
                'path' => $path,
            ]);
        }

        return redirect()->route('kamars.index')
            ->with('success', 'Data kamar berhasil ditambahkan.');
    }


    // Menampilkan form edit kamar

    public function edit(Kamar $kamar)
    {
        $user = Auth::user();

        // Pastikan pengguna hanya mengedit kamar yang boleh diakses
        if ($user->role === 'pemilik') {
            abort_unless(
                $kamar->kos()
                    ->where('user_id', $user->id)
                    ->exists(),
                403,
                'Anda tidak memiliki akses untuk mengedit kamar ini.'
            );
        } elseif ($user->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses untuk mengedit kamar.');
        }

        $kamar->load(['fotos', 'fasilitas']);

        $fasilitas = Fasilitas::orderBy('nama_fasilitas')->get();

        return view('kamars.edit', compact('kamar', 'fasilitas'));
    }


    // Memperbarui data kamar

    public function update(Request $request, Kamar $kamar)
    {
        $user = Auth::user();

        // Periksa hak akses pengguna
        if ($user->role === 'pemilik') {
            abort_unless(
                $kamar->kos()
                    ->where('user_id', $user->id)
                    ->exists(),
                403,
                'Anda tidak memiliki akses untuk mengubah kamar ini.'
            );
        } elseif ($user->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses untuk mengubah kamar.');
        }

        $validated = $request->validate([
            'nomor_kamar' => 'required|string|max:255|unique:kamars,nomor_kamar,' . $kamar->id,
            'tipe_kamar' => 'required|string|max:255',
            'harga_harian' => 'required|numeric|min:0',
            'harga_mingguan' => 'required|numeric|min:0',
            'harga_bulanan' => 'required|numeric|min:0',
            'status' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',

            'fasilitas' => 'nullable|array',
            'fasilitas.*' => 'integer|exists:fasilitas,id',

            'fotos' => 'nullable|array',
            'fotos.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',

            'hapus_foto' => 'nullable|array',
            'hapus_foto.*' => 'integer',
        ]);

        // Menjaga kompatibilitas dengan kolom harga lama.
        $validated['harga'] = $validated['harga_harian'];
        $validated['tipe_sewa'] = 'harian';
        $pilihanFasilitas = $validated['fasilitas'] ?? [];
        $fotoUploads = $validated['fotos'] ?? [];
        $hapusFoto = $validated['hapus_foto'] ?? [];

        unset(
            $validated['fasilitas'],
            $validated['fotos'],
            $validated['hapus_foto']
        );

        // Jangan mengubah kos_id saat mengedit kamar
        $kamar->update($validated);

        // Memperbarui fasilitas
        $kamar->fasilitas()->sync($pilihanFasilitas);

        // Menghapus foto yang dipilih
        if (!empty($hapusFoto)) {
            $fotosDihapus = $kamar->fotos()
                ->whereIn('id', $hapusFoto)
                ->get();

            foreach ($fotosDihapus as $foto) {
                Storage::disk('public')->delete($foto->path);
                $foto->delete();
            }
        }

        // Menambahkan foto baru
        foreach ($fotoUploads as $foto) {
            $path = $foto->store('kamar', 'public');

            $kamar->fotos()->create([
                'path' => $path,
            ]);
        }

        return redirect()->route('kamars.index')
            ->with('success', 'Data kamar berhasil diperbarui.');
    }


    // Menghapus data kamar beserta foto fisiknya

    public function destroy(Kamar $kamar)
    {
        $user = Auth::user();

        // Periksa hak akses pengguna
        if ($user->role === 'pemilik') {
            abort_unless(
                $kamar->kos()
                    ->where('user_id', $user->id)
                    ->exists(),
                403,
                'Anda tidak memiliki akses untuk menghapus kamar ini.'
            );
        } elseif ($user->role !== 'admin') {
            abort(403, 'Anda tidak memiliki akses untuk menghapus kamar.');
        }

        // Hapus seluruh file foto kamar
        foreach ($kamar->fotos as $foto) {
            Storage::disk('public')->delete($foto->path);
        }

        // Hapus data kamar
        $kamar->delete();

        return redirect()->route('kamars.index')
            ->with('success', 'Data kamar berhasil dihapus.');
    }
}
