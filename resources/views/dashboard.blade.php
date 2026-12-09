@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_heading', 'Dashboard')

@section('content')

    @php
        $maksPendapatan = max($grafikPendapatan->max('total'), 1);
    @endphp

    <!-- SAPAAN DASHBOARD -->

    <!-- SAPAAN DASHBOARD -->
    <section class="km-dashboard-welcome">

        <div class="km-welcome-content">

            <span class="km-dashboard-label">
                RINGKASAN OPERASIONAL
            </span>

            <h1>Selamat datang, KostMarket</h1>

            <p>
                Berikut ringkasan aktivitas KostMarket hari ini.
            </p>

            @if (in_array(Auth::user()->role, ['admin', 'pelanggan'], true))
                <a href="{{ route('pemesanans.create') }}" class="km-add-button">
                    <x-icon name="plus" size="18" />
                    Buat Pemesanan
                </a>
            @elseif (Auth::user()->role === 'pemilik')
                <a href="{{ route('kos.create') }}" class="km-add-button">
                    <x-icon name="plus" size="18" />
                    Tambah Kos
                </a>
            @endif
        </div>
    </section>


    <!-- STATISTIK DASHBOARD -->
    <section class="km-stat-grid">

        <div class="km-stat-card">
            <div class="km-stat-icon">
                <x-icon name="users" size="26" />
            </div>
            <div>
                <span>Total Customer</span>
                <h2>{{ number_format($totalCustomer, 0, ',', '.') }}</h2>
            </div>
        </div>

        <div class="km-stat-card">
            <div class="km-stat-icon">
                <x-icon name="home" size="26" />
            </div>
            <div>
                <span>Total Kamar</span>
                <h2>{{ number_format($totalKamar, 0, ',', '.') }}</h2>
            </div>
        </div>

        <div class="km-stat-card">
            <div class="km-stat-icon">
                <x-icon name="clipboard" size="26" />
            </div>
            <div>
                <span>Pemesanan Aktif</span>
                <h2>{{ number_format($pemesananAktif, 0, ',', '.') }}</h2>
            </div>
        </div>

        <div class="km-stat-card">
            <div class="km-stat-icon km-rupiah">Rp</div>
            <div>
                <span>Pendapatan Bulan Ini</span>
                <h2>
                    {{ number_format($pendapatanBulanIni / 1000000, 2, ',', '.') }}
                    <small>jt</small>
                </h2>
            </div>
        </div>

    </section>

    <!-- GRAFIK DAN AKTIVITAS -->
    <section class="km-dashboard-columns">

        <!-- GRAFIK PENDAPATAN -->
        <div class="km-dashboard-panel km-revenue-panel">

            <div class="km-panel-heading">
                <h3>Grafik Pendapatan</h3>
                <span>12 Bulan Terakhir</span>
            </div>

            <div class="km-chart">


                @foreach ($grafikPendapatan as $item)
                    <div class="km-chart-column">

                        <div class="km-chart-bar" style="height: {{ ($item['total'] / max($maksPendapatan, 1)) * 150 }}px;"
                            title="Rp{{ number_format($item['total'], 0, ',', '.') }}">
                        </div>

                        <span>{{ $item['bulan'] }}</span>

                    </div>
                @endforeach
                </table>
            </div>

            <p class="km-chart-note">
                Grafik menampilkan total pembayaran berhasil
                selama 12 bulan terakhir.
            </p>

        </div>

        <!-- AKTIVITAS TERBARU -->
        <div class="km-dashboard-panel km-activity-panel">

            <div class="km-panel-heading">
                <h3>Aktivitas Terbaru</h3>
                <a href="{{ route('pemesanans.index') }}">Lihat semua</a>
            </div>

            <div class="km-activity-list">

                @forelse($aktivitas as $item)
                    <div class="km-activity-item">

                        <div>
                            <strong>{{ $item['judul'] }}</strong>

                            <p>
                                {{ $item['detail'] }}
                                ·
                                {{ $item['tanggal']->diffForHumans() }}
                            </p>
                        </div>

                        <span class="km-activity-status">
                            {{ $item['status'] }}
                        </span>

                    </div>
                @empty
                    <div class="km-dashboard-empty">
                        Belum ada aktivitas terbaru.
                    </div>
                @endforelse

            </div>

        </div>

    </section>

    <!-- STATUS KAMAR -->
    <section class="km-dashboard-panel km-room-panel">

        <div class="km-panel-heading">
            <h3>Status Kamar</h3>
            @if (in_array(Auth::user()->role, ['admin', 'pemilik'], true))
                <a href="{{ route('kamars.index') }}">Kelola kamar</a>
            @else
                <a href="{{ route('katalog-kos') }}">Lihat katalog kos</a>
            @endif
        </div>

        <div class="km-room-status-grid">

            @forelse($statusKamar as $item)
                <div class="km-room-status-card">
                    <span>{{ ucfirst($item->status) }}</span>
                    <strong>{{ $item->jumlah }}</strong>
                    <small>Kamar</small>
                </div>
            @empty
                <div class="km-dashboard-empty">
                    Belum ada data kamar.
                </div>
            @endforelse

        </div>

    </section>

@endsection
