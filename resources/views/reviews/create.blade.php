
@extends('layouts.app')

@section('title', 'Tambah Ulasan')
@section('page_heading', 'Tambah Ulasan')

@section('content')

<div class="km-page-heading">
    <div>
        <h1>Tambah Ulasan</h1>
        <p>Berikan penilaian dan komentar terhadap kamar KostMarket.</p>
    </div>
</div>

<div class="km-form-card">

    <div class="km-form-heading">
        <div class="km-form-icon">⭐</div>
        <div>
            <h3>Formulir Ulasan</h3>
            <p>Isi informasi dan berikan penilaian kamar.</p>
        </div>
    </div>

    <form action="{{ route('reviews.store') }}" method="POST">
        @csrf

        <div class="km-form-group">
            <label for="customer_id">Nama Customer</label>

            <select name="customer_id" id="customer_id" required>
                <option value="">-- Pilih Customer --</option>

                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}"
                        @selected(old('customer_id') == $customer->id)>
                        {{ $customer->nama_customer }}
                    </option>
                @endforeach
            </select>

            @error('customer_id')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="kamar_id">Nomor Kamar</label>

            <select name="kamar_id" id="kamar_id" required>
                <option value="">-- Pilih Kamar --</option>

                @foreach($kamars as $kamar)
                    <option value="{{ $kamar->id }}"
                        @selected(old('kamar_id') == $kamar->id)>
                        {{ $kamar->nomor_kamar }} - {{ $kamar->tipe_kamar }}
                    </option>
                @endforeach
            </select>

            @error('kamar_id')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="rating">Rating</label>

            <select name="rating" id="rating" required>
                <option value="">-- Pilih Rating --</option>

                @for($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}"
                        @selected(old('rating') == $i)>
                        {{ $i }} / 5 ⭐
                    </option>
                @endfor
            </select>

            @error('rating')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-group">
            <label for="komentar">Komentar</label>

            <textarea
                name="komentar"
                id="komentar"
                placeholder="Tuliskan ulasan kamar..."
            >{{ old('komentar') }}</textarea>

            @error('komentar')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-divider"></div>

        <div class="km-form-buttons">
            <button type="submit" class="km-save-btn">
                Simpan Ulasan
            </button>

            <a href="{{ route('reviews.index') }}" class="km-back-btn">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection
