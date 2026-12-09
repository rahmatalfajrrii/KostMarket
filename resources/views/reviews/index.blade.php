
@extends('layouts.app')

@section('title', 'Data Ulasan')
@section('page_heading', 'Data Ulasan')

@section('content')

<div class="km-page-heading">
    <div>
        <h1>Data Ulasan</h1>
        <p>Kelola ulasan dan penilaian kamar KostMarket.</p>
    </div>

    <a href="{{ route('reviews.create') }}" class="km-save-btn">
        + Tambah Ulasan
    </a>
</div>

@if(session('success'))
    <div class="km-alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="km-form-card">

    <div class="km-form-heading">
        <div class="km-form-icon">⭐</div>
        <div>
            <h3>Daftar Ulasan Pelanggan</h3>
            <p>Informasi penilaian dan komentar pelanggan.</p>
        </div>
    </div>

    <div class="km-table-wrapper">
        <table class="km-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Customer</th>
                    <th>Nomor Kamar</th>
                    <th>Rating</th>
                    <th>Komentar</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($reviews as $review)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $review->customer->nama_customer ?? '-' }}
                        </td>

                        <td>
                            {{ $review->kamar->nomor_kamar ?? '-' }}
                        </td>

                        <td>
                            <span class="km-review-rating">
                                {{ $review->rating }} / 5 ⭐
                            </span>
                        </td>

                        <td>
                            {{ $review->komentar ?? '-' }}
                        </td>

                        <td>
                            <div class="km-table-actions">

                                <a href="{{ route('reviews.edit', $review->id) }}"
                                   class="km-action-edit">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('reviews.destroy', $review->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="km-action-delete">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="km-table-empty">
                            Belum ada data ulasan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
