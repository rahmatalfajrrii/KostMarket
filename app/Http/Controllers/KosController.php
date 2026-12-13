<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Services\KamarStatusService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class KosController extends Controller
{

    // Katalog publik: semua pengunjung dapat melihat kos yang memiliki kamar tersedia.
    public function katalog()
    {
        KamarStatusService::syncAll();

        $kos = Kos::with(['user', 'kamars' => function ($query) {
            $query->where('status', 'tersedia')->with(['fotos', 'fasilitas']);
        }])->whereHas('kamars', function ($query) {
            $query->where('status', 'tersedia');
        })->latest()->get();

        return view('kos.katalog', compact('kos'));
    }

    // Detail kos untuk pelanggan memilih kamar.
    public function detailKatalog(Kos $kos)
    {
        KamarStatusService::syncAll();

        $kos->load(['user', 'kamars' => function ($query) {
            $query->where('status', 'tersedia')->with(['fotos', 'fasilitas']);
        }]);

        return view('kos.katalog-detail', compact('kos'));
    }

    // Mengambil kos yang boleh diakses pengguna
    private function kosQuery()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return Kos::with('user', 'kamars');
        }

        return Kos::with('user', 'kamars')
            ->where('user_id', $user->id);
    }

    // Menampilkan daftar kos
    public function index()
    {
        $kos = $this->kosQuery()
            ->latest()
            ->paginate(10);

        return view('kos.index', compact('kos'));
    }

    // Form tambah kos
    public function create()
    {
        return view('kos.create');
    }

    // Menyimpan kos baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kos' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'logo_kos' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        foreach (['foto', 'logo_kos'] as $field) {
            if ($request->hasFile($field)) {
                $validated[$field] = $this->storePublicKosImage($request, $field);
            }
        }

        $validated['user_id'] = Auth::id();

        $kos = Kos::create($validated);

        return redirect()
            ->route('kos.show', $kos->id)
            ->with('success', 'Data kos berhasil ditambahkan.');
    }

    // Melihat detail kos
    public function show(string $id)
    {
        $kos = $this->kosQuery()->findOrFail($id);

        return view('kos.show', compact('kos'));
    }

    // Form edit kos
    public function edit(string $id)
    {
        $kos = $this->kosQuery()->findOrFail($id);

        return view('kos.edit', compact('kos'));
    }

    // Memperbarui data kos
    public function update(Request $request, string $id)
    {
        $kos = $this->kosQuery()->findOrFail($id);

        $validated = $request->validate([
            'nama_kos' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'logo_kos' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        foreach (['foto', 'logo_kos'] as $field) {
            if ($request->hasFile($field)) {
                $this->deletePublicKosImage($kos->{$field});
                $validated[$field] = $this->storePublicKosImage($request, $field);
            }
        }

        $kos->update($validated);

        return redirect()
            ->route('kos.index')
            ->with('success', 'Data kos berhasil diperbarui.');
    }

    // Menghapus kos
    public function destroy(string $id)
    {
        $kos = $this->kosQuery()->findOrFail($id);

        if ($kos->kamars()->exists()) {
            return back()->with(
                'error',
                'Kos tidak dapat dihapus karena masih memiliki kamar.'
            );
        }

        $this->deletePublicKosImage($kos->foto);
        $this->deletePublicKosImage($kos->logo_kos);

        $kos->delete();

        return redirect()
            ->route('kos.index')
            ->with('success', 'Data kos berhasil dihapus.');
    }
    /** Simpan gambar langsung di public/storage agar dapat diakses pada hosting tanpa symlink. */
    private function storePublicKosImage(Request $request, string $field): string
    {
        $directory = public_path('storage/kos');
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $file = $request->file($field);
        $filename = Str::uuid() . '.' . strtolower($file->getClientOriginalExtension());
        $file->move($directory, $filename);

        return 'kos/' . $filename;
    }

    private function deletePublicKosImage(?string $path): void
    {
        if (!$path || !str_starts_with($path, 'kos/')) {
            return;
        }

        $fullPath = public_path('storage/' . $path);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

}
