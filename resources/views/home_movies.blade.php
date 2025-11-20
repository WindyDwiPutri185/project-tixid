@extends('templates.app')

@section('content')
    <div class="container my-5">
        {{-- form search gunakan method = "GET" karena formnya memanggil data bukan menyimpan data, actionnya kosong untk diarahkan ke proses yg sama (tetap disini) --}}
        <form action="" method="GETm">
            @csrf
            <div class="row">
                <div class="col-10">
                    <input type="text" name="search_movie" placeholder="Cari Judul film..." class="form-control">
                </div>
                <div class="col-2">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </div>
            </div>
        </form>
        <div class="mt-3 d-flex justify-content-center container gap-3">
             @foreach ($movies as $movie)
            <div class="card shadow-sm" style="width: 15rem;">
            <img src="{{ asset('storage/' . $movie->poster) }}" class="card-img-top" alt="{{ $movie->title }}" style="height: 280px; object-fit:cover;"/>
            <div class="card-body text-center p-2">
                <a href="{{ route('schedules.detail', $movie['id']) }}" class="btn btn-primary w-100 fw-bold"> Beli Tiket </a>
            </div>
        </div>
        @endforeach
        </div>
    </div>
@endsection
