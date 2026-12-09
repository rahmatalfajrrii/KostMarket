@extends('layouts.app')

@section('title', $kos->nama_kos)
@section('page_heading', 'Detail Kos')

@section('content')
<div style="margin-bottom:20px;"><a href="{{ route('katalog-kos') }}">← Kembali ke katalog kos</a></div>
<div style="background:#fff;border:1px solid #e5e7eb;border-radius:14px;overflow:hidden;margin-bottom:24px;">
    @if ($kos->foto)
        <img src="{{ asset('storage/'.$kos->foto) }}" alt="{{ $kos->nama_kos }}" style="width:100%;max-height:340px;object-fit:cover;">
    @endif
    <div style="padding:22px;">
        <h2 style="margin-top:0;">{{ $kos->nama_kos }}</h2>
        <p><strong>Alamat:</strong> {{ $kos->alamat ?: 'Belum dicantumkan' }}</p>
        <p><strong>Pemilik:</strong> {{ $kos->user->name ?? '-' }}</p>
        <p>{{ $kos->deskripsi ?: 'Belum ada deskripsi kos.' }}</p>
    </div>
</div>
<h2>Pilih Kamar</h2>
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:18px;">
    @forelse ($kos->kamars as $kamar)
        <article style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;padding:18px;">
            @if ($kamar->fotos->first())
                <img src="{{ asset('storage/'.$kamar->fotos->first()->path) }}" alt="Kamar {{ $kamar->nomor_kamar }}" style="width:100%;height:150px;object-fit:cover;border-radius:8px;">
            @endif
            <h3>Kamar {{ $kamar->nomor_kamar }}</h3>
            <p>{{ $kamar->tipe_kamar }} · {{ ucfirst($kamar->tipe_sewa ?? 'harian') }}</p>
            <p><strong>Rp {{ number_format($kamar->harga, 0, ',', '.') }}</strong> / {{ $kamar->tipe_sewa === 'bulanan' ? 'bulan' : 'hari' }}</p>
            <p>{{ $kamar->deskripsi }}</p>
            @if ($kamar->fasilitas->isNotEmpty())
                <p>Fasilitas: {{ $kamar->fasilitas->pluck('nama_fasilitas')->join(', ') }}</p>
            @endif
            @auth
                @if (Auth::user()->role === 'pelanggan')
                    <a class="km-save-btn" href="{{ route('pemesanans.create', ['kamar_id' => $kamar->id]) }}">Pilih Kamar Ini</a>
                @elseif (Auth::user()->role === 'admin')
                    <span>Login sebagai admin untuk pengelolaan.</span>
                @else
                    <span>Login sebagai pelanggan untuk memesan kamar.</span>
                @endif
            @else
                <a class="km-save-btn" href="{{ route('login') }}">Login untuk Memesan</a>
            @endauth
        </article>
    @empty
        <p>Belum ada kamar tersedia di kos ini.</p>
    @endforelse
</div>
@endsection
