@extends('layouts.app')

@section('title', 'Katalog Kamar')
@section('page_heading', 'Katalog Kamar')

@section('content')

    <!-- HERO KATALOG -->
    <section class="km-catalog-hero">
        <div class="km-catalog-hero-content">
            <span>TEMUKAN HUNIAN IDEALMU</span>
            <h1>Kamar nyaman, suasana seperti rumah.</h1>
            <p>
                Temukan kamar kost yang sesuai kebutuhan
                dan anggaranmu dengan mudah.
            </p>
            <a href="#daftar-kamar" class="km-catalog-button">
                Cari Kamar
            </a>
        </div>
    </section>


    {{-- DAFTAR PILIHAN KOS --}}
    @if (!request()->filled('kos_id'))

        <section class="km-catalog-intro">
            <div>
                <span>PILIHAN HUNIAN</span>
                <h2>Temukan Kos Impianmu</h2>
                <p>Pilih kos terlebih dahulu untuk melihat kamar yang tersedia.</p>
            </div>

            <div class="km-catalog-count">
                {{ $kos->count() }} pilihan kos
            </div>
        </section>

        <section class="km-catalog-list" id="daftar-kos">

            @forelse($kos as $item)
                <article class="km-room-card">

                    <div class="km-room-image">

                        @if ($item->foto)
                            <img src="{{ asset('storage/' . $item->foto) }}" class="km-room-photo"
                                alt="Foto {{ $item->nama_kos }}">
                        @else
                            <div class="km-room-symbol">🏠</div>
                        @endif

                        <span class="km-room-image-caption">
                            KostMarket Living
                        </span>

                    </div>

                    <div class="km-room-content">

                        <span class="km-room-type">PILIHAN KOS</span>

                        <h3>{{ $item->nama_kos }}</h3>

                        <p class="km-room-description">
                            {{ $item->alamat ?: 'Alamat belum tersedia.' }}
                        </p>

                        <div class="km-room-price">
                            <strong>{{ $item->kamars->count() }}</strong>
                            <span> kamar</span>
                        </div>

                        <div class="km-room-actions">
                            <a href="{{ route('katalog-kamar', ['kos_id' => $item->id]) }}" class="km-room-detail">
                                Lihat Kamar
                                <span>→</span>
                            </a>
                        </div>

                    </div>

                </article>

            @empty

                <div class="km-catalog-empty">
                    <div>🏠</div>
                    <h3>Belum Ada Kos</h3>
                    <p>Belum ada pemilik yang menambahkan data kos.</p>
                </div>
            @endforelse

        </section>
    @else
        {{-- KATALOG KAMAR BERDASARKAN KOS --}}
        <section class="km-catalog-intro">
            <div>
                <span>PILIHAN HUNIAN</span>
                <h2>
                    {{ $kos->firstWhere('id', request('kos_id'))?->nama_kos ?? 'Katalog Kamar' }}
                </h2>
                <p>Pilih kamar yang sesuai kebutuhanmu.</p>
                <p id="jumlahKamar" style="margin-top:8px;color:#806f5d;">
                    {{ $kamars->count() }} kamar ditemukan
                </p>
            </div>

            <a href="{{ route('katalog-kamar') }}" class="km-catalog-button">
                Kembali ke Daftar Kos
            </a>
        </section>

        @if ($kamars->isNotEmpty())

            {{-- FILTER DAN PENCARIAN --}}
            <section class="km-filter-panel">

                <div class="km-search-box">
                    <span>🔍</span>
                    <input type="text" id="cariKamar" placeholder="Cari nomor kamar atau tipe kamar...">
                </div>

                <div class="km-filter-group">

                    <select id="filterTipe">
                        <option value="">Semua Tipe Kamar</option>

                        @foreach ($kamars->pluck('tipe_kamar')->unique() as $tipe)
                            <option value="{{ strtolower($tipe) }}">
                                {{ $tipe }}
                            </option>
                        @endforeach

                    </select>

                    <select id="filterStatus">
                        <option value="">Semua Status</option>
                        <option value="tersedia">Tersedia</option>
                        <option value="terisi">Terisi</option>
                    </select>

                    <select id="urutHarga">
                        <option value="">Urutkan Harga</option>
                        <option value="termurah">Harga Termurah</option>
                        <option value="termahal">Harga Termahal</option>
                    </select>

                    <button type="button" id="resetFilter">
                        ↻ Reset
                    </button>

                </div>

            </section>

            {{-- DAFTAR KAMAR --}}
            <section class="km-catalog-list" id="daftar-kamar">

                @foreach ($kamars as $kamar)
                    @php
                        $isAvailable = strtolower(trim($kamar->status)) === 'tersedia';
                    @endphp

                    <article class="km-room-card" data-nomor="{{ strtolower($kamar->nomor_kamar) }}"
                        data-tipe="{{ strtolower($kamar->tipe_kamar) }}" data-status="{{ strtolower($kamar->status) }}"
                        data-harga="{{ $kamar->harga }}">

                        <div class="km-room-image">

                            @if ($kamar->fotos->isNotEmpty())
                                <img src="{{ asset('storage/' . $kamar->fotos->first()->path) }}" class="km-room-photo"
                                    alt="Foto kamar {{ $kamar->nomor_kamar }}">
                            @else
                                <div class="km-room-symbol">🛏️</div>
                            @endif

                            <span class="km-room-number">
                                Kamar {{ $kamar->nomor_kamar }}
                            </span>

                            <span class="km-room-status {{ $isAvailable ? 'available' : 'unavailable' }}">
                                {{ ucfirst($kamar->status) }}
                            </span>

                        </div>

                        <div class="km-room-content">

                            <span class="km-room-type">
                                {{ $kamar->tipe_kamar }}
                            </span>

                            <h3>Kamar {{ $kamar->nomor_kamar }}</h3>

                            <p class="km-room-description">
                                {{ $kamar->deskripsi ?: 'Kamar kost nyaman untuk kebutuhan hunianmu.' }}
                            </p>

                            <div class="km-room-price">
                                <strong>
                                    Rp{{ number_format($kamar->harga, 0, ',', '.') }}
                                </strong>
                                <span>/ {{ $kamar->tipe_sewa === 'bulanan' ? 'bulan' : 'hari' }}</span>
                            </div>

                            <div class="km-room-actions">

                                <button type="button" class="km-room-detail" data-number="{{ $kamar->nomor_kamar }}"
                                    data-type="{{ $kamar->tipe_kamar }}" data-status="{{ ucfirst($kamar->status) }}"
                                    data-price="Rp{{ number_format($kamar->harga, 0, ',', '.') }}"
                                    data-description="{{ $kamar->deskripsi ?: 'Kamar kost nyaman untuk kebutuhan hunianmu.' }}"
                                    data-photos='@json($kamar->fotos->map(fn($foto) => asset('storage/' . $foto->path))->values())'
                                    data-facilities='@json($kamar->fasilitas->pluck('nama_fasilitas')->values())' onclick="lihatDetail(this)">
                                    data-unit="{{ $kamar->tipe_sewa === 'bulanan' ? '/ bulan' : '/ hari' }}"
                                    Lihat Detail
                                </button>

                                @if (Auth::check() && Auth::user()->role === 'pelanggan' && $isAvailable)
                                    <a href="{{ route('pemesanans.create', ['kamar_id' => $kamar->id]) }}"
                                        class="km-catalog-button">
                                        Pesan Sekarang
                                    </a>
                                @endif

                            </div>

                        </div>

                    </article>
                @endforeach

            </section>

            <div id="hasilKosong" class="km-catalog-empty" style="display:none;">
                <div>🔎</div>
                <h3>Kamar Tidak Ditemukan</h3>
                <p>Coba ubah kata pencarian atau filter kamar.</p>
            </div>
        @else
            <div class="km-catalog-empty">
                <div>🛏️</div>
                <h3>Belum Ada Kamar</h3>
                <p>Kos ini belum memiliki kamar yang terdaftar.</p>
            </div>

        @endif

    @endif


    <!-- HASIL PENCARIAN KOSONG -->
    <div id="hasilKosong" class="km-catalog-empty" style="display:none;">
        <div>🔎</div>
        <h3>Kamar Tidak Ditemukan</h3>
        <p>Coba ubah kata pencarian atau filter kamar.</p>
    </div>

    <!-- MODAL DETAIL -->
    <div class="km-modal-overlay" id="modalDetail">

        <div class="km-modal">

            <button type="button" class="km-modal-close" onclick="tutupDetail()">
                &times;
            </button>

            <span class="km-modal-label">DETAIL HUNIAN</span>

            <h2 id="detailNama">Detail Kamar</h2>

            <!-- GALERI FOTO -->
            <div class="km-detail-gallery">

                <img src="" id="detailFoto" alt="Foto kamar" style="display:none;">

                <div id="detailFotoKosong" class="km-detail-photo-empty">
                    🛏️
                </div>

                <button type="button" id="fotoSebelumnya" onclick="geserFoto(-1)">
                    &#10094;
                </button>

                <button type="button" id="fotoBerikutnya" onclick="geserFoto(1)">
                    &#10095;
                </button>

                <span id="nomorFoto">0 / 0</span>

            </div>

            <div class="km-modal-info">

                <p><strong>Tipe:</strong> <span id="detailTipe"></span></p>

                <p>
                    <strong>Harga:</strong>
                    <span id="detailHarga"></span>
                    <span id="detailSatuan"></span>
                </p>

                <p><strong>Status:</strong> <span id="detailStatus"></span></p>

                <p><strong>Deskripsi:</strong></p>

                <p id="detailDeskripsi"></p>

                <!-- FASILITAS KAMAR -->
                <p><strong>Fasilitas Kamar:</strong></p>

                <p id="detailFasilitas"></p>

            </div>

            <button type="button" class="km-catalog-button" onclick="tutupDetail()">
                Tutup Detail
            </button>

        </div>

    </div>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (!document.getElementById('cariKamar')) {
                return;
            }
            const cari = document.getElementById('cariKamar');
            const tipe = document.getElementById('filterTipe');
            const status = document.getElementById('filterStatus');
            const urut = document.getElementById('urutHarga');
            const reset = document.getElementById('resetFilter');
            const jumlah = document.getElementById('jumlahKamar');

            const daftar = document.getElementById('daftar-kamar');
            const kosong = document.getElementById('hasilKosong');

            function filterKamar() {

                const keyword = cari.value.toLowerCase();
                const pilihanTipe = tipe.value;
                const pilihanStatus = status.value;

                const kartu = Array.from(
                    daftar.querySelectorAll('.km-room-card')
                );

                let terlihat = [];

                kartu.forEach(function(card) {

                    const nomor = card.dataset.nomor;
                    const tipeKamar = card.dataset.tipe;
                    const statusKamar = card.dataset.status;

                    const cocokCari =
                        nomor.includes(keyword) ||
                        tipeKamar.includes(keyword);

                    const cocokTipe = !pilihanTipe || tipeKamar === pilihanTipe;

                    const cocokStatus = !pilihanStatus || statusKamar === pilihanStatus;

                    const tampil =
                        cocokCari && cocokTipe && cocokStatus;

                    card.style.display = tampil ? '' : 'none';

                    if (tampil) {
                        terlihat.push(card);
                    }

                });

                if (urut.value === 'termurah') {
                    terlihat.sort((a, b) =>
                        Number(a.dataset.harga) - Number(b.dataset.harga)
                    );
                }

                if (urut.value === 'termahal') {
                    terlihat.sort((a, b) =>
                        Number(b.dataset.harga) - Number(a.dataset.harga)
                    );
                }

                terlihat.forEach(card => daftar.appendChild(card));

                kosong.style.display =
                    terlihat.length === 0 ? 'block' : 'none';

                jumlah.textContent = terlihat.length + ' kamar ditemukan';
            }

            cari.addEventListener('input', filterKamar);
            tipe.addEventListener('change', filterKamar);
            status.addEventListener('change', filterKamar);
            urut.addEventListener('change', filterKamar);

            reset.addEventListener('click', function() {

                cari.value = '';
                tipe.value = '';
                status.value = '';
                urut.value = '';

                filterKamar();

            });

        });

        // VARIABEL GALERI FOTO
        let daftarFoto = [];
        let indexFoto = 0;

        // FUNGSI LIHAT DETAIL
        function lihatDetail(button) {

            document.getElementById('detailNama').textContent =
                'Kamar ' + button.dataset.number;

            document.getElementById('detailTipe').textContent =
                button.dataset.type;

            document.getElementById('detailHarga').textContent =
                button.dataset.price;

            document.getElementById('detailSatuan').textContent =
                button.dataset.unit;

            document.getElementById('detailStatus').textContent =
                button.dataset.status;

            document.getElementById('detailDeskripsi').textContent =
                button.dataset.description || 'Belum ada deskripsi kamar.';

            // MENAMPILKAN FASILITAS KAMAR
            const fasilitas = JSON.parse(button.dataset.facilities || '[]');

            document.getElementById('detailFasilitas').textContent =
                fasilitas.length > 0 ?
                fasilitas.join(', ') :
                'Belum ada fasilitas.';

            // Ambil seluruh foto kamar
            daftarFoto = JSON.parse(button.dataset.photos || '[]');
            indexFoto = 0;

            tampilkanFoto();

            document.getElementById('modalDetail').classList.add('active');

        }

        // FUNGSI MENAMPILKAN FOTO
        function tampilkanFoto() {

            const gambar = document.getElementById('detailFoto');
            const fotoKosong = document.getElementById('detailFotoKosong');
            const sebelumnya = document.getElementById('fotoSebelumnya');
            const berikutnya = document.getElementById('fotoBerikutnya');
            const nomor = document.getElementById('nomorFoto');

            if (daftarFoto.length === 0) {

                gambar.style.display = 'none';
                fotoKosong.style.display = 'flex';
                sebelumnya.style.display = 'none';
                berikutnya.style.display = 'none';

                nomor.textContent = '0 / 0';

                return;
            }

            const fotoBaru = daftarFoto[indexFoto];

            sebelumnya.style.display = daftarFoto.length > 1 ? 'block' : 'none';
            berikutnya.style.display = daftarFoto.length > 1 ? 'block' : 'none';

            nomor.textContent = (indexFoto + 1) + ' / ' + daftarFoto.length;

            // Foto lama mulai menghilang
            gambar.classList.add('slide-hidden');

            setTimeout(function() {

                const preload = new Image();

                preload.onload = function() {

                    gambar.onload = function() {
                        gambar.classList.remove('slide-hidden');
                    };

                    gambar.src = fotoBaru;
                    gambar.style.display = 'block';
                    fotoKosong.style.display = 'none';

                    // Beri kesempatan browser menerapkan opacity 0
                    requestAnimationFrame(function() {
                        requestAnimationFrame(function() {
                            gambar.classList.remove('slide-hidden');
                        });
                    });

                };

                preload.onerror = function() {

                    gambar.classList.remove('slide-hidden');

                    console.error('Foto gagal dimuat:', fotoBaru);

                };

                preload.src = fotoBaru;

            }, 250);

        }

        // FUNGSI GESER FOTO
        function geserFoto(arah) {

            if (daftarFoto.length <= 1) return;

            indexFoto += arah;

            if (indexFoto >= daftarFoto.length) {
                indexFoto = 0;
            }

            if (indexFoto < 0) {
                indexFoto = daftarFoto.length - 1;
            }

            tampilkanFoto();

        }

        // FUNGSI TUTUP MODAL
        function tutupDetail() {

            document.getElementById('modalDetail').classList.remove('active');

        }

        // TUTUP MODAL KETIKA KLIK BAGIAN LUAR
        document.addEventListener('DOMContentLoaded', function() {

            document.getElementById('modalDetail').addEventListener('click', function(e) {

                if (e.target === this) {
                    tutupDetail();
                }

            });

        });
    </script>
@endpush
