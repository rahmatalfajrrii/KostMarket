<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Invoice KostMarket</title>

    <style>
        @page {
            margin: 35px 42px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #343434;
            font-size: 12px;
            line-height: 1.5;
        }

        .header {
            border-bottom: 3px solid #087f5b;
            padding-bottom: 18px;
            margin-bottom: 25px;
        }

        .brand {
            color: #087f5b;
            font-size: 25px;
            font-weight: bold;
            margin: 0;
        }

        .tagline {
            color: #777;
            font-size: 10px;
        }

        .invoice-title {
            text-align: right;
            color: #087f5b;
            font-size: 22px;
            font-weight: bold;
        }

        .muted {
            color: #777;
        }

        .section-title {
            color: #087f5b;
            font-size: 13px;
            font-weight: bold;
            margin: 22px 0 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .info td {
            padding: 5px 0;
            vertical-align: top;
        }

        .items th {
            background: #f2f7f4;
            color: #315b49;
            text-align: left;
            padding: 10px;
            border-bottom: 1px solid #dce8e1;
        }

        .items td {
            padding: 10px;
            border-bottom: 1px solid #e8e8e8;
        }

        .right {
            text-align: right;
        }

        .total {
            margin-top: 15px;
            width: 48%;
            margin-left: auto;
        }

        .total td {
            padding: 7px 9px;
        }

        .grand-total {
            background: #eef7f1;
            color: #087f5b;
            font-weight: bold;
            font-size: 14px;
        }

        .status {
            display: inline-block;
            padding: 4px 9px;
            background: #eef7f1;
            color: #087f5b;
            border-radius: 4px;
        }

        .footer {
            margin-top: 45px;
            border-top: 1px solid #ddd;
            padding-top: 12px;
            color: #777;
            font-size: 10px;
            text-align: center;
        }
    </style>
</head>

<body>

    @php
        $totalDibayar = $pemesanan->pembayarans
            ->where('status_pembayaran', 'berhasil')
            ->sum('jumlah_pembayaran');

        $sisaTagihan = max(
            0,
            (float) $pemesanan->total_harga - (float) $totalDibayar
        );
    @endphp

    <table class="header">
        <tr>
            <td>
                <p class="brand">KostMarket</p>
                <span class="tagline">
                    Hunian Nyaman, Pilihan Tepat
                </span>
            </td>

            <td class="right">
                <div class="invoice-title">INVOICE</div>

                <strong>
                    #KM-{{ str_pad($pemesanan->id, 5, '0', STR_PAD_LEFT) }}
                </strong>

                <br>

                <span class="muted">
                    Tanggal:
                    {{ $pemesanan->tanggal_pemesanan->format('d-m-Y') }}
                </span>
            </td>
        </tr>
    </table>

    <div class="section-title">
        INFORMASI CUSTOMER
    </div>

    <table class="info">
        <tr>
            <td width="22%">Nama Customer</td>
            <td>: {{ $pemesanan->customer->nama_customer }}</td>
        </tr>

        <tr>
            <td>Email</td>
            <td>: {{ $pemesanan->customer->email }}</td>
        </tr>

        <tr>
            <td>No. HP</td>
            <td>: {{ $pemesanan->customer->no_hp }}</td>
        </tr>
    </table>

    <div class="section-title">
        DETAIL PEMESANAN
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>Deskripsi</th>
                <th>Periode Sewa</th>
                <th class="right">Harga / Malam</th>
                <th class="right">Jumlah</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>
                    Kamar {{ $pemesanan->kamar->nomor_kamar }}

                    <br>

                    <span class="muted">
                        {{ $pemesanan->kamar->tipe_kamar }}
                    </span>
                </td>

                <td>
                    {{ $pemesanan->tanggal_masuk->format('d-m-Y') }}

                    <br>

                    s/d

                    {{ $pemesanan->tanggal_keluar->format('d-m-Y') }}
                </td>

                <td class="right">
                    Rp{{ number_format($pemesanan->harga_per_malam, 0, ',', '.') }}
                </td>

                <td class="right">
                    {{ $pemesanan->jumlah_malam }} malam
                </td>

                <td class="right">
                    Rp{{ number_format($pemesanan->total_harga, 0, ',', '.') }}
                </td>
            </tr>
        </tbody>
    </table>

    <table class="total">
        <tr>
            <td>Total Pemesanan</td>

            <td class="right">
                Rp{{ number_format($pemesanan->total_harga, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <td>Total Dibayar</td>

            <td class="right">
                Rp{{ number_format($totalDibayar, 0, ',', '.') }}
            </td>
        </tr>

        <tr class="grand-total">
            <td>Sisa Tagihan</td>

            <td class="right">
                Rp{{ number_format($sisaTagihan, 0, ',', '.') }}
            </td>
        </tr>
    </table>

    <div class="section-title">
        STATUS TRANSAKSI
    </div>

    <p>
        Status pemesanan:

        <span class="status">
            {{ ucfirst($pemesanan->status) }}
        </span>
    </p>

    <p>
        Catatan: {{ $pemesanan->catatan ?: '-' }}
    </p>

    <div class="footer">
        Terima kasih telah memilih KostMarket.

        <br>

        Invoice ini dibuat secara otomatis oleh sistem KostMarket pada
        {{ now()->format('d-m-Y H:i') }}.
    </div>

</body>
</html>
