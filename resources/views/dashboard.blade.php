@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_heading', 'Dashboard')

@section('content')
@if (Auth::user()->role === 'pelanggan')

    {{-- DASHBOARD KHUSUS PELANGGAN --}}

    <section class="km-dashboard-welcome">
        <div class="km-welcome-content">
            <span class="km-dashboard-label">DASHBOARD PELANGGAN</span>
            <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
            <p>Kelola informasi kamar, masa sewa, dan pembayaran kamu di sini.</p>
        </div>
    </section>

    <section class="km-stat-grid">

        <div class="km-stat-card">
            <div class="km-stat-icon">
                <x-icon name="home" size="26" />
            </div>
            <div>
                <span>Kamar Saya</span>
                <h2>
                    {{ $kamarSaya ? $kamarSaya->nomor_kamar : 'Belum ada' }}
                </h2>
            </div>
        </div>

        <div class="km-stat-card">
            <div class="km-stat-icon">
                <x-icon name="clipboard" size="26" />
            </div>
            <div>
                <span>Status Sewa</span>
                <h2>{{ $statusSewa }}</h2>
            </div>
        </div>

        <div class="km-stat-card">
            <div class="km-stat-icon km-rupiah">Rp</div>
            <div>
                <span>Sisa Tagihan</span>
                <h2>{{ number_format($sisaTagihan, 0, ',', '.') }}</h2>
            </div>
        </div>

    </section>

    <section class="km-dashboard-columns">

        <div class="km-dashboard-panel">
            <div class="km-panel-heading">
                <h3>Informasi Masa Sewa</h3>
            </div>

            @if ($informasiMasaSewa)
                <p>
                    <strong>Nomor Kamar:</strong>
                    {{ $informasiMasaSewa->kamar->nomor_kamar ?? '-' }}
                </p>
                <p>
                    <strong>Tanggal Masuk:</strong>
                    {{ $informasiMasaSewa->tanggal_masuk?->format('d-m-Y') ?? '-' }}
                </p>
                <p>
                    <strong>Tanggal Keluar:</strong>
                    {{ $informasiMasaSewa->tanggal_keluar?->format('d-m-Y') ?? '-' }}
                </p>
            @else
                <p>Belum ada informasi masa sewa.</p>
            @endif
        </div>

        <div class="km-dashboard-panel">
            <div class="km-panel-heading">
                <h3>Riwayat Pembayaran</h3>
            </div>

            @forelse ($riwayatPembayaran as $pembayaran)
                <div class="km-activity-item">
                    <div>
                        <strong>
                            Rp{{ number_format($pembayaran->jumlah_pembayaran, 0, ',', '.') }}
                        </strong>
                        <p>
                            {{ $pembayaran->tanggal_pembayaran?->format('d-m-Y') ?? '-' }}
                        </p>
                    </div>

                    <span class="km-activity-status">
                        {{ ucfirst($pembayaran->status_pembayaran) }}
                    </span>
                </div>
            @empty
                <p>Belum ada riwayat pembayaran.</p>
            @endforelse
        </div>

    </section>

@elseif (Auth::user()->role === 'pemilik')

    {{-- DASHBOARD KHUSUS PEMILIK KOS --}}

    <section class="km-dashboard-welcome">
        <div class="km-welcome-content">
            <span class="km-dashboard-label">DASHBOARD PEMILIK KOS</span>
            <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
            <p>Pantau kos, kamar, pemesanan, dan pendapatan kos kamu di sini.</p>
        </div>
    </section>

    <section class="km-stat-grid">

        {{-- TOTAL KOS SAYA --}}
        <div class="km-stat-card">
            <div class="km-stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg"
                     width="28"
                     height="28"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     aria-hidden="true">

                    <path d="M3 21h18" />
                    <path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16" />
                    <path d="M9 7h2" />
                    <path d="M13 7h2" />
                    <path d="M9 11h2" />
                    <path d="M13 11h2" />
                    <path d="M9 15h2" />
                    <path d="M13 15h2" />
                    <path d="M10 21v-3h4v3" />
                </svg>
            </div>
            <div>
                <span>Total Kos Saya</span>
                <h2>{{ number_format($totalKosSaya, 0, ',', '.') }}</h2>
            </div>
        </div>

        {{-- TOTAL KAMAR SAYA --}}
        <div class="km-stat-card">
            <div class="km-stat-icon">
                <x-icon name="home" size="26" />
            </div>
            <div>
                <span>Total Kamar Saya</span>
                <h2>{{ number_format($totalKamar, 0, ',', '.') }}</h2>
            </div>
        </div>

        {{-- PEMESANAN MASUK --}}
        <div class="km-stat-card">
            <div class="km-stat-icon">
                <x-icon name="clipboard" size="26" />
            </div>
            <div>
                <span>Pemesanan Masuk</span>
                <h2>{{ number_format($pemesananMasuk, 0, ',', '.') }}</h2>
            </div>
        </div>

        {{-- PENDAPATAN BULAN INI --}}
        <div class="km-stat-card">
            <div class="km-stat-icon km-rupiah">Rp</div>
            <div>
                <span>Pendapatan Bulan Ini</span>
                <h2>{{ number_format($pendapatanBulanIni, 0, ',', '.') }}</h2>
            </div>
        </div>

    </section>

    {{-- DAFTAR PEMESANAN TERBARU --}}
    <section class="km-dashboard-panel">
        <div class="km-panel-heading">
            <h3>Daftar Pemesanan Terbaru</h3>
            <a href="{{ route('pemesanans.index') }}">Lihat semua</a>
        </div>

        @forelse ($pemesananTerbaru as $item)
            <div class="km-activity-item">
                <div>
                    <strong>
                        Kamar {{ $item->kamar->nomor_kamar ?? '-' }}
                    </strong>
                    <p>
                        {{ $item->customer->nama_customer ?? '-' }}
                    </p>
                </div>

                <span class="km-activity-status">
                    {{ ucfirst($item->status) }}
                </span>
            </div>
        @empty
            <p>Belum ada pemesanan untuk kos kamu.</p>
        @endforelse
    </section>

    {{-- STATUS KETERSEDIAAN KAMAR --}}
    <section class="km-dashboard-panel km-room-panel">
        <div class="km-panel-heading">
            <h3>Status Ketersediaan Kamar</h3>
            <a href="{{ route('kamars.index') }}">Kelola kamar</a>
        </div>

        <div class="km-room-status-grid">
            @forelse ($statusKamar as $item)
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

@else

    @php
        $maksTransaksi = max($grafikTransaksi->max('total'), 1);
    @endphp

    {{-- DASHBOARD ADMIN --}}

    <section class="km-dashboard-welcome">

        <div class="km-welcome-content">

            <span class="km-dashboard-label">
                RINGKASAN OPERASIONAL
            </span>

            <h1>Selamat datang, KostMarket</h1>

            <p>
                Berikut ringkasan aktivitas KostMarket hari ini.
            </p>

            @if (Auth::user()->role === 'admin')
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

    {{-- STATISTIK DASHBOARD ADMIN --}}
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

        @if (Auth::user()->role === 'pemilik')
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
        @endif

    </section>

    {{-- GRAFIK DAN AKTIVITAS --}}
    <section class="km-dashboard-columns">

        {{-- GRAFIK TRANSAKSI --}}
        <div class="km-dashboard-panel km-revenue-panel">

            <div class="km-panel-heading">
                <h3>Grafik Transaksi</h3>
                <span>12 Bulan Terakhir</span>
            </div>

            <div class="km-chart">

                @foreach ($grafikTransaksi as $item)
                    <div class="km-chart-column">

                        <div class="km-chart-bar"
                            style="height: {{ ($item['total'] / max($maksTransaksi, 1)) * 150 }}px;"
                            title="{{ $item['total'] }} transaksi">
                        </div>

                        <span>{{ $item['bulan'] }}</span>

                    </div>
                @endforeach

            </div>

            <p class="km-chart-note">
                Grafik menampilkan jumlah transaksi pemesanan
                selama 12 bulan terakhir.
            </p>

        </div>

        {{-- AKTIVITAS TERBARU --}}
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

    {{-- STATUS KAMAR --}}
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

@endif

@endsection
