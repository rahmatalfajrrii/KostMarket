@extends('layouts.app')

@section('title', 'Detail Kos')
@section('page_heading', 'Detail Kos')

@section('content')

    <style>
        .km-detail-page {
            color: #493526;
            padding-bottom: 35px;
        }

        .km-detail-back {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: #765239;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 22px;
            transition: .2s;
        }

        .km-detail-back:hover {
            color: #b77b2b;
            transform: translateX(-3px);
        }

        .km-detail-hero {
            background: linear-gradient(125deg, #593b27, #825a37);
            border-radius: 22px;
            padding: 30px;
            color: white;
            display: grid;
            grid-template-columns: 1.1fr .9fr;
            gap: 28px;
            align-items: center;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(69, 39, 19, .13);
            margin-bottom: 25px;
        }

        .km-detail-hero-content {
            position: relative;
            z-index: 1;
        }

        .km-detail-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #f5d59d;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 13px;
        }

        .km-detail-hero h1 {
            font-size: clamp(25px, 3vw, 36px);
            line-height: 1.3;
            font-weight: 800;
            margin: 0 0 13px;
            color: #fff;
        }

        .km-detail-hero p {
            color: #f0e5d8;
            font-size: 13px;
            line-height: 1.8;
            margin: 0;
        }

        .km-detail-location {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            margin-top: 22px;
            color: #f8e7ca;
            font-size: 12px;
            line-height: 1.7;
        }

        .km-detail-hero-image {
            width: 100%;
            height: 235px;
            border-radius: 17px;
            overflow: hidden;
            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .2);
        }

        .km-detail-hero-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .km-detail-no-image {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #f3d7aa;
        }

        .km-detail-no-image svg {
            width: 65px;
            height: 65px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.3;
        }

        .km-detail-info-grid {
            display: grid;
            grid-template-columns: 1.3fr .7fr;
            gap: 20px;
            margin-bottom: 28px;
        }

        .km-detail-panel {
            background: #fff;
            border: 1px solid #eee4d8;
            border-radius: 17px;
            padding: 23px;
            box-shadow: 0 5px 18px rgba(70, 45, 25, .045);
        }

        .km-detail-panel h2 {
            color: #593b27;
            font-size: 16px;
            font-weight: 750;
            margin: 0 0 15px;
        }

        .km-detail-description {
            color: #817365;
            font-size: 13px;
            line-height: 1.9;
            margin: 0;
            white-space: pre-line;
        }

        .km-owner-info {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .km-owner-avatar {
            width: 47px;
            height: 47px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            background: #f7eddd;
            color: #95652f;
        }

        .km-owner-avatar svg {
            width: 23px;
            height: 23px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.7;
        }

        .km-owner-info strong {
            display: block;
            color: #563b29;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .km-owner-info span {
            display: block;
            color: #948577;
            font-size: 11px;
            word-break: break-word;
        }

        .km-room-section {
            margin-top: 10px;
        }

        .km-room-section-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 18px;
        }

        .km-room-section-heading h2 {
            color: #503723;
            font-size: 21px;
            font-weight: 800;
            margin: 0 0 5px;
        }

        .km-room-section-heading p {
            color: #998b7d;
            font-size: 12px;
            margin: 0;
        }

        .km-room-count {
            padding: 9px 14px;
            border-radius: 30px;
            background: #f8eddb;
            color: #94632d;
            font-size: 11px;
            font-weight: 700;
            white-space: nowrap;
        }

        .km-detail-room-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 19px;
        }

        .km-detail-room-card {
            background: white;
            border: 1px solid #eee5da;
            border-radius: 17px;
            overflow: hidden;
            transition: .25s ease;
            box-shadow: 0 5px 18px rgba(70, 45, 25, .045);
        }

        .km-detail-room-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 13px 27px rgba(70, 45, 25, .10);
            border-color: #e2c69d;
        }

        .km-detail-room-image {
            height: 185px;
            position: relative;
            background: #f3ede5;
            overflow: hidden;
        }

        .km-detail-room-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .4s ease;
        }

        .km-detail-room-card:hover .km-detail-room-image img {
            transform: scale(1.045);
        }

        .km-room-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #b39a7e;
        }

        .km-room-placeholder svg {
            width: 55px;
            height: 55px;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.3;
        }

        .km-room-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background: #fff;
            color: #88602e;
            border-radius: 7px;
            padding: 6px 10px;
            font-size: 10px;
            font-weight: 700;
            box-shadow: 0 3px 10px rgba(0, 0, 0, .08);
        }

        .km-detail-room-content {
            padding: 17px;
        }

        .km-detail-room-type {
            display: inline-block;
            color: #a5763d;
            background: #fbf3e7;
            padding: 5px 9px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        .km-detail-room-content h3 {
            color: #503723;
            font-size: 16px;
            font-weight: 750;
            margin: 0 0 9px;
        }

        .km-detail-room-description {
            color: #938577;
            font-size: 11px;
            line-height: 1.7;
            min-height: 38px;
            margin: 0 0 13px;
        }

        .km-detail-facilities {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 15px;
        }

        .km-detail-facility {
            color: #75614e;
            background: #f6f2ec;
            border-radius: 6px;
            padding: 5px 8px;
            font-size: 9px;
            font-weight: 600;
        }

        .km-detail-price {
            border-top: 1px solid #f0e9e0;
            padding-top: 13px;
            margin-bottom: 14px;
        }

        .km-detail-price small {
            display: block;
            color: #a09385;
            font-size: 10px;
            margin-bottom: 4px;
        }

        .km-detail-price strong {
            color: #9a672d;
            font-size: 19px;
            font-weight: 800;
        }

        .km-detail-price span {
            color: #9c9083;
            font-size: 10px;
        }

        .km-detail-booking {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 42px;
            border: 0;
            border-radius: 9px;
            background: #65452c;
            color: white;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
            transition: .2s;
        }

        .km-detail-booking:hover {
            background: #9a672d;
            color: white;
        }

        .km-detail-login-note {
            color: #9b8060;
            background: #fbf4e9;
            border-radius: 9px;
            padding: 11px;
            text-align: center;
            font-size: 10px;
            line-height: 1.6;
        }

        .km-detail-empty {
            background: white;
            border: 1px dashed #ddcbb6;
            border-radius: 17px;
            padding: 45px 20px;
            text-align: center;
        }

        .km-detail-empty svg {
            width: 48px;
            height: 48px;
            color: #b89a77;
            stroke: currentColor;
            fill: none;
            stroke-width: 1.4;
            margin-bottom: 12px;
        }

        .km-detail-empty h3 {
            color: #60442f;
            font-size: 16px;
            margin: 0 0 7px;
        }

        .km-detail-empty p {
            color: #9c8e7e;
            font-size: 12px;
            margin: 0;
        }

        @media(max-width: 1050px) {
            .km-detail-room-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 760px) {
            .km-detail-hero {
                grid-template-columns: 1fr;
                padding: 22px;
            }

            .km-detail-hero-image {
                height: 210px;
            }

            .km-detail-info-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 520px) {
            .km-detail-room-grid {
                grid-template-columns: 1fr;
            }

            .km-room-section-heading {
                align-items: flex-start;
                flex-direction: column;
            }

            .km-detail-hero h1 {
                font-size: 25px;
            }
        }

        /* TOMBOL AKSI KAMAR */

        .km-room-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 9px;
            margin-top: 14px;
        }

        .km-room-detail-btn,
        .km-detail-booking {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            min-height: 42px;
            border-radius: 9px;
            font-size: 11px;
            font-weight: 700;
            text-decoration: none;
            transition: all .25s ease;
            cursor: pointer;
        }

        .km-room-detail-btn {
            border: 1px solid #d8bd98;
            background: #fbf4e9;
            color: #76502e;
        }

        .km-room-detail-btn:hover {
            background: #f0e1c9;
            border-color: #b98b53;
            transform: translateY(-2px);
        }

        .km-room-actions .km-detail-booking {
            background: #65452c;
            color: white;
        }

        .km-room-actions .km-detail-booking:hover {
            background: #9a672d;
            transform: translateY(-2px);
        }

        .km-room-actions .km-detail-login-note {
            grid-column: 1 / -1;
        }

        /* MODAL DETAIL KAMAR */

        .km-room-modal {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(35, 24, 16, .72);
            backdrop-filter: blur(5px);
        }

        .km-room-modal.active {
            display: flex;
            animation: kmModalFade .25s ease;
        }

        @keyframes kmModalFade {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .km-room-modal-content {
            position: relative;
            width: 100%;
            max-width: 720px;
            max-height: 92vh;
            overflow-y: auto;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .25);
            animation: kmModalUp .3s ease;
        }

        @keyframes kmModalUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .km-room-modal-close {
            position: absolute;
            z-index: 5;
            top: 13px;
            right: 13px;
            width: 36px;
            height: 36px;
            border: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, .95);
            color: #593b27;
            font-size: 25px;
            cursor: pointer;
            box-shadow: 0 3px 12px rgba(0, 0, 0, .15);
        }

        .km-modal-gallery {
            position: relative;
            height: 340px;
            overflow: hidden;
            background: #f2ece3;
        }

        .km-modal-gallery img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            opacity: 1;
            transform: translateX(0) scale(1);
            transition: opacity .35s ease, transform .35s ease;
        }

        .km-modal-gallery img.slide-out {
            opacity: 0;
            transform: translateX(-25px) scale(.98);
        }

        .km-modal-gallery img.slide-in {
            opacity: 1;
            transform: translateX(0) scale(1);
        }

        .km-modal-no-photo {
            display: none;
            width: 100%;
            height: 100%;
            align-items: center;
            justify-content: center;
            color: #9d8569;
            font-size: 13px;
        }

        .km-gallery-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 39px;
            height: 39px;
            border: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, .92);
            color: #593b27;
            font-size: 20px;
            cursor: pointer;
            transition: .2s;
        }

        .km-gallery-arrow:hover {
            background: #fff;
            transform: translateY(-50%) scale(1.08);
        }

        .km-gallery-prev {
            left: 14px;
        }

        .km-gallery-next {
            right: 14px;
        }

        .km-gallery-counter {
            position: absolute;
            right: 15px;
            bottom: 14px;
            padding: 7px 12px;
            border-radius: 20px;
            background: rgba(0, 0, 0, .58);
            color: white;
            font-size: 11px;
        }

        .km-modal-thumbnails {
            display: flex;
            gap: 9px;
            padding: 12px 18px;
            overflow-x: auto;
            background: #faf7f2;
        }

        .km-modal-thumbnail {
            flex: 0 0 75px;
            width: 75px;
            height: 55px;
            padding: 0;
            border: 2px solid transparent;
            border-radius: 8px;
            overflow: hidden;
            background: #eee;
            cursor: pointer;
            opacity: .7;
            transition: .2s;
        }

        .km-modal-thumbnail.active {
            border-color: #a87538;
            opacity: 1;
        }

        .km-modal-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .km-modal-body {
            padding: 23px;
        }

        .km-modal-body h2 {
            margin: 0 0 7px;
            color: #503723;
            font-size: 23px;
            font-weight: 800;
        }

        .km-modal-type {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 6px;
            background: #fbf1e2;
            color: #96672f;
            font-size: 10px;
            font-weight: 700;
        }

        .km-modal-price {
            margin: 17px 0;
            padding: 15px;
            border-radius: 12px;
            background: #faf4e9;
        }

        .km-modal-price small {
            display: block;
            color: #927d65;
            font-size: 11px;
        }

        .km-modal-price strong {
            display: inline-block;
            margin-top: 5px;
            color: #95632d;
            font-size: 22px;
        }

        .km-modal-description {
            margin: 15px 0;
            color: #817365;
            font-size: 12px;
            line-height: 1.8;
            white-space: pre-line;
        }

        .km-modal-section-title {
            margin: 18px 0 10px;
            color: #593b27;
            font-size: 13px;
            font-weight: 800;
        }

        .km-modal-facilities {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
        }

        .km-modal-facilities span {
            padding: 7px 10px;
            border-radius: 7px;
            background: #f5f1eb;
            color: #75614e;
            font-size: 10px;
            font-weight: 600;
        }

        @media(max-width: 600px) {
            .km-room-actions {
                grid-template-columns: 1fr;
            }

            .km-modal-gallery {
                height: 230px;
            }

            .km-modal-body {
                padding: 18px;
            }

            .km-room-modal {
                padding: 10px;
            }
        }

        @media(prefers-reduced-motion: reduce) {

            .km-room-modal-content,
            .km-modal-gallery img,
            .km-room-modal {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>

    <div class="km-detail-page">

        {{-- KEMBALI KE KATALOG --}}
        <a href="{{ route('katalog-kos') }}" class="km-detail-back">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="m15 18-6-6 6-6" />
                <path d="M20 12H9" />
            </svg>
            Kembali ke Daftar Kos
        </a>

        {{-- INFORMASI UTAMA KOS --}}
        <section class="km-detail-hero">

            <div class="km-detail-hero-content">

                <div class="km-detail-eyebrow">
                    <span>●</span>
                    INFORMASI HUNIAN
                </div>

                <h1>{{ $kos->nama_kos }}</h1>

                <p>
                    {{ $kos->deskripsi ?: 'Temukan hunian nyaman yang sesuai dengan kebutuhanmu.' }}
                </p>

                <div class="km-detail-location">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z" />
                        <circle cx="12" cy="10" r="2.5" />
                    </svg>

                    <span>
                        {{ $kos->alamat ?: 'Alamat belum dicantumkan.' }}
                    </span>
                </div>

            </div>

            <div class="km-detail-hero-image">

                @if ($kos->foto)
                    <img src="{{ asset('storage/' . $kos->foto) }}" alt="Foto {{ $kos->nama_kos }}">
                @else
                    <div class="km-detail-no-image">
                        <svg viewBox="0 0 24 24">
                            <path d="M3 21h18" />
                            <path d="M5 21V7l8-4v18" />
                            <path d="M13 10h6v11" />
                            <path d="M8 9v1M8 13v1M8 17v1M16 14v1M16 18v1" />
                        </svg>
                    </div>
                @endif

            </div>

        </section>

        {{-- DESKRIPSI DAN PEMILIK --}}
        <section class="km-detail-info-grid">

            <div class="km-detail-panel">
                <h2>Tentang Kos Ini</h2>

                <p class="km-detail-description">
                    {{ $kos->deskripsi ?: 'Belum ada deskripsi tambahan untuk kos ini.' }}
                </p>
            </div>

            <div class="km-detail-panel">
                <h2>Informasi Pemilik</h2>

                <div class="km-owner-info">
                    <div class="km-owner-avatar">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M4 21a8 8 0 0 1 16 0" />
                        </svg>
                    </div>

                    <div>
                        <strong>{{ $kos->user->name ?? 'Pemilik Kos' }}</strong>
                        <span>Pemilik properti</span>
                    </div>
                </div>
            </div>

        </section>

        {{-- DAFTAR KAMAR --}}
        <section class="km-room-section">

            <div class="km-room-section-heading">
                <div>
                    <h2>Pilih Kamar yang Tersedia</h2>
                    <p>
                        Berikut kamar yang dapat kamu pesan di {{ $kos->nama_kos }}.
                    </p>
                </div>

                <div class="km-room-count">
                    {{ $kos->kamars->count() }} Kamar Tersedia
                </div>
            </div>

            @if ($kos->kamars->isNotEmpty())

                <div class="km-detail-room-grid">

                    @foreach ($kos->kamars as $kamar)
                        <article class="km-detail-room-card">

                            {{-- FOTO KAMAR --}}
                            <div class="km-detail-room-image">

                                @if ($kamar->fotos->isNotEmpty())
                                    <img src="{{ asset('storage/' . $kamar->fotos->first()->path) }}"
                                        alt="Kamar {{ $kamar->nomor_kamar }}" loading="lazy">
                                @else
                                    <div class="km-room-placeholder">
                                        <svg viewBox="0 0 24 24">
                                            <path d="M3 18v-5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5" />
                                            <path d="M3 16h18" />
                                            <path d="M5 11V7a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v4" />
                                            <path d="M12 11V8a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3" />
                                            <path d="M5 18v2M19 18v2" />
                                        </svg>
                                    </div>
                                @endif

                                <span class="km-room-badge">Tersedia</span>

                            </div>

                            <div class="km-detail-room-content">

                                <span class="km-detail-room-type">
                                    {{ $kamar->tipe_kamar }}
                                </span>

                                <h3>Kamar {{ $kamar->nomor_kamar }}</h3>

                                <p class="km-detail-room-description">
                                    {{ $kamar->deskripsi ?: 'Kamar nyaman untuk kebutuhan hunianmu.' }}
                                </p>

                                {{-- FASILITAS KAMAR --}}
                                @if ($kamar->fasilitas->isNotEmpty())
                                    <div class="km-detail-facilities">

                                        @foreach ($kamar->fasilitas->take(4) as $fasilitas)
                                            <span class="km-detail-facility">
                                                {{ $fasilitas->nama_fasilitas }}
                                            </span>
                                        @endforeach

                                        @if ($kamar->fasilitas->count() > 4)
                                            <span class="km-detail-facility">
                                                +{{ $kamar->fasilitas->count() - 4 }} lainnya
                                            </span>
                                        @endif

                                    </div>
                                @else
                                    <div class="km-detail-facilities">
                                        <span class="km-detail-facility">
                                            Fasilitas belum dicantumkan
                                        </span>
                                    </div>
                                @endif

                                {{-- HARGA KAMAR --}}
                                <div class="km-detail-price">
                                    <small>Harga sewa</small>

                                    <strong>
                                        Rp{{ number_format($kamar->harga, 0, ',', '.') }}
                                    </strong>

                                    <span>
                                        / {{ $kamar->tipe_sewa === 'bulanan' ? 'bulan' : 'hari' }}
                                    </span>
                                </div>

                                {{-- TOMBOL DETAIL DAN PEMESANAN --}}
                                <div class="km-room-actions">

                                    <button type="button" class="km-room-detail-btn" onclick="bukaDetailKamar(this)"
                                        data-number="{{ $kamar->nomor_kamar }}" data-type="{{ $kamar->tipe_kamar }}"
                                        data-price="{{ number_format($kamar->harga, 0, ',', '.') }}"
                                        data-unit="{{ $kamar->tipe_sewa === 'bulanan' ? 'bulan' : 'hari' }}"
                                        data-description="{{ $kamar->deskripsi ?: 'Kamar nyaman untuk kebutuhan hunianmu.' }}"
                                        data-photos="{{ $kamar->fotos->map(fn($foto) => asset('storage/' . $foto->path))->values()->toJson() }}"
                                        data-facilities="{{ $kamar->fasilitas->pluck('nama_fasilitas')->values()->toJson() }}">
                                        Lihat Detail
                                    </button>

                                    @if (Auth::check() && Auth::user()->role === 'pelanggan')
                                        <a href="{{ route('pemesanans.create', ['kamar_id' => $kamar->id]) }}"
                                            class="km-detail-booking">
                                            Pesan Kamar Ini
                                        </a>
                                    @else
                                        <div class="km-detail-login-note">
                                            Login menggunakan akun pelanggan untuk memesan kamar.
                                        </div>
                                    @endif

                                </div>

                            </div>

                        </article>
                    @endforeach

                </div>
            @else
                <div class="km-detail-empty">

                    <svg viewBox="0 0 24 24">
                        <path d="M3 18v-5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5" />
                        <path d="M3 16h18" />
                        <path d="M5 11V7a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v4" />
                        <path d="M12 11V8a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3" />
                    </svg>

                    <h3>Belum Ada Kamar Tersedia</h3>

                    <p>
                        Saat ini belum ada kamar yang tersedia di kos ini.
                        Silakan periksa kembali nanti.
                    </p>

                </div>

            @endif

        </section>

    </div>

    {{-- MODAL DETAIL KAMAR --}}
    <div class="km-room-modal" id="kmRoomModal">

        <div class="km-room-modal-content">

            <button type="button" class="km-room-modal-close" onclick="tutupDetailKamar()" aria-label="Tutup detail">
                &times;
            </button>

            <div class="km-modal-gallery">

                <img id="kmModalPhoto" src="" alt="Foto kamar">

                <div class="km-modal-no-photo" id="kmModalNoPhoto">
                    Foto kamar belum tersedia.
                </div>

                <button type="button" class="km-gallery-arrow km-gallery-prev" id="kmPhotoPrev"
                    onclick="geserFotoKamar(-1)" aria-label="Foto sebelumnya">
                    &#10094;
                </button>

                <button type="button" class="km-gallery-arrow km-gallery-next" id="kmPhotoNext" onclick="geserFotoKamar(1)"
                    aria-label="Foto berikutnya">
                    &#10095;
                </button>

                <div class="km-gallery-counter" id="kmPhotoCounter">
                    0 / 0
                </div>

            </div>

            <div class="km-modal-thumbnails" id="kmModalThumbnails"></div>

            <div class="km-modal-body">

                <span class="km-modal-type" id="kmModalType">Tipe Kamar</span>

                <h2 id="kmModalName">Detail Kamar</h2>

                <div class="km-modal-price">
                    <small>Harga sewa kamar</small>
                    <strong id="kmModalPrice">-</strong>
                    <small id="kmModalUnit"></small>
                </div>

                <h3 class="km-modal-section-title">Deskripsi Kamar</h3>
                <p class="km-modal-description" id="kmModalDescription"></p>

                <h3 class="km-modal-section-title">Fasilitas Kamar</h3>
                <div class="km-modal-facilities" id="kmModalFacilities"></div>

            </div>

        </div>

    </div>

    <script>
        let fotoKamar = [];
        let indexFotoKamar = 0;
        let sedangGantiFoto = false;

        function bukaDetailKamar(button) {
            const modal = document.getElementById('kmRoomModal');

            // Pindahkan modal langsung ke body agar posisinya
            // mengikuti seluruh ukuran layar, bukan area konten.
            if (modal.parentElement !== document.body) {
                document.body.appendChild(modal);
            }

            document.getElementById('kmModalName').textContent =
                'Kamar ' + button.dataset.number;

            document.getElementById('kmModalType').textContent =
                button.dataset.type;

            document.getElementById('kmModalPrice').textContent =
                'Rp' + button.dataset.price;

            document.getElementById('kmModalUnit').textContent =
                'per ' + button.dataset.unit;

            document.getElementById('kmModalDescription').textContent =
                button.dataset.description;

            const fasilitas = JSON.parse(button.dataset.facilities || '[]');
            const wadahFasilitas = document.getElementById('kmModalFacilities');

            wadahFasilitas.innerHTML = '';

            if (fasilitas.length > 0) {
                fasilitas.forEach(function(nama) {
                    const item = document.createElement('span');
                    item.textContent = nama;
                    wadahFasilitas.appendChild(item);
                });
            } else {
                wadahFasilitas.textContent = 'Belum ada fasilitas kamar.';
            }

            fotoKamar = JSON.parse(button.dataset.photos || '[]');
            indexFotoKamar = 0;
            sedangGantiFoto = false;

            buatThumbnailKamar();
            tampilkanFotoKamar(false);

            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function buatThumbnailKamar() {
            const wadah = document.getElementById('kmModalThumbnails');
            wadah.innerHTML = '';

            fotoKamar.forEach(function(url, index) {
                const tombol = document.createElement('button');

                tombol.type = 'button';
                tombol.className = 'km-modal-thumbnail';

                const gambar = document.createElement('img');
                gambar.src = url;
                gambar.alt = 'Foto kamar ' + (index + 1);

                tombol.appendChild(gambar);

                tombol.addEventListener('click', function() {
                    if (sedangGantiFoto || index === indexFotoKamar) {
                        return;
                    }

                    indexFotoKamar = index;
                    tampilkanFotoKamar(true);
                });

                wadah.appendChild(tombol);
            });
        }

        function tampilkanFotoKamar(animasi = true) {
            const gambar = document.getElementById('kmModalPhoto');
            const fotoKosong = document.getElementById('kmModalNoPhoto');
            const tombolPrev = document.getElementById('kmPhotoPrev');
            const tombolNext = document.getElementById('kmPhotoNext');
            const counter = document.getElementById('kmPhotoCounter');
            const thumbnails = document.querySelectorAll('.km-modal-thumbnail');

            if (fotoKamar.length === 0) {
                gambar.style.display = 'none';
                fotoKosong.style.display = 'flex';
                tombolPrev.style.display = 'none';
                tombolNext.style.display = 'none';
                counter.textContent = '0 / 0';

                document.getElementById('kmModalThumbnails').innerHTML = '';
                return;
            }

            const urlFoto = fotoKamar[indexFotoKamar];

            gambar.style.display = 'block';
            fotoKosong.style.display = 'none';

            tombolPrev.style.display = fotoKamar.length > 1 ? 'block' : 'none';
            tombolNext.style.display = fotoKamar.length > 1 ? 'block' : 'none';

            counter.textContent = (indexFotoKamar + 1) + ' / ' + fotoKamar.length;

            thumbnails.forEach(function(item, index) {
                item.classList.toggle('active', index === indexFotoKamar);
            });

            const preload = new Image();

            preload.onload = function() {
                if (!animasi) {
                    gambar.src = urlFoto;
                    gambar.classList.remove('slide-out', 'slide-in');
                    return;
                }

                sedangGantiFoto = true;
                gambar.classList.add('slide-out');

                setTimeout(function() {
                    gambar.onload = function() {
                        gambar.classList.remove('slide-out');
                        gambar.classList.add('slide-in');

                        setTimeout(function() {
                            gambar.classList.remove('slide-in');
                            sedangGantiFoto = false;
                        }, 350);
                    };

                    gambar.src = urlFoto;
                }, 180);
            };

            preload.onerror = function() {
                console.error('Foto kamar gagal dimuat:', urlFoto);
                gambar.style.display = 'none';
                fotoKosong.style.display = 'flex';
                sedangGantiFoto = false;
            };

            preload.src = urlFoto;
        }

        function geserFotoKamar(arah) {
            if (fotoKamar.length <= 1 || sedangGantiFoto) {
                return;
            }

            indexFotoKamar += arah;

            if (indexFotoKamar >= fotoKamar.length) {
                indexFotoKamar = 0;
            }

            if (indexFotoKamar < 0) {
                indexFotoKamar = fotoKamar.length - 1;
            }

            tampilkanFotoKamar(true);
        }

        function tutupDetailKamar() {
            document.getElementById('kmRoomModal').classList.remove('active');
            document.body.style.overflow = '';
        }

        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('kmRoomModal');

            modal.addEventListener('click', function(event) {
                if (event.target === modal) {
                    tutupDetailKamar();
                }
            });

            document.addEventListener('keydown', function(event) {
                if (!modal.classList.contains('active')) {
                    return;
                }

                if (event.key === 'Escape') {
                    tutupDetailKamar();
                }

                if (event.key === 'ArrowRight') {
                    geserFotoKamar(1);
                }

                if (event.key === 'ArrowLeft') {
                    geserFotoKamar(-1);
                }
            });
        });
    </script>

@endsection
