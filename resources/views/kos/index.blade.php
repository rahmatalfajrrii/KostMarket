@extends('layouts.app')

@section('title', 'Data Kos')
@section('page_heading', 'Data Kos')

@section('content')

<div class="km-page-heading">
    <div>
        <h1>Data Kos</h1>
        <p>Kelola informasi properti kos yang terdaftar di KostMarket.</p>
    </div>

    <a href="{{ route('kos.create') }}" class="btn">
        + Tambah Kos
    </a>
</div>

<div class="card km-table-card">

    <div class="km-table-heading">
        <h3>Daftar Kos</h3>
        <p>Informasi kos, pemilik, alamat, dan jumlah kamar.</p>
    </div>

    <div class="table-wrap">
        <table class="km-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto Kos</th>
                    <th>Nama Kos</th>
                    <th>Pemilik</th>
                    <th>Alamat</th>
                    <th>Jumlah Kamar</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($kos as $item)
                    <tr>
                        <td>{{ $loop->iteration + ($kos->currentPage() - 1) * $kos->perPage() }}</td>

                        <td>
                            @if($item->foto)
                                <img
                                    src="{{ asset('storage/' . $item->foto) }}"
                                    alt="{{ $item->nama_kos }}"
                                    style="width:75px;height:65px;object-fit:cover;border-radius:8px;">
                            @else
                                <span>- Belum ada foto</span>
                            @endif
                        </td>

                        <td class="km-customer-name">
                            {{ $item->nama_kos }}
                        </td>

                        <td>
                            {{ $item->user->name ?? '-' }}
                        </td>

                        <td>
                            {{ $item->alamat ?? '-' }}
                        </td>

                        <td>
                            <strong>{{ $item->kamars->count() }}</strong> kamar
                        </td>

                        <td>
                            <div class="km-actions">

                                <a href="{{ route('kos.show', $item->id) }}"
                                   class="km-edit-btn">
                                    Detail
                                </a>

                                <a href="{{ route('kos.edit', $item->id) }}"
                                   class="km-edit-btn">
                                    Edit
                                </a>

                                @if($item->kamars->isEmpty())
                                    <form action="{{ route('kos.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kos ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="km-delete-btn">
                                            Hapus
                                        </button>
                                    </form>
                                @endif

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="7">
                            <div class="km-empty">
                                <div>🏠</div>
                                <strong>Belum Ada Data Kos</strong>
                                <p>Silakan tambahkan data kos terlebih dahulu.</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="padding:20px;">
        {{ $kos->links() }}
    </div>

</div>

@endsection
