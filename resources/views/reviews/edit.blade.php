
@extends('layouts.app')

@section('title', 'Edit Ulasan')
@section('page_heading', 'Edit Ulasan')

@section('content')

<div class="km-page-heading">
    <div>
        <h1>Edit Ulasan</h1>
        <p>Perbarui penilaian dan komentar kamar.</p>
    </div>
</div>

<div class="km-form-card">

    <div class="km-form-heading">
        <div class="km-form-icon">⭐</div>
        <div>
            <h3>Formulir Edit Ulasan</h3>
            <p>Silakan perbarui informasi ulasan di bawah ini.</p>
        </div>
    </div>

    <form action="{{ route('reviews.update', $review->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="km-form-group">
            <label for="customer_id">Nama Customer</label>

            <select name="customer_id" id="customer_id" required>
                @foreach($customers as $customer)
                    <option value="{{ $customer->id }}"
                        @selected(old('customer_id', $review->customer_id) == $customer->id)>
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
                @foreach($kamars as $kamar)
                    <option value="{{ $kamar->id }}"
                        @selected(old('kamar_id', $review->kamar_id) == $kamar->id)>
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
                @for($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}"
                        @selected(old('rating', $review->rating) == $i)>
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
            >{{ old('komentar', $review->komentar) }}</textarea>

            @error('komentar')
                <span class="km-field-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="km-form-divider"></div>

        <div class="km-form-buttons">
            <button type="submit" class="km-save-btn">
                Simpan Perubahan
            </button>

            <a href="{{ route('reviews.index') }}" class="km-back-btn">
                Kembali
            </a>
        </div>

    </form>

</div>

@endsection
