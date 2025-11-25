@extends('templates.app')

@section('content')
<div class="w-75 m-auto my-5 p-4">
    <h5 class="text-center my-3">Buat Promo</h5>
    <form method="POST" action="{{ route('staff.promos.store') }}">
        @csrf
        <div class="mb-3">
            <label for="promo_code">Kode Promo</label>
            <input type="text" id="promo_code" class="form-control @error('promo_code') is-invalid
            @enderror" name="promo_code" value="{{ old('promo_code') }}">
        </div>
        @error('promo_code')
            <small class="text-danger">{{ $message }}</small>
        @enderror

        <div class="mb-3">
            <label for="type">Tipe Promo</label>
            <select name="type" id="type" class="form-control @error('type') is-invalid
            @enderror">
                <option value="">Tipe</option>
                <option value="percent">%</option>
                <option value="rupiah">Rupiah</option>
            </select>
        </div>
        @error('type')
            <small class="text-danger">{{ $message }}</small>
        @enderror

        <div class="mb-3">
            <label for="discount">Jumlah Potongan</label>
            <input type="number" id="discount" class="form-control @error('discount')
            @enderror" name="discount" value="{{ old('discount') }}">
        </div>
        @error('discount')
            <small class="text-danger">{{ $message }}</small>
        @enderror
        <button type="submit" class="btn btn-primary">Buat</button>
    </form>
</div>
@endsection
