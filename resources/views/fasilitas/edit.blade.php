
@extends('layouts.app')

@section('title', 'Edit Fasilitas')
@section('page_heading', 'Edit Fasilitas')

@section('content')

<div class="km-page-heading">
    <div>
        <h1>Edit Fasilitas</h1>
        <p>Perbarui informasi fasilitas KostMarket.</p>
    </div>
</div>

<div class="km-form-card">

    <div class="km-form-heading">
        <div class="km-form-icon">✨</div>
        <div>
            <h3>Formulir Edit Fasilitas</h3>
            <p>Periksa dan perbarui informasi fasilitas berikut.</p>
        </div>
    </div>

    <form action="{{ route('fasilitas.update', ['fasilita' => $fasilitas->id]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="km-form-group">
            <label>Nama Fasilitas</label>
            <input
                type="text"
                name="nama_fasilitas"
                value="{{ old('nama_fasilitas', $fasilitas->nama_fasilitas) }}"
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
            >{{ old('deskripsi', $fasilitas->deskripsi) }}</textarea>
            @error('deskripsi')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label>Lokasi</label>
            <input
                type="text"
                name="lokasi"
                value="{{ old('lokasi', $fasilitas->lokasi) }}"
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
                    {{ old('kondisi', $fasilitas->kondisi) == 'baik' ? 'selected' : '' }}>
                    Baik
                </option>

                <option value="perlu perbaikan"
                    {{ old('kondisi', $fasilitas->kondisi) == 'perlu perbaikan' ? 'selected' : '' }}>
                    Perlu Perbaikan
                </option>

                <option value="rusak"
                    {{ old('kondisi', $fasilitas->kondisi) == 'rusak' ? 'selected' : '' }}>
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
                Simpan Perubahan
            </button>

            <a href="{{ route('fasilitas.index') }}" class="km-back-btn">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection
