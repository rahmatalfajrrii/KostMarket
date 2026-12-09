
@extends('layouts.app')

@section('title', 'Edit User')
@section('page_heading', 'Edit User')

@section('content')

<div class="km-page-heading">
    <div>
        <h1>Edit User</h1>
        <p>Perbarui informasi akun pengguna KostMarket.</p>
    </div>
</div>

<div class="km-form-card">

    <div class="km-form-heading">
        <div class="km-form-icon">👤</div>
        <div>
            <h3>Formulir Edit User</h3>
            <p>Periksa dan perbarui informasi akun pengguna.</p>
        </div>
    </div>

    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="km-form-group">
            <label for="name">Nama Lengkap</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $user->name) }}"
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
                value="{{ old('email', $user->email) }}"
                placeholder="Masukkan alamat email"
                required
            >
            @error('email')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="role">Role Pengguna</label>
            <select name="role" id="role" required>
                <option value="pelanggan" @selected(old('role', $user->role) === 'pelanggan')>Pelanggan Kos</option>
                <option value="pemilik" @selected(old('role', $user->role) === 'pemilik')>Pemilik Kos</option>
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
            </select>
            @error('role') <span class="km-field-error">{{ $message }}</span> @enderror
        </div>

        <div class="km-form-group">
            <label for="password">Password Baru</label>
            <input
                type="password"
                id="password"
                name="password"
                placeholder="Kosongkan jika tidak ingin mengubah password"
            >

            <small style="color: #999; display: block; margin-top: 7px;">
                Isi hanya jika ingin mengganti password. Minimal 8 karakter.
            </small>

            @error('password')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="password_confirmation">
                Konfirmasi Password Baru
            </label>
            <input
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Ulangi password baru"
            >
        </div>

        <div class="km-form-divider"></div>

        <div class="km-form-buttons">
            <button type="submit" class="km-save-btn">
                Simpan Perubahan
            </button>

            <a href="{{ route('users.index') }}" class="km-back-btn">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection
