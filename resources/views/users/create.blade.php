
@extends('layouts.app')

@section('title', 'Tambah User')
@section('page_heading', 'Tambah User')

@section('content')

<div class="km-page-heading">
    <div>
        <h1>Tambah User</h1>
        <p>Tambahkan akun pengguna baru ke KostMarket.</p>
    </div>
</div>

<div class="km-form-card">

    <div class="km-form-heading">
        <div class="km-form-icon">👤</div>
        <div>
            <h3>Formulir Tambah User</h3>
            <p>Masukkan informasi akun pengguna dengan benar.</p>
        </div>
    </div>

    <form action="{{ route('users.store') }}" method="POST">
        @csrf

        <div class="km-form-group">
            <label for="name">Nama Lengkap</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Masukkan nama lengkap"
                required
            >
            @error('name')
                <span class="km-field-error">{{ $message }}</span>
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
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="role">Role Pengguna</label>
            <select name="role" id="role" required>
                <option value="pelanggan" @selected(old('role', 'pelanggan') === 'pelanggan')>Pelanggan Kos</option>
                <option value="pemilik" @selected(old('role') === 'pemilik')>Pemilik Kos</option>
                <option value="admin" @selected(old('role') === 'admin')>Admin</option>
            </select>
            @error('role') <span class="km-field-error">{{ $message }}</span> @enderror
        </div>

        <div class="km-form-group">
            <label for="no_hp">Nomor HP (khusus pelanggan)</label>
            <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx">
        </div>

        <div class="km-form-group">
            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Minimal 8 karakter"
                required
            >
            @error('password')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="password_confirmation">Konfirmasi Password</label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Ulangi password"
                required
            >
        </div>

        <div class="km-form-divider"></div>

        <div class="km-form-buttons">
            <button type="submit" class="km-save-btn">
                Simpan User
            </button>

            <a href="{{ route('users.index') }}" class="km-back-btn">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection
