@extends('templates.app')

@section('content')
<div class="w-75 m-auto my-5 p-4">
    <h5 class="text-center my-3">Edit Promo</h5>
    <form method="POST" action="{{ route('staff.promos.update', $promo->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="promo_code">Kode Promo</label>
            <input type="text" id="promo_code" class="form-control"
                   name="promo_code"
                   value="{{ old('promo_code', $promo->promo_code) }}">
        </div>

        <div class="mb-3">
            <label for="type">Tipe Promo</label>
            <select name="type" id="type" class="form-control">
                <option value="">Tipe</option>
                <option value="percent" {{ old('type', $promo->type) == 'percent' ? 'selected' : '' }}>%</option>
                <option value="rupiah" {{ old('type', $promo->type) == 'rupiah' ? 'selected' : '' }}>Rupiah</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="discount">Jumlah Potongan</label>
            <input type="text" id="discount" class="form-control"
                   name="discount"
                   value="{{ old('discount', $promo->discount) }}">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
