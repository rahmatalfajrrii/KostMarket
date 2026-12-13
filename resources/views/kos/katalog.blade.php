@extends('layouts.app')

@section('title', 'Katalog Kos')
@section('page_heading', 'Katalog Kos')

@section('content')


    <style>
        /* =========================================
               KOSTMARKET - KATALOG KOS
            ========================================= */

        .km-store-page {
            --km-brown: #633719;
            --km-dark: #452713;
            --km-gold: #d99632;
            --km-cream: #fbf5e9;
            --km-muted: #928477;
            --km-border: #eee5d9;

            width: 100%;
            color: #3f2c1d;
        }

        .km-store-page *,
        .km-store-page *::before,
        .km-store-page *::after {
            box-sizing: border-box;
        }

        /* HERO */

        .km-store-hero {
            position: relative;
            min-height: 245px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
            padding: 38px 45px;
            margin-bottom: 32px;
            overflow: hidden;

            color: white;
            background:
                radial-gradient(circle at 85% 20%, rgba(255, 255, 255, .13), transparent 25%),
                linear-gradient(115deg, #452713, #704426 65%, #98683a);

            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(69, 39, 19, .13);
        }

        .km-store-hero::before,
        .km-store-hero::after {
            content: "";
            position: absolute;
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 50%;
            pointer-events: none;
        }

        .km-store-hero::before {
            width: 300px;
            height: 300px;
            right: 80px;
            top: -200px;
        }

        .km-store-hero::after {
            width: 250px;
            height: 250px;
            right: -80px;
            bottom: -170px;
        }

        .km-store-hero-content {
            position: relative;
            z-index: 1;
            max-width: 570px;
        }

        .km-store-eyebrow {
            display: inline-block;
            margin-bottom: 17px;
            padding: 8px 14px;

            color: #f4d9a8;
            background: rgba(255, 255, 255, .10);
            border: 1px solid rgba(255, 255, 255, .18);
            border-radius: 30px;

            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .km-store-hero h1 {
            margin: 0 0 13px;
            color: #fffaf2;
            font-size: clamp(26px, 3vw, 36px);
            line-height: 1.3;
            font-weight: 800;
        }

        .km-store-hero p {
            max-width: 490px;
            margin: 0;
            color: rgba(255, 255, 255, .79);
            font-size: 13px;
            line-height: 1.9;
        }

        .km-store-hero-note {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 20px;

            color: #f4d9a8;
            font-size: 11px;
        }

        .km-store-hero-note svg {
            width: 16px;
            height: 16px;
        }

        .km-store-hero-decoration {
            position: relative;
            z-index: 1;

            width: 150px;
            height: 150px;
            flex: 0 0 150px;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #f2d19a;
            background: rgba(255, 255, 255, .09);
            border: 1px solid rgba(255, 255, 255, .16);
            border-radius: 30px;

            transform: rotate(-5deg);
        }

        .km-store-hero-decoration svg {
            width: 105px;
            height: 105px;
        }

        /* HEADER */

        .km-store-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 21px;
        }

        .km-store-section-label {
            color: #b17a35;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.7px;
        }

        .km-store-heading h2 {
            margin: 7px 0;
            color: #452713;
            font-size: 23px;
            font-weight: 800;
        }

        .km-store-heading p {
            margin: 0;
            color: var(--km-muted);
            font-size: 12px;
            line-height: 1.7;
        }

        .km-store-summary {
            min-width: 115px;
            padding: 13px 18px;
            text-align: center;

            background: #f7eddd;
            border: 1px solid #ecddc4;
            border-radius: 12px;
        }

        .km-store-summary strong {
            display: block;
            color: var(--km-brown);
            font-size: 22px;
            font-weight: 800;
        }

        .km-store-summary span {
            color: #92734f;
            font-size: 10px;
        }

        /* SEARCH */

        .km-store-search {
            display: flex;
            align-items: center;
            gap: 12px;

            height: 55px;
            padding: 0 16px;
            margin-bottom: 24px;

            background: #fffdf9;
            border: 1px solid var(--km-border);
            border-radius: 12px;

            box-shadow: 0 5px 18px rgba(69, 39, 19, .035);
            transition: .25s;
        }

        .km-store-search:focus-within {
            border-color: #c18a3d;
            box-shadow: 0 0 0 4px rgba(193, 138, 61, .09);
        }

        .km-store-search>svg {
            width: 19px;
            height: 19px;
            flex: 0 0 19px;
            color: #a17a4d;
        }

        .km-store-search input {
            width: 100%;
            height: 100%;
            padding: 0;

            color: #493321;
            background: transparent;
            border: none;
            outline: none;
            box-shadow: none;

            font-family: inherit;
            font-size: 12px;
        }

        .km-store-search input:focus {
            border: none;
            outline: none;
            box-shadow: none;
        }

        .km-store-search input::placeholder {
            color: #a99d90;
        }

        .km-store-search button {
            padding: 7px 12px;
            color: #93632f;
            background: #f7eddd;
            border: none;
            border-radius: 7px;
            font-family: inherit;
            font-size: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        .km-store-search button:hover {
            color: white;
            background: var(--km-brown);
        }

        /* GRID KOS */

        .km-store-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 23px;
            align-items: stretch;
        }

        /* KARTU */

        .km-store-card {
            min-width: 0;
            overflow: hidden;

            background: #fff;
            border: 1px solid #eee8df;
            border-radius: 15px;

            box-shadow: 0 5px 20px rgba(69, 39, 19, .045);
            transition: transform .25s ease, box-shadow .25s ease;
        }

        .km-store-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 32px rgba(69, 39, 19, .12);
        }

        .km-store-image-link {
            display: block;
            color: inherit;
            text-decoration: none;
        }

        .km-store-image {
            position: relative;
            height: 210px;
            overflow: hidden;
            background: #f0e7d9;
        }

        .km-store-image img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            transition: transform .5s ease;
        }

        .km-store-card:hover .km-store-image img {
            transform: scale(1.06);
        }

        .km-store-image-placeholder {
            width: 100%;
            height: 100%;

            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 10px;

            color: #987650;
            background: linear-gradient(135deg, #f5ecdd, #eaddc8);
        }

        .km-store-image-placeholder svg {
            width: 52px;
            height: 52px;
        }

        .km-store-image-placeholder span {
            font-size: 11px;
            font-weight: 600;
        }

        .km-store-image-badge {
            position: absolute;
            top: 13px;
            left: 13px;

            padding: 7px 11px;

            color: #fff;
            background: rgba(69, 39, 19, .80);
            border-radius: 30px;

            font-size: 9px;
            font-weight: 700;
            letter-spacing: .7px;
            backdrop-filter: blur(5px);
        }

        /* ISI KARTU */

        .km-store-card-body {
            padding: 19px;
        }

        .km-store-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 10px;
        }

        .km-store-category {
            color: #a17a4d;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .km-store-room-count {
            padding: 6px 10px;
            color: #34734e;
            background: #eaf5ed;
            border-radius: 30px;
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }

        .km-store-card-body h3 {
            margin: 0 0 11px;
            color: #432d1d;
            font-size: 17px;
            font-weight: 800;
            line-height: 1.45;
            overflow-wrap: anywhere;
        }

        .km-store-address {
            display: flex;
            align-items: flex-start;
            gap: 8px;

            min-height: 39px;
            color: #887d72;

            font-size: 11px;
            line-height: 1.7;
        }

        .km-store-address svg {
            width: 16px;
            height: 16px;
            flex: 0 0 16px;
            margin-top: 2px;
            color: #b1844e;
        }

        .km-store-description {
            min-height: 53px;
            margin: 13px 0;

            color: #95897d;
            font-size: 11px;
            line-height: 1.75;
        }

        .km-store-card-divider {
            height: 1px;
            margin: 14px 0;
            background: #f0ebe4;
        }

        /* TOMBOL DETAIL */

        .km-store-detail-button {
            min-height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;

            padding: 10px 14px;

            color: white !important;
            background: var(--km-brown);
            border: 1px solid var(--km-brown);
            border-radius: 9px;

            font-size: 11px;
            font-weight: 700;
            text-decoration: none !important;

            transition: .25s;
        }

        .km-store-detail-button:hover {
            color: white !important;
            background: var(--km-dark);
            border-color: var(--km-dark);
            box-shadow: 0 6px 15px rgba(69, 39, 19, .15);
        }

        .km-store-detail-button svg {
            width: 17px;
            height: 17px;
            transition: transform .2s;
        }

        .km-store-detail-button:hover svg {
            transform: translateX(4px);
        }

        /* EMPTY STATE */

        .km-store-empty {
            grid-column: 1 / -1;
            padding: 55px 22px;

            text-align: center;
            background: #fffdf9;
            border: 1px dashed #dfd2c0;
            border-radius: 15px;
        }

        .km-store-empty[hidden],
        .km-store-card[hidden] {
            display: none !important;
        }

        .km-store-empty-icon {
            width: 65px;
            height: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;

            color: #987650;
            background: #f7eddd;
            border-radius: 18px;
        }

        .km-store-empty-icon svg {
            width: 35px;
            height: 35px;
        }

        .km-store-empty h3 {
            margin: 0 0 8px;
            color: #513820;
            font-size: 17px;
        }

        .km-store-empty p {
            max-width: 420px;
            margin: 0 auto;
            color: #928579;
            font-size: 12px;
            line-height: 1.7;
        }

        /* TABLET */

        @media (max-width: 1050px) {
            .km-store-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .km-store-hero {
                min-height: 220px;
            }
        }

        /* MOBILE */

        @media (max-width: 650px) {
            .km-store-hero {
                min-height: 205px;
                padding: 27px 23px;
                border-radius: 15px;
            }

            .km-store-hero-decoration {
                display: none;
            }

            .km-store-hero h1 {
                font-size: 25px;
            }

            .km-store-hero p {
                font-size: 12px;
            }

            .km-store-toolbar {
                align-items: flex-start;
                flex-direction: column;
                gap: 13px;
            }

            .km-store-heading h2 {
                font-size: 20px;
            }

            .km-store-summary {
                display: flex;
                align-items: center;
                gap: 9px;
                padding: 9px 13px;
            }

            .km-store-summary strong {
                font-size: 16px;
            }

            .km-store-grid {
                grid-template-columns: 1fr;
                gap: 17px;
            }

            .km-store-image {
                height: 220px;
            }

            .km-store-card-body {
                padding: 17px;
            }

            .km-store-search {
                height: 51px;
                padding: 0 11px;
            }
        }


        /* Logo identitas setiap kos */
        .km-store-kos-identity {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 11px;
            min-width: 0;
        }

        .km-store-kos-identity h3 {
            margin: 0;
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .km-store-kos-logo {
            width: 43px;
            height: 43px;
            flex: 0 0 43px;
            object-fit: contain;
            padding: 4px;
            background: #fbf5e9;
            border: 1px solid #eee5d9;
            border-radius: 10px;
        }
    </style>


    <div class="km-store-page">

        {{-- HEADER KATALOG --}}
        <section class="km-store-hero">
            <div class="km-store-hero-content">
                <span class="km-store-eyebrow">KOSTMARKET LIVING</span>

                <h1>Temukan Kos yang Tepat untukmu.</h1>

                <p>
                    Jelajahi berbagai pilihan hunian, temukan kos yang sesuai
                    kebutuhanmu, lalu pilih kamar yang tersedia.
                </p>

                <div class="km-store-hero-note">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" />
                        <circle cx="12" cy="10" r="2.5" />
                    </svg>
                    <span>Pilihan hunian dalam satu platform</span>
                </div>
            </div>

            <div class="km-store-hero-decoration" aria-hidden="true">
                <svg viewBox="0 0 220 190" fill="none">
                    <path d="M25 91 110 20l85 71" stroke="currentColor" stroke-width="9" stroke-linecap="round"
                        stroke-linejoin="round" />
                    <path d="M47 80v88h126V80" stroke="currentColor" stroke-width="9" stroke-linecap="round"
                        stroke-linejoin="round" />
                    <path d="M91 168v-53h38v53" stroke="currentColor" stroke-width="8" stroke-linejoin="round" />
                    <rect x="65" y="91" width="20" height="20" rx="5" fill="currentColor" />
                    <rect x="135" y="91" width="20" height="20" rx="5" fill="currentColor" />
                </svg>
            </div>
        </section>

        {{-- RINGKASAN DAN PENCARIAN --}}
        <section class="km-store-toolbar">

            <div class="km-store-heading">
                <span class="km-store-section-label">JELAJAHI HUNIAN</span>
                <h2>Pilihan Kos untukmu</h2>
                <p>
                    Pilih salah satu kos untuk melihat informasi dan kamar
                    yang tersedia di dalamnya.
                </p>
            </div>

            <div class="km-store-summary">
                <strong>{{ $kos->count() }}</strong>
                <span>Kos tersedia</span>
            </div>

        </section>

        <section class="km-store-search">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
                <circle cx="11" cy="11" r="7" />
                <path d="m16 16 4 4" />
            </svg>

            <input type="search" id="kmCariKos" placeholder="Cari nama kos atau alamat..." autocomplete="off"
                aria-label="Cari nama kos atau alamat">

            <button type="button" id="kmResetCari" aria-label="Hapus pencarian">
                Reset
            </button>
        </section>

        {{-- DAFTAR KOS --}}
        <section class="km-store-grid" id="kmDaftarKos">

            @forelse ($kos as $item)
                <article class="km-store-card"
                    data-search="{{ strtolower($item->nama_kos . ' ' . ($item->alamat ?? '')) }}">

                    {{-- FOTO KOS --}}
                    <a href="{{ route('katalog-kos.detail', $item) }}" class="km-store-image-link"
                        aria-label="Lihat {{ $item->nama_kos }}">
                        <div class="km-store-image">

                            @if ($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}" alt="Foto {{ $item->nama_kos }}"
                                    loading="lazy">
                            @else
                                <div class="km-store-image-placeholder">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m3 10 9-7 9 7" />
                                        <path d="M5 9v12h14V9" />
                                        <path d="M9 21v-7h6v7" />
                                    </svg>
                                    <span>Foto kos belum tersedia</span>
                                </div>
                            @endif

                            <span class="km-store-image-badge">
                                KOS TERSEDIA
                            </span>
                        </div>
                    </a>

                    {{-- INFORMASI KOS --}}
                    <div class="km-store-card-body">

                        <div class="km-store-card-top">
                            <span class="km-store-category">
                                PILIHAN HUNIAN
                            </span>

                            <span class="km-store-room-count">
                                {{ $item->kamars->count() }} kamar
                            </span>
                        </div>


                        <div class="km-store-kos-identity">

                            @if ($item->logo_kos)
                                <img src="{{ asset('storage/' . $item->logo_kos) }}" alt="Logo {{ $item->nama_kos }}"
                                    class="km-store-kos-logo" loading="lazy">
                            @endif

                            <h3>{{ $item->nama_kos }}</h3>

                        </div>


                        <div class="km-store-address">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z" />
                                <circle cx="12" cy="10" r="2.5" />
                            </svg>

                            <span>
                                {{ $item->alamat ?: 'Alamat belum dicantumkan' }}
                            </span>
                        </div>

                        @if ($item->deskripsi)
                            <p class="km-store-description">
                                {{ \Illuminate\Support\Str::limit($item->deskripsi, 105) }}
                            </p>
                        @else
                            <p class="km-store-description">
                                Temukan pilihan kamar yang sesuai dengan kebutuhan
                                hunianmu di {{ $item->nama_kos }}.
                            </p>
                        @endif

                        <div class="km-store-card-divider"></div>

                        <a href="{{ route('katalog-kos.detail', $item) }}" class="km-store-detail-button">
                            <span>Lihat Kos & Pilih Kamar</span>

                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                                <path d="m13 6 6 6-6 6" />
                            </svg>
                        </a>

                    </div>

                </article>

            @empty

                <div class="km-store-empty">
                    <div class="km-store-empty-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="m3 10 9-7 9 7" />
                            <path d="M5 9v12h14V9" />
                            <path d="M9 21v-7h6v7" />
                        </svg>
                    </div>

                    <h3>Belum Ada Kos Tersedia</h3>

                    <p>
                        Saat ini belum ada kos yang memiliki kamar
                        berstatus tersedia. Silakan kunjungi kembali nanti.
                    </p>

                </div>
            @endforelse

            {{-- HASIL PENCARIAN KOSONG --}}
            <div class="km-store-empty" id="kmKosTidakDitemukan" hidden>
                <h3>Kos Tidak Ditemukan</h3>
                <p>Coba gunakan nama kos atau alamat yang berbeda.</p>
            </div>

        </section>

    </div>

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const input = document.getElementById('kmCariKos');
            const reset = document.getElementById('kmResetCari');
            const daftar = document.getElementById('kmDaftarKos');
            const kosong = document.getElementById('kmKosTidakDitemukan');

            if (!input || !daftar || !reset || !kosong) {
                return;
            }

            const kartu = Array.from(
                daftar.querySelectorAll('.km-store-card')
            );

            function cariKos() {
                const keyword = input.value.trim().toLowerCase();
                let jumlahTampil = 0;

                kartu.forEach(function(card) {
                    const informasi = card.dataset.search || '';
                    const cocok = informasi.includes(keyword);

                    card.hidden = !cocok;

                    if (cocok) {
                        jumlahTampil++;
                    }
                });

                kosong.hidden = jumlahTampil > 0;
            }

            input.addEventListener('input', cariKos);

            reset.addEventListener('click', function() {
                input.value = '';
                cariKos();
                input.focus();
            });

        });
    </script>
@endpush
