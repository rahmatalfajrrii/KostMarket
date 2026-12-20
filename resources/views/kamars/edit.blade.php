@extends('layouts.app')

@section('title', 'Edit Kamar')
@section('page_heading', 'Edit Kamar')

@section('content')

    <div class="km-page-heading">
        <div>
            <h1>Edit Kamar</h1>
            <p>Perbarui informasi kamar KostMarket.</p>
        </div>
    </div>

    <div class="km-form-card">

        <div class="km-form-heading">
            <div class="km-form-icon">🛏️</div>
            <div>
                <h3>Formulir Edit Kamar</h3>
                <p>Silakan periksa dan ubah informasi kamar berikut.</p>
            </div>
        </div>

        <form action="{{ route('kamars.update', $kamar->id) }}" method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')

            {{-- NOMOR KAMAR --}}
            <div class="km-form-group">
                <label>Nomor Kamar</label>
                <input type="text" name="nomor_kamar"
                    value="{{ old('nomor_kamar', $kamar->nomor_kamar) }}"
                    placeholder="Contoh: KM-01" required>

                @error('nomor_kamar')
                    <span class="km-field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- TIPE KAMAR --}}
            <div class="km-form-group">
                <label>Tipe Kamar</label>
                <input type="text" name="tipe_kamar"
                    value="{{ old('tipe_kamar', $kamar->tipe_kamar) }}"
                    placeholder="Contoh: Standar, Deluxe, VIP" required>

                @error('tipe_kamar')
                    <span class="km-field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- HARGA SEWA PER HARI --}}
            <div class="km-form-group">
                <label for="harga_harian">Harga Sewa per Hari (Rp)</label>

                <input type="number"
                    name="harga_harian"
                    id="harga_harian"
                    value="{{ old('harga_harian', $kamar->harga_harian) }}"
                    min="0"
                    placeholder="Contoh: 50000"
                    required>

                @error('harga_harian')
                    <span class="km-field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- HARGA SEWA PER MINGGU --}}
            <div class="km-form-group">
                <label for="harga_mingguan">Harga Sewa per Minggu (Rp)</label>

                <input type="number"
                    name="harga_mingguan"
                    id="harga_mingguan"
                    value="{{ old('harga_mingguan', $kamar->harga_mingguan) }}"
                    min="0"
                    placeholder="Contoh: 250000"
                    required>

                @error('harga_mingguan')
                    <span class="km-field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- HARGA SEWA PER BULAN --}}
            <div class="km-form-group">
                <label for="harga_bulanan">Harga Sewa per Bulan (Rp)</label>

                <input type="number"
                    name="harga_bulanan"
                    id="harga_bulanan"
                    value="{{ old('harga_bulanan', $kamar->harga_bulanan) }}"
                    min="0"
                    placeholder="Contoh: 1200000"
                    required>

                @error('harga_bulanan')
                    <span class="km-field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- STATUS --}}
            <div class="km-form-group">
                <label>Status Kamar</label>

                <select name="status" required>
                    <option value="tersedia" {{ old('status', $kamar->status) == 'tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>

                    <option value="terisi" {{ old('status', $kamar->status) == 'terisi' ? 'selected' : '' }}>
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

                <textarea name="deskripsi"
                    placeholder="Tuliskan deskripsi kamar...">{{ old('deskripsi', $kamar->deskripsi) }}</textarea>

                @error('deskripsi')
                    <span class="km-field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- FASILITAS KAMAR --}}
            @php
                $selectedFasilitas = old('fasilitas', $kamar->fasilitas->pluck('id')->all());
                $selectedFasilitas = array_map('strval', (array) $selectedFasilitas);
            @endphp

            <div class="km-form-group">
                <label>Fasilitas Kamar</label>

                <p class="text-muted">
                    Pilih fasilitas yang tersedia di kamar ini.
                </p>

                <div class="km-fasilitas-list">
                    @forelse ($fasilitas as $item)
                        <label class="km-fasilitas-item" for="fasilitas_{{ $item->id }}">

                            <input type="checkbox"
                                name="fasilitas[]"
                                id="fasilitas_{{ $item->id }}"
                                value="{{ $item->id }}"
                                @checked(in_array((string) $item->id, $selectedFasilitas))>

                            <span>{{ $item->nama_fasilitas }}</span>

                        </label>
                    @empty
                        <p class="text-muted">
                            Belum ada data fasilitas.
                            Tambahkan fasilitas melalui menu Data Fasilitas.
                        </p>
                    @endforelse
                </div>

                @error('fasilitas')
                    <span class="km-field-error">{{ $message }}</span>
                @enderror

                @error('fasilitas.*')
                    <span class="km-field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- TAMBAH FOTO BARU --}}
            <div class="km-form-group">
                <label>Tambah Foto Kamar</label>

                <input type="file"
                    name="fotos[]"
                    accept="image/jpeg,image/png,image/webp"
                    multiple>

                <small>
                    Foto lama tetap tersimpan.
                    Foto yang dipilih akan ditambahkan.
                    Maksimal 5 MB per foto.
                </small>

                @error('fotos')
                    <span class="km-field-error">{{ $message }}</span>
                @enderror

                @error('fotos.*')
                    <span class="km-field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- FOTO YANG SUDAH TERSIMPAN --}}
            <div class="km-form-group">
                <label>Foto Kamar Saat Ini</label>

                <div class="km-existing-photos">

                    @forelse ($kamar->fotos as $foto)
                        <div class="km-existing-photo">

                            <img src="{{ asset('storage/' . $foto->path) }}"
                                alt="Foto {{ $kamar->nomor_kamar }}">

                            <label class="km-delete-photo">
                                <input type="checkbox"
                                    name="hapus_foto[]"
                                    value="{{ $foto->id }}">

                                Hapus foto ini
                            </label>

                        </div>
                    @empty
                        <p class="text-muted">
                            Belum ada foto kamar.
                        </p>
                    @endforelse

                </div>
            </div>

            <div class="km-form-divider"></div>

            {{-- TOMBOL --}}
            <div class="km-form-buttons">
                <button type="submit" class="km-save-btn">
                    Perbarui Kamar
                </button>

                <a href="{{ route('kamars.index') }}" class="km-back-btn">
                    Kembali
                </a>
            </div>

        </form>

    </div>

@endsection

@push('styles')
    <style>
        .km-fasilitas-list {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px 20px;
            margin-top: 12px;
        }

        .km-fasilitas-item {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-start !important;
            flex-direction: row !important;
            gap: 9px;
            width: 100%;
            margin: 0 !important;
            cursor: pointer;
            font-weight: 400 !important;
            line-height: 1.4;
        }

        .km-fasilitas-item input[type="checkbox"] {
            display: inline-block !important;
            position: static !important;
            width: 17px !important;
            height: 17px !important;
            min-width: 17px;
            margin: 0 !important;
            padding: 0;
            flex-shrink: 0;
            cursor: pointer;
        }

        .km-fasilitas-item span {
            display: inline-block;
            margin: 0 !important;
            padding: 0;
            line-height: 1.4;
        }

        @media (max-width: 768px) {
            .km-fasilitas-list {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 480px) {
            .km-fasilitas-list {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush
