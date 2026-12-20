@extends('layouts.app')

@section('title', 'Edit Pemesanan')
@section('page_heading', 'Edit Pemesanan')

@section('content')

<div class="km-page-heading">
    <div>
        <h1>Edit Pemesanan</h1>
        <p>Perbarui informasi transaksi pemesanan kamar KostMarket.</p>
    </div>
</div>

<div class="km-form-card">

    <div class="km-form-heading">
        <div class="km-form-icon">📋</div>
        <div>
            <h3>Formulir Edit Pemesanan</h3>
            <p>Periksa dan perbarui informasi pemesanan berikut.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('pemesanans.update', $pemesanan) }}">
        @csrf
        @method('PUT')

        {{-- CUSTOMER --}}
        <div class="km-form-group">
            <label for="customer_id">Customer</label>

            <select name="customer_id" id="customer_id" required>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}"
                        @selected(old('customer_id', $pemesanan->customer_id) == $customer->id)>
                        {{ $customer->nama_customer }}
                    </option>
                @endforeach
            </select>

            @error('customer_id')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- KAMAR --}}
        <div class="km-form-group">
            <label for="kamar_id">Kamar</label>

            <select name="kamar_id" id="kamar_id" required>
                @foreach($kamars as $kamar)
                    <option
                        value="{{ $kamar->id }}"
                        data-harian="{{ $kamar->harga_harian }}"
                        data-mingguan="{{ $kamar->harga_mingguan }}"
                        data-bulanan="{{ $kamar->harga_bulanan }}"
                        @selected(old('kamar_id', $pemesanan->kamar_id) == $kamar->id)
                    >
                        {{ $kamar->nomor_kamar }} - {{ $kamar->tipe_kamar }}
                    </option>
                @endforeach
            </select>

            @error('kamar_id')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- JENIS TARIF --}}
        <div class="km-form-group">
            <label for="tipe_sewa">Jenis Tarif Sewa</label>

            <select name="tipe_sewa" id="tipe_sewa" required>
                <option value="harian"
                    @selected(old('tipe_sewa', $pemesanan->tipe_sewa) == 'harian')>
                    Harian
                </option>

                <option value="mingguan"
                    @selected(old('tipe_sewa', $pemesanan->tipe_sewa) == 'mingguan')>
                    Mingguan
                </option>

                <option value="bulanan"
                    @selected(old('tipe_sewa', $pemesanan->tipe_sewa) == 'bulanan')>
                    Bulanan
                </option>
            </select>

            @error('tipe_sewa')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- TANGGAL MASUK --}}
        <div class="km-form-group">
            <label for="tanggal_masuk">Tanggal Masuk</label>

            <input
                type="date"
                id="tanggal_masuk"
                name="tanggal_masuk"
                value="{{ old('tanggal_masuk', \Carbon\Carbon::parse($pemesanan->tanggal_masuk)->format('Y-m-d')) }}"
                min="{{ now()->toDateString() }}"
                required
            >

            @error('tanggal_masuk')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- TANGGAL KELUAR --}}
        <div class="km-form-group">
            <label for="tanggal_keluar">Tanggal Keluar</label>

            <input
                type="date"
                id="tanggal_keluar"
                name="tanggal_keluar"
                value="{{ old('tanggal_keluar', \Carbon\Carbon::parse($pemesanan->tanggal_keluar)->format('Y-m-d')) }}"
                required
            >

            @error('tanggal_keluar')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- CATATAN --}}
        <div class="km-form-group">
            <label for="catatan">Catatan</label>

            <textarea
                id="catatan"
                name="catatan"
                placeholder="Tambahkan catatan pemesanan..."
            >{{ old('catatan', $pemesanan->catatan) }}</textarea>

            @error('catatan')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- STATUS --}}
        <div class="km-form-group">
            <label for="status">Status Pemesanan</label>

            <select name="status" id="status" required>
                @foreach([
                    'menunggu' => 'Menunggu',
                    'dikonfirmasi' => 'Dikonfirmasi',
                    'dibatalkan' => 'Dibatalkan',
                    'selesai' => 'Selesai'
                ] as $value => $label)
                    <option value="{{ $value }}"
                        @selected(old('status', $pemesanan->status) == $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            @error('status')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        {{-- RINCIAN HARGA --}}
        <div style="background:#f8f3eb;padding:18px;border-radius:10px;margin-top:20px;">
            <strong style="color:#795b3c;">Rincian Perhitungan</strong>

            <div style="margin-top:12px;color:#806f5d;font-size:14px;line-height:1.9;">
                <div>
                    Jenis tarif:
                    <strong id="jenisTarif">-</strong>
                </div>

                <div>
                    Harga kamar:
                    <strong id="hargaKamar">-</strong>
                </div>

                <div>
                    Durasi sewa:
                    <strong id="durasiSewa">-</strong>
                </div>

                <div style="border-top:1px solid #dfd2c1;margin-top:10px;padding-top:10px;">
                    Estimasi total:

                    <strong id="totalHarga"
                        style="font-size:20px;color:#795b3c;">
                        Rp0
                    </strong>
                </div>
            </div>

            <p style="margin-top:10px;color:#806f5d;font-size:12px;">
                Estimasi harga akan diperbarui otomatis berdasarkan kamar,
                jenis tarif, dan tanggal pemesanan.
            </p>
        </div>

        <div class="km-form-divider"></div>

        {{-- TOMBOL --}}
        <div class="km-form-buttons">
            <button type="submit" class="km-save-btn">
                Perbarui Pemesanan
            </button>

            <a href="{{ route('pemesanans.index') }}" class="km-back-btn">
                Kembali
            </a>
        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const kamarSelect = document.getElementById('kamar_id');
    const tipeSewa = document.getElementById('tipe_sewa');
    const tanggalMasuk = document.getElementById('tanggal_masuk');
    const tanggalKeluar = document.getElementById('tanggal_keluar');

    const jenisTarif = document.getElementById('jenisTarif');
    const hargaKamar = document.getElementById('hargaKamar');
    const durasiSewa = document.getElementById('durasiSewa');
    const totalHarga = document.getElementById('totalHarga');

    const formatRupiah = angka =>
        'Rp' + Math.round(angka).toLocaleString('id-ID');

    function parseTanggal(value) {
        if (!value) return null;

        const [tahun, bulan, hari] = value.split('-').map(Number);

        return new Date(Date.UTC(tahun, bulan - 1, hari));
    }

    function hitungHari(awal, akhir) {
        return Math.round((akhir - awal) / 86400000);
    }

    function tambahBulan(tanggal) {
        const hasil = new Date(tanggal);
        const hariAsli = hasil.getUTCDate();

        hasil.setUTCDate(1);
        hasil.setUTCMonth(hasil.getUTCMonth() + 1);

        const hariTerakhir = new Date(Date.UTC(
            hasil.getUTCFullYear(),
            hasil.getUTCMonth() + 1,
            0
        )).getUTCDate();

        hasil.setUTCDate(Math.min(hariAsli, hariTerakhir));

        return hasil;
    }

    function hitungBulanan(harga, masuk, keluar) {
        let cursor = new Date(masuk);
        let bulanPenuh = 0;

        while (true) {
            const berikutnya = tambahBulan(cursor);

            if (berikutnya > keluar) break;

            cursor = berikutnya;
            bulanPenuh++;
        }

        const sisaHari = hitungHari(cursor, keluar);

        const jumlahHariDalamBulan = new Date(Date.UTC(
            cursor.getUTCFullYear(),
            cursor.getUTCMonth() + 1,
            0
        )).getUTCDate();

        return {
            total: (bulanPenuh * harga) +
                (sisaHari / jumlahHariDalamBulan * harga),
            keterangan: bulanPenuh + ' bulan' +
                (sisaHari > 0 ? ' + ' + sisaHari + ' hari' : '')
        };
    }

    function perbaruiPerhitungan() {

        const pilihan = kamarSelect.options[kamarSelect.selectedIndex];

        if (!pilihan || !pilihan.value) {
            jenisTarif.textContent = '-';
            hargaKamar.textContent = '-';
            durasiSewa.textContent = '-';
            totalHarga.textContent = 'Rp0';
            return;
        }

        const tipe = tipeSewa.value;

        const harga = Number(
            pilihan.dataset[tipe] || 0
        );

        const namaTarif = {
            harian: 'Harian',
            mingguan: 'Mingguan',
            bulanan: 'Bulanan'
        };

        const satuan = {
            harian: 'hari',
            mingguan: 'minggu',
            bulanan: 'bulan'
        };

        jenisTarif.textContent = namaTarif[tipe];
        hargaKamar.textContent =
            formatRupiah(harga) + ' / ' + satuan[tipe];

        const masuk = parseTanggal(tanggalMasuk.value);
        const keluar = parseTanggal(tanggalKeluar.value);

        if (!masuk || !keluar || keluar <= masuk) {
            durasiSewa.textContent = '-';
            totalHarga.textContent = 'Rp0';
            return;
        }

        const jumlahHari = hitungHari(masuk, keluar);
        let total = 0;

        if (tipe === 'harian') {

            total = harga * jumlahHari;
            durasiSewa.textContent = jumlahHari + ' hari';

        } else if (tipe === 'mingguan') {

            const mingguPenuh = Math.floor(jumlahHari / 7);
            const sisaHari = jumlahHari % 7;
            const hargaHarian = Number(pilihan.dataset.harian || 0);

            total = (mingguPenuh * harga) + (sisaHari * hargaHarian);

            durasiSewa.textContent =
                mingguPenuh + ' minggu' +
                (sisaHari > 0 ? ' + ' + sisaHari + ' hari' : '');

        } else if (tipe === 'bulanan') {

            const hasil = hitungBulanan(harga, masuk, keluar);

            total = hasil.total;
            durasiSewa.textContent = hasil.keterangan;
        }

        totalHarga.textContent = formatRupiah(total);
    }

    tanggalMasuk.addEventListener('change', function () {
        tanggalKeluar.min = tanggalMasuk.value;

        if (
            tanggalKeluar.value &&
            tanggalKeluar.value <= tanggalMasuk.value
        ) {
            tanggalKeluar.value = '';
        }

        perbaruiPerhitungan();
    });

    tanggalKeluar.addEventListener('change', perbaruiPerhitungan);
    kamarSelect.addEventListener('change', perbaruiPerhitungan);
    tipeSewa.addEventListener('change', perbaruiPerhitungan);

    perbaruiPerhitungan();
});
</script>

@endsection
