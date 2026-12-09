@extends('layouts.app')

@section('title', 'Tambah Pembayaran')
@section('page_heading', 'Tambah Pembayaran')

@section('content')

<div class="km-page-heading">
    <div>
        <h1>Tambah Pembayaran</h1>
        <p>Kirim informasi pembayaran untuk pemesanan kamar KostMarket.</p>
    </div>
</div>

<div class="km-form-card">

    <div class="km-form-heading">
        <div>
            <h3>Formulir Pembayaran</h3>
            <p>Lengkapi informasi pembayaran berikut.</p>
        </div>
    </div>

    <form method="POST"
          action="{{ route('pembayarans.store') }}"
          enctype="multipart/form-data">

        @csrf

        <div class="km-form-group">
            <label for="pemesanan_id">Transaksi Pemesanan</label>

            <select name="pemesanan_id" id="pemesanan_id" required>
                <option value="">-- Pilih Pemesanan --</option>

                @foreach($pemesanans as $item)
                    <option value="{{ $item->id }}"
                        @selected(old('pemesanan_id', request('pemesanan_id')) == $item->id)>
                        #{{ $item->id }} -
                        {{ $item->customer->nama_customer ?? '-' }} -
                        Kamar {{ $item->kamar->nomor_kamar ?? '-' }}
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
                value="{{ old('tanggal_pembayaran', now()->toDateString()) }}"
                max="{{ now()->toDateString() }}"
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
                value="{{ old('jumlah_pembayaran') }}"
                placeholder="Masukkan jumlah pembayaran"
                required
            >

            @error('jumlah_pembayaran')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="metode_pembayaran">Metode Pembayaran</label>

            <select name="metode_pembayaran"
                    id="metode_pembayaran"
                    required>

                <option value="">-- Pilih Metode --</option>

                <option value="transfer"
                    @selected(old('metode_pembayaran') == 'transfer')>
                    Transfer Bank
                </option>

                <option value="tunai"
                    @selected(old('metode_pembayaran') == 'tunai')>
                    Tunai
                </option>

                <option value="e-wallet"
                    @selected(old('metode_pembayaran') == 'e-wallet')>
                    E-Wallet
                </option>
            </select>

            @error('metode_pembayaran')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="bukti_pembayaran">
                Bukti Pembayaran
                <span id="label-wajib" style="color:#c0392b; display:none;">
                    *
                </span>
            </label>

            <input
                type="file"
                name="bukti_pembayaran"
                id="bukti_pembayaran"
                accept=".jpg,.jpeg,.png,.pdf"
            >

            <small id="petunjuk-bukti"
                   style="display:block; margin-top:7px; color:#806f5d;">
                Pilih metode pembayaran terlebih dahulu.
            </small>

            @error('bukti_pembayaran')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="keterangan">Keterangan</label>

            <textarea
                name="keterangan"
                id="keterangan"
                placeholder="Tambahkan keterangan pembayaran..."
            >{{ old('keterangan') }}</textarea>

            @error('keterangan')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label>Status Pembayaran</label>

            <div style="padding:12px 15px;
                        background:#fff7e8;
                        border-radius:8px;
                        color:#94651e;">
                Menunggu verifikasi admin
            </div>
        </div>

        <div class="km-form-divider"></div>

        <div class="km-form-buttons">
            <button type="submit" class="km-save-btn">
                Kirim Pembayaran
            </button>

            <a href="{{ route('pembayarans.index') }}" class="km-back-btn">
                Kembali
            </a>
        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const metode = document.getElementById('metode_pembayaran');
    const bukti = document.getElementById('bukti_pembayaran');
    const petunjuk = document.getElementById('petunjuk-bukti');
    const labelWajib = document.getElementById('label-wajib');

    function aturBuktiPembayaran() {
        const pilihan = metode.value;

        if (pilihan === 'transfer' || pilihan === 'e-wallet') {
            bukti.required = true;
            labelWajib.style.display = 'inline';

            petunjuk.textContent =
                'Wajib diunggah. Format JPG, JPEG, PNG, atau PDF. Maksimal 2 MB.';
        } else if (pilihan === 'tunai') {
            bukti.required = false;
            labelWajib.style.display = 'none';

            petunjuk.textContent =
                'Tidak wajib diunggah untuk pembayaran tunai. Format JPG, JPEG, PNG, atau PDF jika tersedia.';
        } else {
            bukti.required = false;
            labelWajib.style.display = 'none';

            petunjuk.textContent =
                'Pilih metode pembayaran terlebih dahulu.';
        }
    }

    metode.addEventListener('change', aturBuktiPembayaran);

    aturBuktiPembayaran();
});
</script>

@endsection
