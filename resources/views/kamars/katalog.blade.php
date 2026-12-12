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
                                    data-unit="{{ $kamar->tipe_sewa === 'bulanan' ? '/ bulan' : '/ hari' }}"
                                    data-description="{{ $kamar->deskripsi ?: 'Kamar kost nyaman untuk kebutuhan hunianmu.' }}"
                                    data-photos='@json($kamar->fotos->map(fn($foto) => asset('storage/' . $foto->path))->values())'
                                    data-facilities='@json($kamar->fasilitas->pluck('nama_fasilitas')->values())' onclick="lihatDetail(this)">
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
    <!-- MODAL DETAIL KAMAR -->
    <div class="km-modal-overlay" id="modalDetail">

        <div class="km-detail-modal">

            <button type="button" class="km-detail-close" onclick="tutupDetail()">
                &times;
            </button>

            <div class="km-detail-header">
                <span>INFORMASI HUNIAN</span>
                <h2 id="detailNama">Detail Kamar</h2>
                <p>Kenali lebih dekat kamar pilihanmu sebelum melakukan pemesanan.</p>
            </div>

            <!-- GALERI FOTO -->
            <div class="km-detail-gallery">

                <img src="" id="detailFoto" alt="Foto kamar">

                <div id="detailFotoKosong" class="km-detail-photo-empty">
                    <span>Foto kamar belum tersedia</span>
                </div>

                <button type="button" id="fotoSebelumnya" class="km-gallery-arrow prev" onclick="geserFoto(-1)"
                    aria-label="Foto sebelumnya">
                    &#10094;
                </button>

                <button type="button" id="fotoBerikutnya" class="km-gallery-arrow next" onclick="geserFoto(1)"
                    aria-label="Foto berikutnya">
                    &#10095;
                </button>

                <div class="km-gallery-counter" id="nomorFoto">
                    0 / 0
                </div>

            </div>

            <!-- THUMBNAIL FOTO -->
            <div class="km-detail-thumbnails" id="detailThumbnails"></div>

            <!-- INFORMASI KAMAR -->
            <div class="km-detail-body">

                <div class="km-detail-main-info">

                    <div>
                        <span class="km-detail-caption">TIPE KAMAR</span>
                        <strong id="detailTipe">-</strong>
                    </div>

                    <div>
                        <span class="km-detail-caption">STATUS KAMAR</span>
                        <strong id="detailStatus" class="km-detail-status">-</strong>
                    </div>

                </div>

                <div class="km-detail-price-box">
                    <span>Harga Sewa Kamar</span>
                    <div>
                        <strong id="detailHarga">-</strong>
                        <span id="detailSatuan"></span>
                    </div>
                </div>

                <div class="km-detail-section">
                    <h3>Deskripsi Kamar</h3>
                    <p id="detailDeskripsi">-</p>
                </div>

                <div class="km-detail-section">
                    <h3>Fasilitas Kamar</h3>
                    <div id="detailFasilitas" class="km-detail-facilities">
                        -
                    </div>
                </div>

            </div>

            <div class="km-detail-footer">
                <button type="button" class="km-detail-close-button" onclick="tutupDetail()">
                    Tutup Detail
                </button>
            </div>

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

        // ======================================
        // GALERI FOTO DETAIL KAMAR
        // ======================================

        let daftarFoto = [];
        let indexFoto = 0;
        let animasiFotoBerjalan = false;

        function lihatDetail(button) {

            document.getElementById('detailNama').textContent =
                'Kamar ' + button.dataset.number;

            document.getElementById('detailTipe').textContent =
                button.dataset.type;

            document.getElementById('detailHarga').textContent =
                button.dataset.price;

            document.getElementById('detailSatuan').textContent =
                button.dataset.unit;

            const status = document.getElementById('detailStatus');

            status.textContent = button.dataset.status;
            status.className = 'km-detail-status ' +
                (button.dataset.status.toLowerCase() === 'tersedia' ?
                    'tersedia' :
                    'terisi');

            document.getElementById('detailDeskripsi').textContent =
                button.dataset.description || 'Belum ada deskripsi kamar.';

            // FASILITAS
            const fasilitas = JSON.parse(
                button.dataset.facilities || '[]'
            );

            const wadahFasilitas =
                document.getElementById('detailFasilitas');

            wadahFasilitas.innerHTML = '';

            if (fasilitas.length > 0) {

                fasilitas.forEach(function(nama) {

                    const item = document.createElement('span');

                    item.className = 'km-facility-chip';
                    item.textContent = nama;

                    wadahFasilitas.appendChild(item);

                });

            } else {

                wadahFasilitas.textContent =
                    'Belum ada fasilitas yang ditambahkan.';

            }

            // FOTO KAMAR
            daftarFoto = JSON.parse(
                button.dataset.photos || '[]'
            );

            indexFoto = 0;
            animasiFotoBerjalan = false;

            buatThumbnail();
            tampilkanFoto(false);

            document.getElementById('modalDetail').classList.add('active');

            document.body.classList.add('km-modal-open');

        }

        // MEMBUAT THUMBNAIL
        function buatThumbnail() {

            const wadah = document.getElementById('detailThumbnails');

            wadah.innerHTML = '';

            daftarFoto.forEach(function(foto, index) {

                const thumbnail = document.createElement('button');

                thumbnail.type = 'button';
                thumbnail.className = 'km-detail-thumbnail';

                thumbnail.innerHTML = `
                    <img src="${foto}" alt="Foto kamar ${index + 1}">
                `;

                thumbnail.addEventListener('click', function() {

                    if (index === indexFoto || animasiFotoBerjalan) return;

                    indexFoto = index;
                    tampilkanFoto(true);

                });

                wadah.appendChild(thumbnail);

            });

        }

        // MENAMPILKAN FOTO
        function tampilkanFoto(denganAnimasi = true) {

            const gambar = document.getElementById('detailFoto');
            const fotoKosong = document.getElementById('detailFotoKosong');

            const sebelumnya = document.getElementById('fotoSebelumnya');
            const berikutnya = document.getElementById('fotoBerikutnya');

            const nomor = document.getElementById('nomorFoto');
            const thumbnails = document.querySelectorAll('.km-detail-thumbnail');

            if (daftarFoto.length === 0) {

                gambar.style.display = 'none';
                fotoKosong.style.display = 'flex';

                sebelumnya.style.display = 'none';
                berikutnya.style.display = 'none';

                nomor.textContent = '0 / 0';

                document.getElementById('detailThumbnails').innerHTML = '';

                return;

            }

            const fotoBaru = daftarFoto[indexFoto];

            sebelumnya.style.display =
                daftarFoto.length > 1 ? 'flex' : 'none';

            berikutnya.style.display =
                daftarFoto.length > 1 ? 'flex' : 'none';

            nomor.textContent =
                (indexFoto + 1) + ' / ' + daftarFoto.length;

            // PRELOAD FOTO SEBELUM DITAMPILKAN
            const preload = new Image();

            preload.onload = function() {

                if (denganAnimasi) {

                    animasiFotoBerjalan = true;

                    gambar.classList.add('foto-keluar');

                    setTimeout(function() {

                        gambar.src = fotoBaru;

                        gambar.onload = function() {

                            gambar.classList.remove('foto-keluar');
                            gambar.classList.add('foto-masuk');

                            setTimeout(function() {
                                gambar.classList.remove('foto-masuk');
                                animasiFotoBerjalan = false;
                            }, 450);

                        };

                        gambar.src = fotoBaru;

                    }, 250);

                } else {

                    gambar.src = fotoBaru;
                    gambar.classList.remove('foto-keluar', 'foto-masuk');

                }

                gambar.style.display = 'block';
                fotoKosong.style.display = 'none';

            };

            preload.onerror = function() {

                console.error('Foto gagal dimuat:', fotoBaru);
                animasiFotoBerjalan = false;

            };

            preload.src = fotoBaru;

            // THUMBNAIL AKTIF
            thumbnails.forEach(function(item, index) {

                item.classList.toggle('active', index === indexFoto);

            });

        }

        // GESER FOTO
        function geserFoto(arah) {

            if (daftarFoto.length <= 1 || animasiFotoBerjalan) return;

            indexFoto += arah;

            if (indexFoto >= daftarFoto.length) {
                indexFoto = 0;
            }

            if (indexFoto < 0) {
                indexFoto = daftarFoto.length - 1;
            }

            tampilkanFoto(true);

        }

        // TUTUP MODAL
        function tutupDetail() {

            document.getElementById('modalDetail').classList.remove('active');

            document.body.classList.remove('km-modal-open');

        }

        // KLIK AREA LUAR MODAL
        document.addEventListener('DOMContentLoaded', function() {

            const modal = document.getElementById('modalDetail');

            modal.addEventListener('click', function(event) {

                if (event.target === modal) {
                    tutupDetail();
                }

            });

            // TUTUP DENGAN TOMBOL ESC
            document.addEventListener('keydown', function(event) {

                if (event.key === 'Escape') {
                    tutupDetail();
                }

                if (modal.classList.contains('active') && event.key === 'ArrowRight') {
                    geserFoto(1);
                }

                if (modal.classList.contains('active') && event.key === 'ArrowLeft') {
                    geserFoto(-1);
                }

            });

        });
    @endpush
