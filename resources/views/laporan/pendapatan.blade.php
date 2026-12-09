@extends('layouts.app')

@section('title', 'Laporan Pendapatan')
@section('page_heading', 'Laporan Pendapatan')

@section('content')

<div class="km-page-heading">
    <div>
        <h1>Laporan Pendapatan</h1>
        <p>
            Ringkasan pendapatan dari seluruh pembayaran yang berhasil.
        </p>
    </div>
</div>

{{-- FILTER TAHUN --}}
<div class="km-form-card">

    <div class="km-form-heading">
        <div class="km-form-icon">📊</div>

        <div>
            <h3>Filter Laporan</h3>
            <p>Pilih tahun untuk melihat laporan pendapatan.</p>
        </div>
    </div>

    <form method="GET"
          action="{{ route('laporan.pendapatan') }}"
          style="display:flex; gap:12px; align-items:end; flex-wrap:wrap;">

        <div class="km-form-group"
             style="margin:0; min-width:180px;">

            <label for="tahun">Tahun</label>

            <select name="tahun" id="tahun">

                @for($y = now()->year; $y >= now()->year - 5; $y--)

                    <option value="{{ $y }}"
                        {{ $tahun == $y ? 'selected' : '' }}>

                        {{ $y }}

                    </option>

                @endfor

            </select>

        </div>

        <button type="submit" class="km-save-btn">
            Tampilkan
        </button>

    </form>

</div>

{{-- STATISTIK PENDAPATAN --}}
<section class="km-stat-grid">

    <div class="km-stat-card">

        <div class="km-stat-icon km-rupiah">
            Rp
        </div>

        <div>
            <span>Total Pendapatan {{ $tahun }}</span>

            <h2 style="font-size:20px;">
                Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
            </h2>
        </div>

    </div>

    <div class="km-stat-card">

        <div class="km-stat-icon">
            ▣
        </div>

        <div>
            <span>Transaksi Berhasil</span>

            <h2>
                {{ number_format($jumlahTransaksi, 0, ',', '.') }}
            </h2>
        </div>

    </div>

    <div class="km-stat-card">

        <div class="km-stat-icon">
            ↗
        </div>

        <div>
            <span>Rata-rata Transaksi</span>

            <h2 style="font-size:20px;">
                Rp{{ number_format($rataRataPendapatan, 0, ',', '.') }}
            </h2>
        </div>

    </div>

</section>

{{-- GRAFIK PENDAPATAN --}}
<div class="km-form-card">

    <div class="km-form-heading">

        <div class="km-form-icon">
            📈
        </div>

        <div>
            <h3>Grafik Pendapatan Tahun {{ $tahun }}</h3>

            <p>
                Grafik berdasarkan pembayaran dengan status berhasil.
            </p>
        </div>

    </div>

    <div style="position:relative; width:100%; height:340px;">

        <canvas id="grafikPendapatan"></canvas>

    </div>

</div>

{{-- RINCIAN TRANSAKSI --}}
<div class="km-form-card">

    <div class="km-form-heading">

        <div class="km-form-icon">
            💰
        </div>

        <div>
            <h3>Rincian Transaksi Pendapatan</h3>

            <p>
                Daftar pembayaran berhasil pada tahun {{ $tahun }}.
            </p>
        </div>

    </div>

    <div class="km-table-wrapper">

        <table class="km-table">

            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Customer</th>
                    <th>Kamar</th>
                    <th>Metode</th>
                    <th>Jumlah Pembayaran</th>
                </tr>
            </thead>

            <tbody>

                @forelse($pembayarans as $item)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $item->tanggal_pembayaran->format('d-m-Y') }}
                        </td>

                        <td>
                            {{ $item->pemesanan->customer->nama_customer ?? '-' }}
                        </td>

                        <td>
                            {{ $item->pemesanan->kamar->nomor_kamar ?? '-' }}
                        </td>

                        <td>
                            {{ ucfirst($item->metode_pembayaran) }}
                        </td>

                        <td>
                            <strong>
                                Rp{{ number_format($item->jumlah_pembayaran, 0, ',', '.') }}
                            </strong>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="km-table-empty">
                            Belum ada pembayaran berhasil pada tahun {{ $tahun }}.
                        </td>
                    </tr>

                @endforelse

            </tbody>

            @if($pembayarans->isNotEmpty())

                <tfoot>

                    <tr>

                        <th colspan="5" class="right">
                            Total Pendapatan
                        </th>

                        <th>
                            Rp{{ number_format($totalPendapatan, 0, ',', '.') }}
                        </th>

                    </tr>

                </tfoot>

            @endif

        </table>

    </div>

</div>

@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    const canvas = document.getElementById('grafikPendapatan');

    if (!canvas) {
        return;
    }

    const labels = @json($grafikPendapatan->pluck('bulan')->values());

    const values = @json($grafikPendapatan->pluck('total')->values());

    new Chart(canvas, {

        type: 'bar',

        data: {

            labels: labels,

            datasets: [{

                label: 'Pendapatan (Rp)',

                data: values,

                backgroundColor: 'rgba(8, 127, 91, 0.72)',

                borderColor: '#087f5b',

                borderWidth: 1,

                borderRadius: 7,

                maxBarThickness: 38

            }]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {
                    display: false
                },

                tooltip: {

                    callbacks: {

                        label: function(context) {

                            return 'Rp' +
                                new Intl.NumberFormat('id-ID')
                                .format(context.raw);

                        }

                    }

                }

            },

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {

                        callback: function(value) {

                            return 'Rp' +
                                new Intl.NumberFormat('id-ID', {
                                    notation: 'compact'
                                }).format(value);

                        }

                    }

                }

            }

        }

    });

});

</script>

@endpush
