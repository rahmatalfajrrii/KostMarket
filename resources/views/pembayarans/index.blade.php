@extends('layouts.app')

@section('title', 'Data Pembayaran')
@section('page_heading', 'Data Pembayaran')

@section('content')

<div class="km-page-heading">
    <div>
        <h1>Data Pembayaran</h1>
        <p>Pantau pengajuan dan status verifikasi pembayaran KostMarket.</p>
    </div>

    @if(auth()->user()->role === 'pelanggan')
        <a href="{{ route('pembayarans.create') }}" class="km-save-btn">
            + Ajukan Pembayaran
        </a>
    @endif
</div>

<div class="km-form-card">

    <div class="km-form-heading">
        <div class="km-form-icon">
            💰
        </div>
        <div>
            <h3>Daftar Pembayaran</h3>
            <p>Informasi transaksi dan verifikasi pembayaran pelanggan.</p>
        </div>
    </div>

    <div class="km-table-wrapper">
        <table class="km-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Customer</th>
                    <th>Kamar</th>
                    <th>Tanggal</th>
                    <th>Jumlah</th>
                    <th>Metode</th>
                    <th>Bukti</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pembayarans as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $item->pemesanan?->customer?->nama_customer ?? '-' }}
                        </td>

                        <td>
                            {{ $item->pemesanan?->kamar?->nomor_kamar ?? '-' }}
                        </td>

                        <td>
                            {{ $item->tanggal_pembayaran?->format('d-m-Y') ?? '-' }}
                        </td>

                        <td>
                            <strong>
                                Rp{{ number_format($item->jumlah_pembayaran, 0, ',', '.') }}
                            </strong>
                        </td>

                        <td>
                            {{ ucfirst($item->metode_pembayaran) }}
                        </td>

                        <td>
                            @if($item->bukti_pembayaran)
                                <a href="{{ asset('storage/' . $item->bukti_pembayaran) }}"
                                   target="_blank"
                                   class="km-action-detail">
                                    Lihat Bukti
                                </a>
                            @else
                                <span>-</span>
                            @endif
                        </td>

                        <td>
                            <span class="km-payment-status">
                                {{ ucfirst($item->status_pembayaran) }}
                            </span>
                        </td>

                        <td>
                            <div class="km-table-actions">

                                <a href="{{ route('pembayarans.show', $item) }}"
                                   class="km-action-detail">
                                    Detail
                                </a>

                                @if(
                                    auth()->user()->role === 'admin' &&
                                    $item->status_pembayaran === 'menunggu'
                                )
                                    <form method="POST"
                                          action="{{ route('pembayarans.verifikasi', $item) }}"
                                          onsubmit="return confirm('Setujui pembayaran ini?')">
                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden"
                                               name="status_pembayaran"
                                               value="berhasil">

                                        <button type="submit" class="km-action-edit">
                                            Setujui
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('pembayarans.verifikasi', $item) }}"
                                          onsubmit="return confirm('Tolak pembayaran ini?')">
                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden"
                                               name="status_pembayaran"
                                               value="gagal">

                                        <button type="submit" class="km-action-delete">
                                            Tolak
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="9" class="km-table-empty">
                            Belum ada pengajuan pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
