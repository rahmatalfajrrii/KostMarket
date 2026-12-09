
@extends('layouts.app')

@section('title', 'Edit Pemesanan')
@section('page_heading', 'Edit Pemesanan')

@section('content')

<div class="km-page-heading">
    <div>
        <h1>Edit Pemesanan</h1>
        <p>Perbarui informasi transaksi pemesanan kamar KostMarket.</p>
    </div>
</div>

<div class="km-form-card">

    <div class="km-form-heading">
        <div class="km-form-icon">📋</div>
        <div>
            <h3>Formulir Edit Pemesanan</h3>
            <p>Periksa dan perbarui informasi pemesanan berikut.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('pemesanans.update', $pemesanan) }}">
        @csrf
        @method('PUT')

        <div class="km-form-group">
            <label for="customer_id">Customer</label>
            <select name="customer_id" id="customer_id" required>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}"
                        @selected(old('customer_id', $pemesanan->customer_id) == $customer->id)>
                        {{ $customer->nama_customer }}
                    </option>
                @endforeach
            </select>

            @error('customer_id')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="kamar_id">Kamar</label>
            <select name="kamar_id" id="kamar_id" required>
                @foreach($kamars as $kamar)
                    <option value="{{ $kamar->id }}"
                        @selected(old('kamar_id', $pemesanan->kamar_id) == $kamar->id)>
                        {{ $kamar->nomor_kamar }} - {{ $kamar->tipe_kamar }}
                        (Rp{{ number_format($kamar->harga, 0, ',', '.') }}/malam)
                    </option>
                @endforeach
            </select>

            @error('kamar_id')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="tanggal_masuk">Tanggal Masuk</label>
            <input
                type="date"
                id="tanggal_masuk"
                name="tanggal_masuk"
                value="{{ old('tanggal_masuk', $pemesanan->tanggal_masuk->format('Y-m-d')) }}"
                min="{{ now()->toDateString() }}"
                required
            >

            @error('tanggal_masuk')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="tanggal_keluar">Tanggal Keluar</label>
            <input
                type="date"
                id="tanggal_keluar"
                name="tanggal_keluar"
                value="{{ old('tanggal_keluar', $pemesanan->tanggal_keluar->format('Y-m-d')) }}"
                required
            >

            @error('tanggal_keluar')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="catatan">Catatan</label>
            <textarea
                id="catatan"
                name="catatan"
                placeholder="Tambahkan catatan pemesanan..."
            >{{ old('catatan', $pemesanan->catatan) }}</textarea>

            @error('catatan')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="status">Status Pemesanan</label>
            <select name="status" id="status" required>
                @foreach([
                    'menunggu' => 'Menunggu',
                    'dikonfirmasi' => 'Dikonfirmasi',
                    'dibatalkan' => 'Dibatalkan',
                    'selesai' => 'Selesai'
                ] as $value => $label)
                    <option value="{{ $value }}"
                        @selected(old('status', $pemesanan->status) == $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            @error('status')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-divider"></div>

        <div class="km-form-buttons">
            <button type="submit" class="km-save-btn">
                Perbarui Pemesanan
            </button>

            <a href="{{ route('pemesanans.index') }}" class="km-back-btn">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection
