@extends('layouts.app')

@section('title', 'Detail Kos')
@section('page_heading', 'Detail Kos')

@section('content')

<div class="km-page-heading">
    <div>
        <h1>Detail Kos</h1>
        <p>Informasi lengkap properti kos yang terdaftar di KostMarket.</p>
    </div>

    <div style="display:flex; gap:10px;">
        <a href="{{ route('kos.index') }}" class="btn">Kembali</a>
        <a href="{{ route('kos.edit', $kos->id) }}" class="btn">Edit Kos</a>
        <a href="{{ route('kamars.create', ['kos_id' => $kos->id]) }}" class="btn">+ Tambah Kamar</a>
    </div>
</div>

<div class="km-form-card">

    <div style="margin-bottom:25px;">
        @if($kos->foto)
            <img
                src="{{ asset('storage/' . $kos->foto) }}"
                alt="{{ $kos->nama_kos }}"
                style="width:100%; max-height:350px; object-fit:cover; border-radius:14px;"
            >
        @else
            <div style="width:100%; height:220px; display:flex; align-items:center; justify-content:center; background:#f5eadb; border-radius:14px; color:#80664f;">
                Belum ada foto kos
            </div>
        @endif
    </div>

    <div class="km-form-heading">
        <div>
            <h2>{{ $kos->nama_kos }}</h2>
            <p>Informasi properti kos</p>
        </div>
    </div>

    <div class="km-form-grid">

        <div class="form-group">
            <label>Nama Pemilik</label>
            <input type="text" value="{{ $kos->user->name ?? '-' }}" readonly>
        </div>

        <div class="form-group">
            <label>Jumlah Kamar</label>
            <input type="text" value="{{ $kos->kamars->count() }} kamar" readonly>
        </div>

        <div class="form-group" style="grid-column:1 / -1;">
            <label>Alamat Kos</label>
            <textarea rows="3" readonly>{{ $kos->alamat ?? 'Belum ada alamat' }}</textarea>
        </div>

        <div class="form-group" style="grid-column:1 / -1;">
            <label>Deskripsi</label>
            <textarea rows="4" readonly>{{ $kos->deskripsi ?? 'Belum ada deskripsi' }}</textarea>
        </div>

    </div>

    <div class="km-form-heading" style="margin-top:30px;">
        <div>
            <h3>Daftar Kamar</h3>
            <p>Kamar yang terdaftar pada {{ $kos->nama_kos }}.</p>
        </div>
    </div>

    <div class="table-wrap">
        <table class="km-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Kamar</th>
                    <th>Tipe Kamar</th>
                    <th>Harga</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($kos->kamars as $kamar)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $kamar->nomor_kamar }}</td>
                        <td>{{ $kamar->tipe_kamar }}</td>
                        <td>Rp {{ number_format($kamar->harga, 0, ',', '.') }}</td>
                        <td>{{ $kamar->status }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">
                            <div class="km-empty">
                                <strong>Belum Ada Kamar</strong>
                                <p>Belum ada kamar yang terdaftar pada kos ini.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
