@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_heading', 'Dashboard')

@section('content')

    @php
        $role = Auth::user()->role;
    @endphp

    {{-- =====================================================
    DASHBOARD PELANGGAN
===================================================== --}}
    @if ($role === 'pelanggan')

        <section class="km-dashboard-welcome">
            <div class="km-welcome-content">
                <span class="km-dashboard-label">DASHBOARD PELANGGAN</span>
                <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
                <p>Kelola informasi kamar, masa sewa, dan pembayaran kamu di sini.</p>
            </div>
        </section>

        <section class="km-stat-grid km-premium-stat-grid">

            <div class="km-stat-card km-premium-card">
                <div class="km-stat-top">
                    <div class="km-stat-icon">
                        <x-icon name="home" size="26" />
                    </div>
                    <span class="km-stat-tag">HUNIAN</span>
                </div>

                <div class="km-stat-information">
                    <span>Kamar Saya</span>
                    <h2>{{ $kamarSaya ? $kamarSaya->nomor_kamar : 'Belum ada' }}</h2>
                    <small>Informasi kamar yang kamu tempati</small>
                </div>

                <div class="km-stat-progress">
                    <span></span>
                </div>
            </div>

            <div class="km-stat-card km-premium-card">
                <div class="km-stat-top">
                    <div class="km-stat-icon">
                        <x-icon name="clipboard" size="26" />
                    </div>
                    <span class="km-stat-tag">SEWA</span>
                </div>

                <div class="km-stat-information">
                    <span>Status Sewa</span>
                    <h2>{{ $statusSewa }}</h2>
                    <small>Status pemesanan dan masa sewa kamu</small>
                </div>

                <div class="km-stat-progress">
                    <span></span>
                </div>
            </div>

            <div class="km-stat-card km-premium-card">
                <div class="km-stat-top">
                    <div class="km-stat-icon km-stat-icon-gold">
                        <span class="km-rupiah">Rp</span>
                    </div>
                    <span class="km-stat-tag">TAGIHAN</span>
                </div>

                <div class="km-stat-information">
                    <span>Sisa Tagihan</span>
                    <h2>Rp{{ number_format($sisaTagihan, 0, ',', '.') }}</h2>
                    <small>Total tagihan yang masih perlu diperhatikan</small>
                </div>

                <div class="km-stat-progress">
                    <span></span>
                </div>
            </div>

        </section>

        <section class="km-dashboard-columns">


            <div class="km-dashboard-panel">
                <div class="km-panel-heading">
                    <div class="km-panel-title">
                        <div class="km-panel-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="16" rx="2" />
                                <path d="M16 3v4M8 3v4M3 10h18" />
                                <path d="M8 15h3v3H8z" />
                                <path d="M15 15h2" />
                            </svg>
                        </div>

                        <div>
                            <h3>Informasi Masa Sewa</h3>
                            <small>Detail periode hunian kamu</small>
                        </div>
                    </div>
                </div>


                @if ($informasiMasaSewa)
                    <div class="km-information-list">
                        <div class="km-information-row">
                            <span>Nomor Kamar</span>
                            <strong>{{ $informasiMasaSewa->kamar->nomor_kamar ?? '-' }}</strong>
                        </div>

                        <div class="km-information-row">
                            <span>Tanggal Masuk</span>
                            <strong>{{ $informasiMasaSewa->tanggal_masuk?->format('d-m-Y') ?? '-' }}</strong>
                        </div>

                        <div class="km-information-row">
                            <span>Tanggal Keluar</span>
                            <strong>{{ $informasiMasaSewa->tanggal_keluar?->format('d-m-Y') ?? '-' }}</strong>
                        </div>
                    </div>
                @else
                    <div class="km-dashboard-empty">
                        <x-icon name="calendar-x" size="25" />
                        <p>Belum ada informasi masa sewa.</p>
                    </div>
                @endif
            </div>

            <div class="km-dashboard-panel km-premium-panel">
                <div class="km-panel-heading">
                    <div>
                        <span class="km-panel-eyebrow">TRANSAKSI</span>
                        <h3>Riwayat Pembayaran</h3>
                    </div>
                    <div class="km-panel-icon">
                        <x-icon name="wallet" size="21" />
                    </div>
                </div>

                <div class="km-activity-list">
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
                        <div class="km-dashboard-empty">
                            <x-icon name="receipt" size="25" />
                            <p>Belum ada riwayat pembayaran.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </section>

        {{-- =====================================================
    DASHBOARD PEMILIK
===================================================== --}}
    @elseif ($role === 'pemilik')
        <section class="km-dashboard-welcome">
            <div class="km-welcome-content">
                <span class="km-dashboard-label">DASHBOARD PEMILIK KOS</span>
                <h1>Selamat Datang, {{ Auth::user()->name }}!</h1>
                <p>Pantau kos, kamar, pemesanan, dan pendapatan kos kamu di sini.</p>
            </div>
        </section>

        <section class="km-stat-grid km-premium-stat-grid">

            <div class="km-stat-card km-premium-card">
                <div class="km-stat-top">
                    <div class="km-stat-icon">
                        <x-icon name="building-2" size="26" />
                    </div>
                    <span class="km-stat-tag">PROPERTI</span>
                </div>

                <div class="km-stat-information">
                    <span>Total Kos Saya</span>
                    <h2>{{ number_format($totalKosSaya, 0, ',', '.') }}</h2>
                    <small>Jumlah properti yang kamu kelola</small>
                </div>

                <div class="km-stat-progress"><span></span></div>
            </div>

            <div class="km-stat-card km-premium-card">
                <div class="km-stat-top">
                    <div class="km-stat-icon">
                        <x-icon name="bed-double" size="26" />
                    </div>
                    <span class="km-stat-tag">KAMAR</span>
                </div>

                <div class="km-stat-information">
                    <span>Total Kamar Saya</span>
                    <h2>{{ number_format($totalKamar, 0, ',', '.') }}</h2>
                    <small>Jumlah seluruh kamar yang dikelola</small>
                </div>

                <div class="km-stat-progress"><span></span></div>
            </div>

            <div class="km-stat-card km-premium-card">
                <div class="km-stat-top">
                    <div class="km-stat-icon">
                        <x-icon name="clipboard-list" size="26" />
                    </div>
                    <span class="km-stat-tag">PEMESANAN</span>
                </div>

                <div class="km-stat-information">
                    <span>Pemesanan Masuk</span>
                    <h2>{{ number_format($pemesananMasuk, 0, ',', '.') }}</h2>
                    <small>Jumlah pemesanan masuk</small>
                </div>

                <div class="km-stat-progress"><span></span></div>
            </div>

            <div class="km-stat-card km-premium-card">
                <div class="km-stat-top">
                    <div class="km-stat-icon km-stat-icon-gold">
                        <span class="km-rupiah">Rp</span>
                    </div>
                    <span class="km-stat-tag">PENDAPATAN</span>
                </div>

                <div class="km-stat-information">
                    <span>Pendapatan Bulan Ini</span>
                    <h2>Rp{{ number_format($pendapatanBulanIni, 0, ',', '.') }}</h2>
                    <small>Pendapatan pada bulan berjalan</small>
                </div>

                <div class="km-stat-progress"><span></span></div>
            </div>

        </section>

        <section class="km-dashboard-panel km-premium-panel">
            <div class="km-panel-heading">
                <div>
                    <span class="km-panel-eyebrow">AKTIVITAS TERBARU</span>
                    <h3>Daftar Pemesanan Terbaru</h3>
                </div>
                <a href="{{ route('pemesanans.index') }}" class="km-panel-link">
                    Lihat semua <x-icon name="arrow-up-right" size="15" />
                </a>
            </div>

            <div class="km-activity-list">
                @forelse ($pemesananTerbaru as $item)
                    <div class="km-activity-item">
                        <div>
                            <strong>Kamar {{ $item->kamar->nomor_kamar ?? '-' }}</strong>
                            <p>{{ $item->customer->nama_customer ?? '-' }}</p>
                        </div>

                        <span class="km-activity-status">
                            {{ ucfirst($item->status) }}
                        </span>
                    </div>
                @empty
                    <div class="km-dashboard-empty">
                        <x-icon name="clipboard-list" size="25" />
                        <p>Belum ada pemesanan untuk kos kamu.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <section class="km-dashboard-panel km-premium-panel km-room-panel">
            <div class="km-panel-heading">
                <div>
                    <span class="km-panel-eyebrow">RINGKASAN KAMAR</span>
                    <h3>Status Ketersediaan Kamar</h3>
                </div>
                <a href="{{ route('kamars.index') }}" class="km-panel-link">
                    Kelola kamar <x-icon name="arrow-up-right" size="15" />
                </a>
            </div>

            <div class="km-room-status-grid">
                @forelse ($statusKamar as $item)
                    <div class="km-room-status-card km-premium-room-status">
                        <span>{{ ucfirst($item->status) }}</span>
                        <strong>{{ $item->jumlah }}</strong>
                        <small>Kamar</small>
                        <div class="km-status-accent"></div>
                    </div>
                @empty
                    <div class="km-dashboard-empty">
                        Belum ada data kamar.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- =====================================================
    DASHBOARD ADMIN
===================================================== --}}
    @else
        @php
            $maksTransaksi = max($grafikTransaksi->max('total'), 1);
        @endphp

        <section class="km-dashboard-welcome">
            <div class="km-welcome-content">
                <span class="km-dashboard-label">RINGKASAN OPERASIONAL</span>
                <h1>Selamat datang, KostMarket</h1>
                <p>Berikut ringkasan aktivitas KostMarket hari ini.</p>

                @if ($role === 'admin')
                    <a href="{{ route('pemesanans.create') }}" class="km-add-button">
                        <x-icon name="plus" size="18" />
                        Buat Pemesanan
                    </a>
                @endif
            </div>
        </section>

        <section class="km-stat-grid km-premium-stat-grid">

            <div class="km-stat-card km-premium-card">
                <div class="km-stat-top">
                    <div class="km-stat-icon">
                        <x-icon name="users" size="26" />
                    </div>
                    <span class="km-stat-tag">PENGGUNA</span>
                </div>

                <div class="km-stat-information">
                    <span>Total Customer</span>
                    <h2>{{ number_format($totalCustomer, 0, ',', '.') }}</h2>
                    <small>Seluruh customer terdaftar</small>
                </div>

                <div class="km-stat-progress"><span></span></div>
            </div>

            <div class="km-stat-card km-premium-card">
                <div class="km-stat-top">
                    <div class="km-stat-icon">
                        <x-icon name="bed-double" size="26" />
                    </div>
                    <span class="km-stat-tag">INVENTARIS</span>
                </div>

                <div class="km-stat-information">
                    <span>Total Kamar</span>
                    <h2>{{ number_format($totalKamar, 0, ',', '.') }}</h2>
                    <small>Seluruh kamar terdaftar</small>
                </div>

                <div class="km-stat-progress"><span></span></div>
            </div>

            <div class="km-stat-card km-premium-card">
                <div class="km-stat-top">
                    <div class="km-stat-icon">
                        <x-icon name="clipboard-list" size="26" />
                    </div>
                    <span class="km-stat-tag">TRANSAKSI</span>
                </div>

                <div class="km-stat-information">
                    <span>Pemesanan Aktif</span>
                    <h2>{{ number_format($pemesananAktif, 0, ',', '.') }}</h2>
                    <small>Jumlah pemesanan aktif</small>
                </div>

                <div class="km-stat-progress"><span></span></div>
            </div>

        </section>

        <section class="km-dashboard-columns">

            <div class="km-dashboard-panel km-premium-panel km-revenue-panel">
                <div class="km-panel-heading">
                    <div>
                        <span class="km-panel-eyebrow">ANALISIS TRANSAKSI</span>
                        <h3>Grafik Transaksi</h3>
                    </div>
                    <span class="km-chart-period">12 Bulan Terakhir</span>
                </div>

                <div class="km-chart">
                    @foreach ($grafikTransaksi as $item)
                        <div class="km-chart-column">
                            <div class="km-chart-bar" style="height: {{ ($item['total'] / $maksTransaksi) * 150 }}px;"
                                title="{{ $item['total'] }} transaksi">
                            </div>
                            <span>{{ $item['bulan'] }}</span>
                        </div>
                    @endforeach
                </div>

                <p class="km-chart-note">
                    Grafik menampilkan jumlah transaksi pemesanan selama 12 bulan terakhir.
                </p>
            </div>

            <div class="km-dashboard-panel km-premium-panel km-activity-panel">
                <div class="km-panel-heading">
                    <div>
                        <span class="km-panel-eyebrow">PEMBARUAN SISTEM</span>
                        <h3>Aktivitas Terbaru</h3>
                    </div>
                    <a href="{{ route('pemesanans.index') }}" class="km-panel-link">
                        Lihat semua <x-icon name="arrow-up-right" size="15" />
                    </a>
                </div>

                <div class="km-activity-list">
                    @forelse ($aktivitas as $item)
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
                            <x-icon name="activity" size="25" />
                            <p>Belum ada aktivitas terbaru.</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </section>

        <section class="km-dashboard-panel km-premium-panel km-room-panel">
            <div class="km-panel-heading">
                <div>
                    <span class="km-panel-eyebrow">RINGKASAN INVENTARIS</span>
                    <h3>Status Kamar</h3>
                </div>

                <a href="{{ route('kamars.index') }}" class="km-panel-link">
                    Kelola kamar <x-icon name="arrow-up-right" size="15" />
                </a>
            </div>

            <div class="km-room-status-grid">
                @forelse ($statusKamar as $item)
                    <div class="km-room-status-card km-premium-room-status">
                        <span>{{ ucfirst($item->status) }}</span>
                        <strong>{{ $item->jumlah }}</strong>
                        <small>Kamar</small>
                        <div class="km-status-accent"></div>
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
