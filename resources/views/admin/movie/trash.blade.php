@extends('templates.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        @if (Session::get('failed'))
            <div class="alert alert-danger">{{ Session::get('failed') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.movies.index') }}" class="btn btn-secondary me-2">Kembali</a>
        </div>
        <h5 class="mt-3">Data Film</h5>
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Poster</th>
                <th>Judul Film</th>
                <th>Aksi</th>
            </tr>
            @foreach ($movieTrash as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>
                        {{-- memunculkan gambar yang di download asset ('storage/ .alamat') --}}
                        <img src="{{ asset('storage/' . $item['poster']) }}" width="120">
                    </td>
                    <td>{{ $item['title'] }}</td>
                    <td class="d-flex justify-content-center">
                        <form action="{{ route('admin.movies.restore', $item['id']) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success me-2">Kembalikan</button>
                        </form>
                        <form action="{{ route('admin.movies.delete_permanent', $item['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger me-2">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
