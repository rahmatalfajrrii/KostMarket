@extends('layouts.app')

@section('title', 'Tambah Pemesanan')
@section('page_heading', 'Tambah Pemesanan')

@section('content')

    <div class="km-page-heading">
        <div>
            <h1>Tambah Pemesanan</h1>
            <p>Masukkan informasi transaksi pemesanan kamar KostMarket.</p>
        </div>
    </div>

    <div class="km-form-card">

        <div class="km-form-heading">
            <div class="km-form-icon">
                <svg width="24" height="24" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M8 4h8l4 4v12H4V4h4z"/>
                    <path d="M8 4v5h8V4M8 14h8M8 18h5"/>
                </svg>
            </div>
            <div>
                <h3>Formulir Pemesanan</h3>
                <p>Lengkapi informasi kamar dan periode sewa.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('pemesanans.store') }}">
            @csrf

            {{-- CUSTOMER --}}
            @if (Auth::user()->role === 'admin')
                <div class="km-form-group">
                    <label for="customer_id">Customer</label>

                    <select name="customer_id" id="customer_id" required>
                        <option value="">-- Pilih Customer --</option>

                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}"
                                @selected(old('customer_id') == $customer->id)>
                                {{ $customer->nama_customer }}
                            </option>
                        @endforeach
                    </select>

                    @error('customer_id')
                        <span class="km-field-error">{{ $message }}</span>
                    @enderror
                </div>
            @else
                <div style="background:#f8f3eb;padding:15px;border-radius:10px;margin-bottom:20px;">
                    <strong style="color:#795b3c;">Informasi Pelanggan</strong>
                    <p style="margin:7px 0 0;color:#806f5d;font-size:14px;">
                        Pemesanan akan menggunakan profil pelanggan dari akun
                        yang sedang Anda gunakan.
                    </p>
                </div>
            @endif

            {{-- PILIH KAMAR --}}
            <div class="km-form-group">
                <label for="kamar_id">Kamar</label>

                <select name="kamar_id" id="kamar_id" required>
                    <option value="">-- Pilih Kamar --</option>

                    @foreach ($kamars as $kamar)
                        <option
                            value="{{ $kamar->id }}"
                            data-harga-harian="{{ $kamar->harga_harian }}"
                            data-harga-mingguan="{{ $kamar->harga_mingguan }}"
                            data-harga-bulanan="{{ $kamar->harga_bulanan }}"
                            @selected(old('kamar_id', $kamarTerpilihId ?? '') == $kamar->id)
                        >
                            {{ $kamar->nomor_kamar }} -
                            {{ $kamar->tipe_kamar }}
                        </option>
                    @endforeach
                </select>

                @error('kamar_id')
                    <span class="km-field-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- JENIS SEWA --}}
            <div class="km-form-group">
                <label for="tipe_sewa">Jenis Sewa</label>

                <select name="tipe_sewa" id="tipe_sewa" required>
                    <option value="">-- Pilih Jenis Sewa --</option>

                    <option value="harian" @selected(old('tipe_sewa') == 'harian')>
                        Harian
                    </option>

                    <option value="mingguan" @selected(old('tipe_sewa') == 'mingguan')>
                        Mingguan
                    </option>

                    <option value="bulanan" @selected(old('tipe_sewa') == 'bulanan')>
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
                    value="{{ old('tanggal_masuk') }}"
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
                    value="{{ old('tanggal_keluar') }}"
                    min="{{ old('tanggal_masuk', now()->toDateString()) }}"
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
                    placeholder="Tambahkan catatan pemesanan jika diperlukan..."
                >{{ old('catatan') }}</textarea>

                @error('catatan')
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
                    Estimasi dihitung berdasarkan tarif dan tanggal sewa.
                    Total akhir akan dihitung ulang oleh sistem saat pemesanan disimpan.
                </p>
            </div>

            <div class="km-form-divider"></div>

            {{-- TOMBOL --}}
            <div class="km-form-buttons">
                <button type="submit" class="km-save-btn">
                    Simpan Pemesanan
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

            function tambahBulanNoOverflow(tanggal) {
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

            function hitungTotalBulanan(harga, masuk, keluar) {
                let cursor = new Date(masuk);
                let jumlahBulan = 0;

                while (true) {
                    const berikutnya = tambahBulanNoOverflow(cursor);

                    if (berikutnya > keluar) break;

                    cursor = berikutnya;
                    jumlahBulan++;
                }

                const sisaHari = hitungHari(cursor, keluar);

                const jumlahHariDalamBulan = new Date(Date.UTC(
                    cursor.getUTCFullYear(),
                    cursor.getUTCMonth() + 1,
                    0
                )).getUTCDate();

                return {
                    total: (jumlahBulan * harga) +
                        (sisaHari / jumlahHariDalamBulan * harga),

                    keterangan: jumlahBulan + ' bulan' +
                        (sisaHari > 0 ? ' + ' + sisaHari + ' hari' : '')
                };
            }

            function resetPerhitungan() {
                jenisTarif.textContent = '-';
                hargaKamar.textContent = '-';
                durasiSewa.textContent = '-';
                totalHarga.textContent = 'Rp0';
            }

            function perbaruiPerhitungan() {

                const pilihan = kamarSelect.options[kamarSelect.selectedIndex];

                if (!pilihan || !pilihan.value) {
                    resetPerhitungan();
                    return;
                }

                const tipe = tipeSewa.value;

                if (!tipe) {
                    resetPerhitungan();
                    return;
                }

                let harga = 0;

                if (tipe === 'harian') {
                    harga = Number(pilihan.dataset.hargaHarian);
                } else if (tipe === 'mingguan') {
                    harga = Number(pilihan.dataset.hargaMingguan);
                } else if (tipe === 'bulanan') {
                    harga = Number(pilihan.dataset.hargaBulanan);
                }

                jenisTarif.textContent =
                    tipe.charAt(0).toUpperCase() + tipe.slice(1);

                hargaKamar.textContent = formatRupiah(harga) +
                    ' / ' + (tipe === 'harian' ? 'hari' : tipe === 'mingguan' ? 'minggu' : 'bulan');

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

                    const jumlahMinggu = Math.floor(jumlahHari / 7);
                    const sisaHari = jumlahHari % 7;

                    const hargaHarian = Number(pilihan.dataset.hargaHarian);

                    total = (jumlahMinggu * harga) +
                        (sisaHari * hargaHarian);

                    durasiSewa.textContent = jumlahMinggu + ' minggu' +
                        (sisaHari > 0 ? ' + ' + sisaHari + ' hari' : '');

                } else if (tipe === 'bulanan') {

                    const hasil = hitungTotalBulanan(harga, masuk, keluar);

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
