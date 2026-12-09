
@extends('layouts.app')

@section('title', 'Tambah Customer')
@section('page_heading', 'Tambah Customer')

@section('content')

<div class="km-page-heading">
    <div>
        <span class="km-page-label">MANAJEMEN PENGHUNI</span>
        <h1>Tambah Customer</h1>
        <p>Tambahkan informasi customer baru ke dalam KostMarket.</p>
    </div>
</div>

@if($errors->any())
    <div class="km-alert error">
        <strong>Periksa kembali data yang kamu masukkan.</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card km-form-card">

    <div class="km-form-heading">
        <div class="km-form-icon">👤</div>
        <div>
            <h3>Informasi Customer</h3>
            <p>Lengkapi formulir berikut dengan benar.</p>
        </div>
    </div>

    <form action="{{ route('customers.store') }}" method="POST">
        @csrf

        <div class="km-form-group">
            <label for="nama_customer">Nama Customer</label>
            <input
                type="text"
                id="nama_customer"
                name="nama_customer"
                value="{{ old('nama_customer') }}"
                placeholder="Masukkan nama customer"
                required
            >

            @error('nama_customer')
                <small class="km-field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email') }}"
                placeholder="contoh@email.com"
                required
            >

            @error('email')
                <small class="km-field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="no_hp">Nomor Handphone</label>
            <input
                type="text"
                id="no_hp"
                name="no_hp"
                value="{{ old('no_hp') }}"
                placeholder="Masukkan nomor handphone"
                required
            >

            @error('no_hp')
                <small class="km-field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="alamat">Alamat</label>
            <textarea
                id="alamat"
                name="alamat"
                rows="4"
                placeholder="Masukkan alamat lengkap"
            >{{ old('alamat') }}</textarea>

            @error('alamat')
                <small class="km-field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="km-form-divider"></div>

        <div class="km-form-buttons">
            <button type="submit" class="km-save-btn">
                Simpan Customer
            </button>

            <a href="{{ route('customers.index') }}" class="km-back-btn">
                Kembali
            </a>
        </div>

    </form>
</div>

@endsection
