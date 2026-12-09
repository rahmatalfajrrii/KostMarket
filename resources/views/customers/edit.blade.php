
@extends('layouts.app')

@section('title', 'Edit Customer')
@section('page_heading', 'Edit Customer')

@section('content')

<div class="km-page-heading">
    <div>
        <span class="km-page-label">MANAJEMEN PENGHUNI</span>
        <h1>Edit Customer</h1>
        <p>Perbarui informasi customer KostMarket.</p>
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
            <p>Perbarui informasi customer yang dipilih.</p>
        </div>
    </div>

    <form action="{{ route('customers.update', $customer->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="km-form-group">
            <label for="nama_customer">Nama Customer</label>
            <input
                type="text"
                id="nama_customer"
                name="nama_customer"
                value="{{ old('nama_customer', $customer->nama_customer) }}"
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
                value="{{ old('email', $customer->email) }}"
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
                value="{{ old('no_hp', $customer->no_hp) }}"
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
            >{{ old('alamat', $customer->alamat) }}</textarea>

            @error('alamat')
                <small class="km-field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="km-form-divider"></div>

        <div class="km-form-buttons">
            <button type="submit" class="km-save-btn">
                Simpan Perubahan
            </button>

            <a href="{{ route('customers.index') }}" class="km-back-btn">
                Kembali
            </a>
        </div>

    </form>
</div>

@endsection
