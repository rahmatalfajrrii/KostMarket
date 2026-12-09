@extends('layouts.app')

@section('title', 'Katalog Kos')
@section('page_heading', 'Katalog Kos')

@section('content')
<div class="km-page-header">
    <div>
        <h2>Temukan Kos yang Tepat</h2>
        <p>Lihat pilihan kos dan pilih kamar yang sesuai kebutuhanmu.</p>
    </div>
</div>

@if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

<div class="row" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:22px;">
    @forelse ($kos as $item)
        <article style="background:#fff;border:1px solid #e5e7eb;border-radius:14px;overflow:hidden;box-shadow:0 4px 14px #0000000a;">
            @if ($item->foto)
                <img src="{{ asset('storage/'.$item->foto) }}" alt="{{ $item->nama_kos }}" style="width:100%;height:190px;object-fit:cover;">
            @else
                <div style="height:190px;background:#f1f5f9;display:grid;place-items:center;color:#64748b;">Foto kos belum tersedia</div>
            @endif
            <div style="padding:18px;">
                <h3 style="margin:0 0 8px;">{{ $item->nama_kos }}</h3>
                <p style="color:#64748b;margin:0 0 10px;">{{ $item->alamat ?: 'Alamat belum dicantumkan' }}</p>
                <p style="margin:0 0 14px;">{{ $item->kamars->count() }} kamar tersedia</p>
                <a href="{{ route('katalog-kos.detail', $item) }}" class="km-save-btn">Lihat Kos & Pilih Kamar</a>
            </div>
        </article>
    @empty
        <div style="padding:28px;background:#fff;border-radius:12px;grid-column:1/-1;">
            <h3>Belum ada kos tersedia</h3>
            <p>Saat ini belum ada kos yang memiliki kamar berstatus tersedia.</p>
        </div>
    @endforelse
</div>
@endsection
