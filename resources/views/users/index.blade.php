
@extends('layouts.app')

@section('title', 'Data User')
@section('page_heading', 'Data User')

@section('content')

<div class="km-page-heading">
    <div>
        <h1>Data User</h1>
        <p>Kelola akun pengguna sistem KostMarket.</p>
    </div>

    <a href="{{ route('users.create') }}" class="btn">
        + Tambah User
    </a>
</div>

<div class="card km-table-card">

    <div class="km-table-heading">
        <h3>Daftar User</h3>
        <p>Informasi akun pengguna yang terdaftar.</p>
    </div>

    <div class="table-wrap">
        <table class="km-table">

            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Tanggal Terdaftar</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td class="km-customer-name">
                            {{ $user->name }}
                        </td>

                        <td>{{ $user->email }}</td>
                        <td>{{ ucfirst($user->role ?? 'pelanggan') }}</td>

                        <td>
                            {{ $user->created_at ? $user->created_at->format('d-m-Y') : '-' }}
                        </td>

                        <td>
                            <div class="km-actions">

                                <a href="{{ route('users.edit', $user->id) }}"
                                   class="km-edit-btn">
                                    Edit
                                </a>

                                <form action="{{ route('users.destroy', $user->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="km-delete-btn">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5">
                            <div class="km-empty">
                                <div>👤</div>
                                <strong>Belum Ada Data User</strong>
                                <p>Silakan tambahkan user terlebih dahulu.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
