@extends('templates.app')

@section('content')
    <div class="w-75 mx-auto my-5">
        <form action="{{ route('staff.promos.update', $promo['id']) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row mb-3">
                <div class="col-6">
                    <label for="promo_code" class="form-label">Kode Promo</label>
                    <input type="text" name="promo_code" id="promo_code"
                        class="form-control @error('promo_code') is-invalid @enderror" value="{{ $promo['promo_code'] }}">
                    @error('promo_code')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="discount" class="form-label">Durasi Film</label>
                    <input type="number" name="discount" id="discount"
                        class="form-control @error('discount') is-invalid @enderror" value="{{ $promo['discount'] }}">
                    @error('discount')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-6">
                    <label for="type" class="form-label">Tipe</label>
                    <select name="type" id="type">
                        <option value="percent">%</option>
                        <option value="rupiah" selected>Rupiah</option>
                    </select>
                    @error('type')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary">Kirim</button>
        </form>
    </div>
@endsection
