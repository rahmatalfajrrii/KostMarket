@extends('layouts.app')

@section('title', 'Tambah Kos')
@section('page_heading', 'Tambah Kos')

@section('content')

<div class="km-page-heading">
    <div>
        <h1>Tambah Kos</h1>
        <p>Daftarkan properti kos baru ke KostMarket.</p>
    </div>
    <a href="{{ route('kos.index') }}" class="btn">Kembali</a>
</div>

<div class="km-form-card">

    <div class="km-form-heading">
        <div>
            <h3>Informasi Kos</h3>
            <p>Lengkapi informasi properti kos Anda.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Periksa kembali data yang dimasukkan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('kos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="nama_kos">Nama Kos <span>*</span></label>
            <input type="text" id="nama_kos" name="nama_kos"
                value="{{ old('nama_kos') }}"
                placeholder="Contoh: Kos Melati" required>
        </div>

        <div class="form-group">
            <label for="alamat">Alamat Kos</label>
            <textarea id="alamat" name="alamat" rows="3"
                placeholder="Masukkan alamat lengkap kos">{{ old('alamat') }}</textarea>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi Kos</label>
            <textarea id="deskripsi" name="deskripsi" rows="4"
                placeholder="Jelaskan fasilitas dan informasi kos">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="form-group">
            <label for="foto">Foto Kos</label>
            <input type="file" id="foto" name="foto"
                accept="image/jpeg,image/png,image/webp">
            <small>Foto bangunan atau interior kos. Maksimal 2 MB.</small>
        </div>

        <div class="form-group">
            <label for="logo_kos">Logo Kos</label>
            <input type="file" id="logo_kos" name="logo_kos"
                accept="image/jpeg,image/png,image/webp">
            <small>Logo khusus identitas kos. Maksimal 2 MB.</small>
        </div>

        <div class="km-form-actions">
            <a href="{{ route('kos.index') }}" class="btn">Batal</a>
            <button type="submit" class="btn">Simpan Kos</button>
        </div>

    </form>
</div>

@endsection
