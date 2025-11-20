@extends('templates.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.promos.index') }}" class="btn btn-secondary me-2">Kembali</a>
        </div>
        <h5 class="mt-3">Data Sampah Promo</h5>
        <table class="table table-bordered">
            <tr>
                <th>No</th>
                <th>Kode Diskon</th>
                <th>Discount</th>
                <th>Tipe</th>
                <th>Aksi</th>
            </tr>
            @foreach ($promoTrash as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item['promo_code'] }}</td>
                    <td>{{ $item['discount'] }}</td>
                    <td>{{ $item['type'] }}</td>
                    <td class="d-flex justify-content-center">
                        <form action="{{ route('staff.promos.restore', $item['id'])}}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-success ms-2">Kembalikan</button>
                        </form>
                        <form action="{{ route('staff.promos.delete_permanent', $item['id'])}}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger ms-2">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
