@extends('layouts.app')

@section('title', 'Edit Kos')
@section('page_heading', 'Edit Kos')

@section('content')

<div class="km-page-heading">
    <div>
        <h1>Edit Kos</h1>
        <p>Perbarui informasi properti kos Anda.</p>
    </div>
    <a href="{{ route('kos.index') }}" class="btn">Kembali</a>
</div>

<div class="km-form-card">

    <div class="km-form-heading">
        <div>
            <h3>Informasi Kos</h3>
            <p>Ubah informasi kos sesuai kebutuhan.</p>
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

    <form action="{{ route('kos.update', $kos->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="nama_kos">Nama Kos <span>*</span></label>
            <input type="text" id="nama_kos" name="nama_kos"
                value="{{ old('nama_kos', $kos->nama_kos) }}" required>
        </div>

        <div class="form-group">
            <label for="alamat">Alamat Kos</label>
            <textarea id="alamat" name="alamat" rows="3">{{ old('alamat', $kos->alamat) }}</textarea>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi Kos</label>
            <textarea id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $kos->deskripsi) }}</textarea>
        </div>

        <div class="form-group">
            <label>Foto Kos Saat Ini</label>

            @if ($kos->foto)
                <div style="margin-bottom:15px;">
                    <img src="{{ asset('storage/' . $kos->foto) }}"
                        alt="Foto {{ $kos->nama_kos }}"
                        style="width:220px;height:150px;object-fit:cover;border-radius:10px;">
                </div>
            @else
                <p>Belum ada foto kos.</p>
            @endif
        </div>

        <div class="form-group">
            <label for="foto">Ganti Foto Kos</label>
            <input type="file" id="foto" name="foto"
                accept="image/jpeg,image/png,image/webp">
            <small>Kosongkan jika tidak ingin mengganti foto.</small>
        </div>

        <div class="form-group">
            <label>Logo Kos Saat Ini</label>

            @if ($kos->logo_kos)
                <div style="margin-bottom:15px;">
                    <img src="{{ asset('storage/' . $kos->logo_kos) }}"
                        alt="Logo {{ $kos->nama_kos }}"
                        style="width:110px;height:110px;object-fit:contain;border-radius:10px;background:#f8f1e6;padding:8px;">
                </div>
            @else
                <p>Belum ada logo kos.</p>
            @endif
        </div>

        <div class="form-group">
            <label for="logo_kos">Ganti Logo Kos</label>
            <input type="file" id="logo_kos" name="logo_kos"
                accept="image/jpeg,image/png,image/webp">
            <small>Kosongkan jika tidak ingin mengganti logo.</small>
        </div>

        <div class="km-form-actions">
            <a href="{{ route('kos.index') }}" class="btn">Batal</a>
            <button type="submit" class="btn">Simpan Perubahan</button>
        </div>

    </form>
</div>

@endsection
