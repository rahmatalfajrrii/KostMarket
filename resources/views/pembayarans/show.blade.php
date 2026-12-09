@extends('layouts.app')

@section('title', 'Detail Pembayaran')
@section('page_heading', 'Detail Pembayaran')

@section('content')

    @php
        $pemesanan = $pembayaran->pemesanan;

        $totalTagihan = (float) $pemesanan->total_harga;

        $totalBerhasil = (float) $pemesanan->pembayarans
            ->where('status_pembayaran', 'berhasil')
            ->sum('jumlah_pembayaran');

        $totalMenunggu = (float) $pemesanan->pembayarans
            ->where('status_pembayaran', 'menunggu')
            ->sum('jumlah_pembayaran');

        $sisaTagihan = max(0, $totalTagihan - $totalBerhasil);

        $sisaBelumDiajukan = max(0, $totalTagihan - $totalBerhasil - $totalMenunggu);
    @endphp

    <div class="km-page-heading">
        <div>
            <h1>Detail Pembayaran #{{ $pembayaran->id }}</h1>
            <div class="km-form-card" style="margin-bottom: 24px;">
                <div class="km-form-heading">
                    <div>
                        <h2>Ringkasan Tagihan Pemesanan</h2>
                        <p>Informasi pembayaran dan sisa tagihan pemesanan.</p>
                    </div>
                </div>

                <div class="km-detail-grid">
                    <div class="km-detail-item">
                        <span>Total Tagihan</span>
                        <strong>
                            Rp {{ number_format($totalTagihan, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="km-detail-item">
                        <span>Total Pembayaran Berhasil</span>
                        <strong>
                            Rp {{ number_format($totalBerhasil, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="km-detail-item">
                        <span>Menunggu Verifikasi</span>
                        <strong>
                            Rp {{ number_format($totalMenunggu, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="km-detail-item">
                        <span>Sisa Tagihan</span>
                        <strong>
                            Rp {{ number_format($sisaTagihan, 0, ',', '.') }}
                        </strong>
                    </div>

                    <div class="km-detail-item">
                        <span>Sisa yang Belum Diajukan</span>
                        <strong>
                            Rp {{ number_format($sisaBelumDiajukan, 0, ',', '.') }}
                        </strong>
                    </div>
                </div>
            </div>
            <p>Informasi lengkap pengajuan dan verifikasi pembayaran KostMarket.</p>
        </div>
    </div>

    <div class="km-form-card">

        <div class="km-form-heading">
            <div class="km-form-icon">💰</div>
            <div>
                <h3>Informasi Pembayaran</h3>
                <p>Rincian transaksi pembayaran pelanggan.</p>
            </div>
        </div>

        <div class="km-detail-grid">

            <div class="km-detail-item">
                <span>Customer</span>
                <strong>
                    {{ $pembayaran->pemesanan?->customer?->nama_customer ?? '-' }}
                </strong>
            </div>

            <div class="km-detail-item">
                <span>Kamar</span>
                <strong>
                    {{ $pembayaran->pemesanan?->kamar?->nomor_kamar ?? '-' }}
                </strong>
            </div>

            <div class="km-detail-item">
                <span>Tanggal Pembayaran</span>
                <strong>
                    {{ $pembayaran->tanggal_pembayaran?->format('d-m-Y') ?? '-' }}
                </strong>
            </div>

            <div class="km-detail-item">
                <span>Jumlah Pembayaran</span>
                <strong class="km-detail-total">
                    Rp{{ number_format($pembayaran->jumlah_pembayaran, 0, ',', '.') }}
                </strong>
            </div>

            <div class="km-detail-item">
                <span>Metode Pembayaran</span>
                <strong>
                    {{ ucfirst($pembayaran->metode_pembayaran) }}
                </strong>
            </div>

            <div class="km-detail-item">
                <span>Status Pembayaran</span>
                <strong class="km-detail-status">
                    {{ ucfirst($pembayaran->status_pembayaran) }}
                </strong>
            </div>

            <div class="km-detail-item">
                <span>Admin Verifikator</span>
                <strong>
                    {{ $pembayaran->verifikator?->name ?? 'Belum diverifikasi' }}
                </strong>
            </div>

            <div class="km-detail-item">
                <span>Tanggal Verifikasi</span>
                <strong>
                    {{ $pembayaran->tanggal_verifikasi?->format('d-m-Y H:i') ?? '-' }}
                </strong>
            </div>

            <div class="km-detail-item">
                <span>Keterangan</span>
                <strong>
                    {{ $pembayaran->keterangan ?: '-' }}
                </strong>
            </div>

        </div>

        <div class="km-form-divider"></div>

        <div class="km-form-heading">
            <div>
                <h3>Bukti Pembayaran</h3>
                <p>Dokumen yang diunggah pelanggan saat mengajukan pembayaran.</p>
            </div>
        </div>

        @if ($pembayaran->bukti_pembayaran)

            @php
                $ekstensi = strtolower(pathinfo($pembayaran->bukti_pembayaran, PATHINFO_EXTENSION));
                $urlBukti = asset('storage/' . $pembayaran->bukti_pembayaran);
            @endphp

            <div style="margin-top: 15px;">

                @if (in_array($ekstensi, ['jpg', 'jpeg', 'png']))
                    <img src="{{ $urlBukti }}" alt="Bukti Pembayaran"
                        style="max-width: 100%; max-height: 450px; object-fit: contain; border-radius: 12px; border: 1px solid #e5e0d8;">
                @elseif($ekstensi === 'pdf')
                    <p>Dokumen bukti pembayaran berupa PDF.</p>
                @endif

                <div style="margin-top: 15px;">
                    <a href="{{ $urlBukti }}" target="_blank" class="km-action-detail">
                        Buka Bukti Pembayaran
                    </a>
                </div>

            </div>
        @else
            <p style="color: #888; margin-top: 15px;">
                Pelanggan belum mengunggah bukti pembayaran.
            </p>
        @endif

        <div class="km-form-divider"></div>

        @if (auth()->user()->role === 'admin' && $pembayaran->status_pembayaran === 'menunggu')
            <div class="km-form-heading">
                <div>
                    <h3>Verifikasi Pembayaran</h3>
                    <p>Periksa bukti pembayaran sebelum menentukan hasil verifikasi.</p>
                </div>
            </div>

            <div class="km-form-buttons">

                <form method="POST" action="{{ route('pembayarans.verifikasi', $pembayaran) }}"
                    onsubmit="return confirm('Setujui pembayaran ini?')">
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="status_pembayaran" value="berhasil">

                    <button type="submit" class="km-save-btn">
                        Setujui Pembayaran
                    </button>
                </form>

                <form method="POST" action="{{ route('pembayarans.verifikasi', $pembayaran) }}"
                    onsubmit="return confirm('Tolak pembayaran ini?')">
                    @csrf
                    @method('PATCH')

                    <input type="hidden" name="status_pembayaran" value="gagal">

                    <button type="submit" class="km-action-delete">
                        Tolak Pembayaran
                    </button>
                </form>

            </div>
        @endif

        <div class="km-form-divider"></div>

        <div class="km-form-buttons">
            <a href="{{ route('pembayarans.index') }}" class="km-back-btn">
                Kembali ke Data Pembayaran
            </a>
        </div>

    </div>

@endsection
