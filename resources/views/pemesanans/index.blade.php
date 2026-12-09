@extends('layouts.app')

@section('title', 'Data Pemesanan')
@section('page_heading', 'Data Pemesanan')

@section('content')

<div class="km-page-heading">
    <div>
        <h1>Data Pemesanan</h1>
        <p>Kelola transaksi pemesanan kamar KostMarket.</p>
    </div>

    @if(auth()->user()->role === 'admin')
        <a href="{{ route('pemesanans.create') }}" class="km-save-btn">
            + Tambah Pemesanan
        </a>
    @endif
</div>

<div class="km-form-card">

    <div class="km-form-heading">
        <div class="km-form-icon">📋</div>
        <div>
            <h3>Daftar Transaksi Pemesanan</h3>
            <p>Informasi pemesanan kamar kost.</p>
        </div>
    </div>

    <div style="overflow-x: auto; width: 100%;">
        <table style="width: 100%; border-collapse: collapse; min-width: 850px;">
            <thead>
                <tr style="background: #f5efe5; text-align: left;">
                    <th style="padding: 14px;">No</th>
                    <th style="padding: 14px;">Customer</th>
                    <th style="padding: 14px;">Kamar</th>
                    <th style="padding: 14px;">Periode</th>
                    <th style="padding: 14px;">Total Harga</th>
                    <th style="padding: 14px;">Status</th>
                    <th style="padding: 14px;">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($pemesanans as $item)
                    <tr style="border-bottom: 1px solid #eee5d8;">

                        <td style="padding: 14px;">
                            {{ $loop->iteration }}
                        </td>

                        <td style="padding: 14px;">
                            {{ $item->customer->nama_customer ?? '-' }}
                        </td>

                        <td style="padding: 14px;">
                            {{ $item->kamar->nomor_kamar ?? '-' }}
                        </td>

                        <td style="padding: 14px; white-space: nowrap;">
                            {{ $item->tanggal_masuk->format('d-m-Y') }}
                            <br>
                            <span style="color: #999;">s/d</span>
                            <br>
                            {{ $item->tanggal_keluar->format('d-m-Y') }}
                        </td>

                        <td style="padding: 14px; white-space: nowrap;">
                            Rp{{ number_format($item->total_harga, 0, ',', '.') }}
                        </td>

                        <td style="padding: 14px;">
                            @php
                                $warnaStatus = [
                                    'menunggu' => '#d99632',
                                    'dikonfirmasi' => '#388e3c',
                                    'dibatalkan' => '#a94438',
                                    'selesai' => '#52718b',
                                ];
                            @endphp

                            <span style="
                                display: inline-block;
                                padding: 6px 10px;
                                border-radius: 20px;
                                color: white;
                                background: {{ $warnaStatus[$item->status] ?? '#777' }};
                                font-size: 12px;
                                font-weight: 600;
                            ">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>

                        <td style="padding: 14px;">
                            <div style="display: flex; gap: 7px; flex-wrap: wrap;">

                                <a href="{{ route('pemesanans.show', $item) }}"
                                   class="km-back-btn">
                                    Detail
                                </a>

                                <a href="{{ route('pemesanans.invoice', $item) }}"
                                   class="km-back-btn">
                                    Invoice PDF
                                </a>

                                {{-- Tombol khusus pemilik --}}
                                @if(auth()->user()->role === 'pemilik' && $item->status === 'menunggu')

                                    <form method="POST"
                                          action="{{ route('pemesanans.konfirmasi', $item) }}"
                                          onsubmit="return confirm('Konfirmasi pesanan ini?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="km-save-btn"
                                                style="border: none; cursor: pointer;">
                                            Konfirmasi
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ route('pemesanans.tolak', $item) }}"
                                          onsubmit="return confirm('Tolak pesanan ini?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                style="
                                                    padding: 10px 15px;
                                                    border: none;
                                                    border-radius: 8px;
                                                    background: #a94438;
                                                    color: white;
                                                    cursor: pointer;
                                                ">
                                            Tolak
                                        </button>
                                    </form>

                                @endif

                                {{-- Tombol khusus admin --}}
                                @if(auth()->user()->role === 'admin')

                                    <a href="{{ route('pemesanans.edit', $item) }}"
                                       class="km-save-btn">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('pemesanans.destroy', $item) }}"
                                          onsubmit="return confirm('Hapus pemesanan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                style="
                                                    padding: 10px 15px;
                                                    border: none;
                                                    border-radius: 8px;
                                                    background: #a94438;
                                                    color: white;
                                                    cursor: pointer;
                                                ">
                                            Hapus
                                        </button>
                                    </form>

                                @endif

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7"
                            style="text-align: center; padding: 30px; color: #999;">
                            Belum ada transaksi pemesanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
