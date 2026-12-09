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
            <input
                type="text"
                id="nama_kos"
                name="nama_kos"
                value="{{ old('nama_kos', $kos->nama_kos) }}"
                placeholder="Masukkan nama kos"
                required
            >
        </div>

        <div class="form-group">
            <label for="alamat">Alamat Kos</label>
            <textarea
                id="alamat"
                name="alamat"
                rows="3"
                placeholder="Masukkan alamat lengkap kos"
            >{{ old('alamat', $kos->alamat) }}</textarea>
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi Kos</label>
            <textarea
                id="deskripsi"
                name="deskripsi"
                rows="4"
                placeholder="Masukkan deskripsi kos"
            >{{ old('deskripsi', $kos->deskripsi) }}</textarea>
        </div>

        <div class="form-group">
            <label>Foto Saat Ini</label>

            @if($kos->foto)
                <div style="margin-bottom:15px;">
                    <img
                        src="{{ asset('storage/' . $kos->foto) }}"
                        alt="{{ $kos->nama_kos }}"
                        style="width:220px; height:150px; object-fit:cover; border-radius:10px;"
                    >
                </div>
            @else
                <p>Belum ada foto kos.</p>
            @endif
        </div>

        <div class="form-group">
            <label for="foto">Ganti Foto Kos</label>
            <input
                type="file"
                id="foto"
                name="foto"
                accept="image/jpeg,image/png,image/webp"
            >
            <small>Kosongkan jika tidak ingin mengganti foto. Maksimal 2 MB.</small>
        </div>

        <div class="km-form-actions">
            <a href="{{ route('kos.index') }}" class="btn">Batal</a>
            <button type="submit" class="btn">Simpan Perubahan</button>
        </div>

    </form>

</div>

@endsection
