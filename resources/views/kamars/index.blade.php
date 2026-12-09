@extends('layouts.app')

@section('title', 'Data Kamar')
@section('page_heading', 'Data Kamar')

@section('content')

    <div class="km-page-heading">
        <div>
            <h1>Data Kamar</h1>
            <p>Kelola informasi kamar kost KostMarket.</p>
        </div>

        <a href="{{ route('kamars.create') }}" class="btn">
            + Tambah Kamar
        </a>
    </div>

    <div class="card km-table-card">

        <div class="km-table-heading">
            <h3>Daftar Kamar</h3>
            <p>Informasi kamar, foto, fasilitas, harga, dan ketersediaan.</p>
        </div>

        <div class="table-wrap">
            <table class="km-table">
                <thead>
                    <tr>
                        <th>Foto Kamar</th>
                        <th>Nama Kos</th>
                        <th>Nomor Kamar</th>
                        <th>Tipe Kamar</th>
                        <th>Jenis Tarif</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Fasilitas</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($kamars as $kamar)
                        <tr>

                            {{-- FOTO KAMAR --}}
                            <td>
                                <div style="display:flex; gap:6px; flex-wrap:wrap;">
                                    @forelse($kamar->fotos as $foto)
                                        <img src="{{ asset('storage/' . $foto->path) }}" alt="Foto {{ $kamar->nomor_kamar }}"
                                            style="width:75px;height:65px;object-fit:cover;border-radius:8px;">
                                    @empty
                                        <span>- Belum ada foto</span>
                                    @endforelse
                                </div>
                            </td>

                            {{-- NAMA KOS --}}
                            <td>
                                <strong>
                                    {{ $kamar->kos->nama_kos ?? 'Kos tidak ditemukan' }}
                                </strong>
                            </td>

                            {{-- NOMOR KAMAR --}}
                            <td class="km-customer-name">
                                {{ $kamar->nomor_kamar }}
                            </td>

                            {{-- TIPE KAMAR --}}
                            <td>
                                {{ $kamar->tipe_kamar }}
                            </td>

                            {{-- JENIS TARIF --}}
                            <td>
                                @if ($kamar->tipe_sewa === 'bulanan')
                                    <span
                                        style="background:#e8f2ff;color:#245b9e;padding:5px 10px;border-radius:12px;font-size:12px;">
                                        Bulanan
                                    </span>
                                @else
                                    <span
                                        style="background:#fff0dc;color:#a65b12;padding:5px 10px;border-radius:12px;font-size:12px;">
                                        Harian
                                    </span>
                                @endif
                            </td>

                            {{-- HARGA --}}
                            <td>
                                <strong>
                                    Rp {{ number_format($kamar->harga, 0, ',', '.') }}
                                </strong>
                                <small style="display:block;color:#888;margin-top:4px;">
                                    / {{ $kamar->tipe_sewa === 'bulanan' ? 'bulan' : 'hari' }}
                                </small>
                            </td>

                            {{-- STATUS --}}
                            <td>
                                <span
                                    class="km-status {{ strtolower($kamar->status) !== 'tersedia' ? 'unavailable' : '' }}">
                                    {{ ucfirst($kamar->status) }}
                                </span>
                            </td>

                            {{-- FASILITAS --}}
                            <td>
                                @forelse($kamar->fasilitas as $item)
                                    <span
                                        style="display:inline-block;background:#e8f2ff;color:#245b9e;padding:5px 9px;border-radius:12px;margin:2px;font-size:12px;">
                                        {{ $item->nama_fasilitas }}
                                    </span>
                                @empty
                                    <span>Belum dipilih</span>
                                @endforelse
                            </td>

                            {{-- DESKRIPSI --}}
                            <td>
                                {{ $kamar->deskripsi ?? '-' }}
                            </td>

                            {{-- AKSI --}}
                            <td>
                                <div class="km-actions">

                                    <a href="{{ route('kamars.edit', $kamar->id) }}" class="km-edit-btn">
                                        Edit
                                    </a>

                                    <form action="{{ route('kamars.destroy', $kamar->id) }}" method="POST"
                                        onsubmit="return confirm('Apakah kamu yakin ingin menghapus kamar ini?')">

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
                            <td colspan="10">
                                <div class="km-empty">
                                    <div>🏠</div>
                                    <strong>Belum Ada Data Kamar</strong>
                                    <p>Silakan tambahkan data kamar terlebih dahulu.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

@endsection
