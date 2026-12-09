@extends('layouts.app')

@section('title', 'Tambah Kamar')
@section('page_heading', 'Tambah Kamar')

@section('content')

    <div class="km-page-heading">
        <div>
            <h1>Tambah Kamar</h1>
            <p>Tambahkan informasi kamar baru ke KostMarket.</p>
        </div>
    </div>

    <div class="km-form-card">

        <div class="km-form-heading">
            <div class="km-form-icon">
                <x-icon name="home" size="26" />
            </div>
            <div>
                <h3>Formulir Kamar Baru</h3>
                <p>Lengkapi informasi kamar berikut dengan benar.</p>
            </div>
        </div>

        <form action="{{ route('kamars.store') }}" method="POST" enctype="multipart/form-data">

            @csrf

            {{-- PILIH KOS --}}
            <div class="km-form-group">
                <label>Pilih Kos</label>

                <select name="kos_id" required>
                    <option value="">-- Pilih Kos --</option>

                    @foreach ($kos as $item)
                        <option value="{{ $item->id }}" {{ old('kos_id', $kosTerpilihId ?? '') == $item->id ? 'selected' : '' }}>
                            {{ $item->nama_kos }}
                        </option>
                    @endforeach
                </select>

                @error('kos_id')
                    <span class="km-field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- NOMOR KAMAR --}}
            <div class="km-form-group">
                <label>Nomor Kamar</label>
                <input type="text" name="nomor_kamar" value="{{ old('nomor_kamar') }}" placeholder="Contoh: KM-03"
                    required>

                @error('nomor_kamar')
                    <span class="km-field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- TIPE KAMAR --}}
            <div class="km-form-group">
                <label>Tipe Kamar</label>
                <input type="text" name="tipe_kamar" value="{{ old('tipe_kamar') }}"
                    placeholder="Contoh: Standar, Deluxe, VIP" required>

                @error('tipe_kamar')
                    <span class="km-field-error">{{ $message }}</span>
                @enderror
            </div>


            <div class="km-form-group">
                <label for="tipe_sewa">Jenis Tarif Sewa</label>

                <select name="tipe_sewa" id="tipe_sewa" required>
                    <option value="">-- Pilih Jenis Tarif --</option>

                    <option value="harian" {{ old('tipe_sewa', 'harian') == 'harian' ? 'selected' : '' }}>
                        Harian
                    </option>

                    <option value="bulanan" {{ old('tipe_sewa') == 'bulanan' ? 'selected' : '' }}>
                        Bulanan
                    </option>
                </select>

                @error('tipe_sewa')
                    <span class="km-field-error">{{ $message }}</span>
                @enderror
            </div>


            {{-- HARGA --}}

            <div class="km-form-group">
                <label for="harga" id="label-harga">
                    Harga Kamar (Rp / hari)
                </label>

                <input type="number" name="harga" id="harga" value="{{ old('harga') }}" min="0"
                    placeholder="Contoh: 50000" required>

                @error('harga')
                    <span class="km-field-error">{{ $message }}</span>
                @enderror
            </div>


            {{-- STATUS --}}
            <div class="km-form-group">
                <label>Status Kamar</label>
                <select name="status" required>
                    <option value="">-- Pilih Status --</option>

                    <option value="tersedia" {{ old('status') == 'tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>

                    <option value="terisi" {{ old('status') == 'terisi' ? 'selected' : '' }}>
                        Terisi
                    </option>
                </select>

                @error('status')
                    <span class="km-field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- DESKRIPSI --}}
            <div class="km-form-group">
                <label>Deskripsi Kamar</label>
                <textarea name="deskripsi" placeholder="Tuliskan deskripsi kamar...">{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <span class="km-field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- FASILITAS --}}
            <div class="km-form-group">
                <label>Fasilitas Kamar</label>
                <p>Pilih fasilitas yang tersedia di kamar ini.</p>

                <div class="km-facility-list">
                    @forelse($fasilitas as $item)
                        <label class="km-facility-option">
                            <input type="checkbox" name="fasilitas[]" value="{{ $item->id }}"
                                {{ in_array($item->id, old('fasilitas', [])) ? 'checked' : '' }}>

                            <span>{{ $item->nama_fasilitas }}</span>
                        </label>
                    @empty
                        <p>Belum ada data fasilitas.</p>
                    @endforelse
                </div>

                @error('fasilitas')
                    <span class="km-field-error">{{ $message }}</span>
                @enderror

                @error('fasilitas.*')
                    <span class="km-field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- FOTO KAMAR --}}
            <div class="km-form-group">
                <label>Foto Kamar</label>

                <input type="file" name="fotos[]" accept="image/jpeg,image/png,image/webp" multiple>

                <small>
                    Pilih beberapa foto sekaligus. Format JPG, PNG, atau WEBP,
                    maksimal 5 MB per foto.
                </small>

                @error('fotos')
                    <span class="km-field-error">{{ $message }}</span>
                @enderror

                @error('fotos.*')
                    <span class="km-field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="km-form-divider"></div>

            {{-- TOMBOL --}}
            <div class="km-form-buttons">
                <button type="submit" class="km-save-btn">
                    Simpan Kamar
                </button>

                <a href="{{ route('kamars.index') }}" class="km-back-btn">
                    Kembali
                </a>
            </div>

        </form>

    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tipeSewa = document.getElementById('tipe_sewa');
            const labelHarga = document.getElementById('label-harga');
            const inputHarga = document.getElementById('harga');

            function updateLabelHarga() {
                if (tipeSewa.value === 'bulanan') {
                    labelHarga.textContent = 'Harga Kamar (Rp / bulan)';
                    inputHarga.placeholder = 'Contoh: 1200000';
                } else {
                    labelHarga.textContent = 'Harga Kamar (Rp / hari)';
                    inputHarga.placeholder = 'Contoh: 50000';
                }
            }

            tipeSewa.addEventListener('change', updateLabelHarga);

            updateLabelHarga();
        });
    </script>
@endsection
