@extends('layouts.app')

@section('title', 'Detail Pemesanan')
@section('page_heading', 'Detail Pemesanan')

@section('content')

<div class="km-page-heading">
    <div>
        <h1>Detail Pemesanan #{{ $pemesanan->id }}</h1>
        <p>Informasi lengkap transaksi pemesanan kamar KostMarket.</p>
    </div>
</div>

<div class="km-form-card">

    <div class="km-form-heading">
        <div class="km-form-icon">📋</div>
        <div>
            <h3>Informasi Pemesanan</h3>
            <p>Rincian customer, kamar, dan transaksi pemesanan.</p>
        </div>
    </div>

    <div class="km-detail-grid">

        <div class="km-detail-item">
            <span>Customer</span>
            <strong>{{ $pemesanan->customer->nama_customer }}</strong>
        </div>

        <div class="km-detail-item">
            <span>Kamar</span>
            <strong>
                {{ $pemesanan->kamar->nomor_kamar }}
                - {{ $pemesanan->kamar->tipe_kamar }}
            </strong>
        </div>

        <div class="km-detail-item">
            <span>Tanggal Pemesanan</span>
            <strong>{{ $pemesanan->tanggal_pemesanan->format('d-m-Y') }}</strong>
        </div>

        <div class="km-detail-item">
            <span>Tanggal Masuk</span>
            <strong>{{ $pemesanan->tanggal_masuk->format('d-m-Y') }}</strong>
        </div>

        <div class="km-detail-item">
            <span>Tanggal Keluar</span>
            <strong>{{ $pemesanan->tanggal_keluar->format('d-m-Y') }}</strong>
        </div>

        <div class="km-detail-item">
            <span>Jumlah Malam</span>
            <strong>{{ $pemesanan->jumlah_malam }} malam</strong>
        </div>

        <div class="km-detail-item">
            <span>Harga per Malam</span>
            <strong>Rp{{ number_format($pemesanan->harga_per_malam, 0, ',', '.') }}</strong>
        </div>

        <div class="km-detail-item">
            <span>Total Harga</span>
            <strong class="km-detail-total">
                Rp{{ number_format($pemesanan->total_harga, 0, ',', '.') }}
            </strong>
        </div>

        <div class="km-detail-item">
            <span>Status Pemesanan</span>
            <strong class="km-detail-status">
                {{ ucfirst($pemesanan->status) }}
            </strong>
        </div>

        <div class="km-detail-item">
            <span>Catatan</span>
            <strong>{{ $pemesanan->catatan ?: '-' }}</strong>
        </div>

    </div>

    <div class="km-form-divider"></div>

    <a href="{{ route('pemesanans.index') }}" class="km-back-btn">
        Kembali ke Data Pemesanan
    </a>

    <a href="{{ route('pemesanans.invoice', $pemesanan) }}"
       class="km-save-btn">
        Cetak Invoice PDF
    </a>

</div>

<div class="km-form-card km-payment-history">

    <div class="km-form-heading">
        <div class="km-form-icon">💰</div>
        <div>
            <h3>Riwayat Pembayaran</h3>
            <p>Daftar pembayaran untuk pemesanan ini.</p>
        </div>
    </div>

    <div class="km-payment-action">
        <a href="{{ route('pembayarans.create', ['pemesanan_id' => $pemesanan->id]) }}"
           class="km-save-btn">
            + Tambah Pembayaran
        </a>
    </div>

    @forelse($pemesanan->pembayarans as $bayar)

        <div class="km-payment-item">
            <div>
                <span>Tanggal Pembayaran</span>
                <strong>{{ $bayar->tanggal_pembayaran->format('d-m-Y') }}</strong>
            </div>

            <div>
                <span>Jumlah Pembayaran</span>
                <strong>
                    Rp{{ number_format($bayar->jumlah_pembayaran, 0, ',', '.') }}
                </strong>
            </div>

            <div>
                <span>Status Pembayaran</span>
                <strong>{{ ucfirst($bayar->status_pembayaran) }}</strong>
            </div>
        </div>

    @empty
        <p class="km-empty-message">
            Belum ada pembayaran untuk pemesanan ini.
        </p>
    @endforelse

</div>

@endsection
