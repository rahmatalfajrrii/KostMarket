@extends('layouts.app')

@section('title', 'Tambah Fasilitas')
@section('page_heading', 'Tambah Fasilitas')

@section('content')

<div class="km-page-heading">
    <div>
        <h1>Tambah Fasilitas</h1>
        <p>Tambahkan informasi fasilitas baru KostMarket.</p>
    </div>
</div>

<div class="km-form-card">

    <div class="km-form-heading">
        <div class="km-form-icon">✨</div>
        <div>
            <h3>Formulir Fasilitas Baru</h3>
            <p>Lengkapi informasi fasilitas berikut dengan benar.</p>
        </div>
    </div>

    <form action="{{ route('fasilitas.store') }}" method="POST">
        @csrf

        <div class="km-form-group">
            <label>Nama Fasilitas</label>
            <input
                type="text"
                name="nama_fasilitas"
                value="{{ old('nama_fasilitas') }}"
                placeholder="Contoh: WiFi, Parkir, Kamar Mandi"
                required
            >
            @error('nama_fasilitas')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label>Deskripsi</label>
            <textarea
                name="deskripsi"
                placeholder="Tuliskan deskripsi fasilitas..."
            >{{ old('deskripsi') }}</textarea>
            @error('deskripsi')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label>Lokasi</label>
            <input
                type="text"
                name="lokasi"
                value="{{ old('lokasi') }}"
                placeholder="Contoh: Lantai 1, Area Belakang"
            >
            @error('lokasi')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label>Kondisi Fasilitas</label>
            <select name="kondisi" required>
                <option value="baik"
                    {{ old('kondisi', 'baik') == 'baik' ? 'selected' : '' }}>
                    Baik
                </option>

                <option value="perlu perbaikan"
                    {{ old('kondisi') == 'perlu perbaikan' ? 'selected' : '' }}>
                    Perlu Perbaikan
                </option>

                <option value="rusak"
                    {{ old('kondisi') == 'rusak' ? 'selected' : '' }}>
                    Rusak
                </option>
            </select>
            @error('kondisi')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-divider"></div>

        <div class="km-form-buttons">
            <button type="submit" class="km-save-btn">
                Simpan Fasilitas
            </button>

            <a href="{{ route('fasilitas.index') }}" class="km-back-btn">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection
