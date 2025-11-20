@extends('templates.app')

@section('content')
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    <div class="container mt-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.promos.trash') }}" class="btn btn-secondary me-2">Data Sampah</a>
            <a href="{{ route('staff.promos.export') }}" class="btn btn-secodary me-2">Export (.xlsx)</a>
            <a href="{{ route('staff.promos.create') }}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5 class="mt-3">Data Promo</h5>
        <table class="table table-bordered" id="promosTable">
            <tr>
                <th>No</th>
                <th>Kode Diskon</th>
                <th>Discount</th>
                <th>Tipe</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            @foreach ($promos as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item['promo_code'] }}</td>
                    <td>{{ $item['discount'] }}</td>
                    <td>{{ $item['type'] }}</td>
                    <td>
                        @if ($item['actived'] == 1)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Non-aktif</span>
                        @endif
                    </td>
                    <td class="d-flex justify-content-center">
                        <a href="{{ route('staff.promos.edit', $item['id']) }}" class="btn btn-primary me-2">Edit</a>
                        <form action="{{ route('staff.promos.delete', $item['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger me-2">Hapus</button>
                        </form>
                        <form action="{{ route('staff.promos.toggle', $item->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            {{-- jika actived true, munculkan opsi untuk non-aktif film --}}
                            @if ($item['actived'] == 1)
                                <button type="submit" class="btn btn-warning">Non-aktifkan</button>
                            @endif
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection

@push('script')
    <script>
        $(function () {
            $('#promosTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('staff.promos.datatables') }}",
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
                    { data: 'promo_code', name: 'promo_code'},
                    { data: 'discount', name: 'discount'},
                    { data: 'type', name: 'type'},
                    { data: 'active_badge', name: 'active_badge'},
                    { data: 'action', name: 'action', orderable: false, searchable: false},
                ]
            });
        });
    </script>
@endpush
