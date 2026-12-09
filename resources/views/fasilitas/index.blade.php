
@extends('layouts.app')

@section('title', 'Data Fasilitas')
@section('page_heading', 'Data Fasilitas')

@section('content')

<div class="km-page-heading">
    <div>
        <h1>Data Fasilitas</h1>
        <p>Kelola informasi fasilitas KostMarket.</p>
    </div>

    <a href="{{ route('fasilitas.create') }}" class="btn">
        + Tambah Fasilitas
    </a>
</div>

<div class="card km-table-card">

    <div class="km-table-heading">
        <h3>Daftar Fasilitas</h3>
        <p>Informasi fasilitas yang tersedia.</p>
    </div>

    <div class="table-wrap">
        <table class="km-table">

            <thead>
                <tr>
                    <th>Nama Fasilitas</th>
                    <th>Deskripsi</th>
                    <th>Lokasi</th>
                    <th>Kondisi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($fasilitas as $item)
                    <tr>
                        <td class="km-customer-name">
                            {{ $item->nama_fasilitas }}
                        </td>

                        <td>{{ $item->deskripsi ?? '-' }}</td>

                        <td>{{ $item->lokasi ?? '-' }}</td>

                        <td>
                            <span class="km-status">
                                {{ ucfirst($item->kondisi) }}
                            </span>
                        </td>

                        <td>
                            <div class="km-actions">

                                <a href="{{ route('fasilitas.edit', $item->id) }}"
                                   class="km-edit-btn">
                                    Edit
                                </a>

                                <form action="{{ route('fasilitas.destroy', $item->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus fasilitas ini?')">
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
                                <div>✨</div>
                                <strong>Belum Ada Data Fasilitas</strong>
                                <p>Silakan tambahkan fasilitas terlebih dahulu.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>

@endsection
