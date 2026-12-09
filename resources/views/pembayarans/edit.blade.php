
@extends('layouts.app')

@section('title', 'Edit Pembayaran')
@section('page_heading', 'Edit Pembayaran')

@section('content')

<div class="km-page-heading">
    <div>
        <h1>Edit Pembayaran</h1>
        <p>Perbarui informasi transaksi pembayaran KostMarket.</p>
    </div>
</div>

<div class="km-form-card">

    <div class="km-form-heading">
        <div class="km-form-icon">💰</div>
        <div>
            <h3>Formulir Edit Pembayaran</h3>
            <p>Periksa dan perbarui informasi pembayaran berikut.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('pembayarans.update', $pembayaran) }}">
        @csrf
        @method('PUT')

        <div class="km-form-group">
            <label for="pemesanan_id">Transaksi Pemesanan</label>

            <select name="pemesanan_id" id="pemesanan_id" required>
                @foreach($pemesanans as $item)
                    <option value="{{ $item->id }}"
                        @selected(old('pemesanan_id', $pembayaran->pemesanan_id) == $item->id)>
                        #{{ $item->id }} -
                        {{ $item->customer->nama_customer }} -
                        Kamar {{ $item->kamar->nomor_kamar }}
                        (Rp{{ number_format($item->total_harga, 0, ',', '.') }})
                    </option>
                @endforeach
            </select>

            @error('pemesanan_id')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="tanggal_pembayaran">Tanggal Pembayaran</label>

            <input
                type="date"
                name="tanggal_pembayaran"
                id="tanggal_pembayaran"
                value="{{ old('tanggal_pembayaran', $pembayaran->tanggal_pembayaran->format('Y-m-d')) }}"
                required
            >

            @error('tanggal_pembayaran')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="jumlah_pembayaran">Jumlah Pembayaran (Rp)</label>

            <input
                type="number"
                name="jumlah_pembayaran"
                id="jumlah_pembayaran"
                min="1"
                step="0.01"
                value="{{ old('jumlah_pembayaran', $pembayaran->jumlah_pembayaran) }}"
                placeholder="Masukkan jumlah pembayaran"
                required
            >

            @error('jumlah_pembayaran')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="metode_pembayaran">Metode Pembayaran</label>

            <select name="metode_pembayaran" id="metode_pembayaran" required>
                <option value="transfer"
                    @selected(old('metode_pembayaran', $pembayaran->metode_pembayaran) == 'transfer')>
                    Transfer
                </option>

                <option value="tunai"
                    @selected(old('metode_pembayaran', $pembayaran->metode_pembayaran) == 'tunai')>
                    Tunai
                </option>

                <option value="e-wallet"
                    @selected(old('metode_pembayaran', $pembayaran->metode_pembayaran) == 'e-wallet')>
                    E-Wallet
                </option>
            </select>

            @error('metode_pembayaran')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="status_pembayaran">Status Pembayaran</label>

            <select name="status_pembayaran" id="status_pembayaran" required>
                <option value="menunggu"
                    @selected(old('status_pembayaran', $pembayaran->status_pembayaran) == 'menunggu')>
                    Menunggu
                </option>

                <option value="berhasil"
                    @selected(old('status_pembayaran', $pembayaran->status_pembayaran) == 'berhasil')>
                    Berhasil
                </option>

                <option value="gagal"
                    @selected(old('status_pembayaran', $pembayaran->status_pembayaran) == 'gagal')>
                    Gagal
                </option>
            </select>

            @error('status_pembayaran')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="keterangan">Keterangan</label>

            <textarea
                name="keterangan"
                id="keterangan"
                placeholder="Tambahkan keterangan pembayaran..."
            >{{ old('keterangan', $pembayaran->keterangan) }}</textarea>

            @error('keterangan')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-divider"></div>

        <div class="km-form-buttons">
            <button type="submit" class="km-save-btn">
                Perbarui Pembayaran
            </button>

            <a href="{{ route('pembayarans.index') }}" class="km-back-btn">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection
