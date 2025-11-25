@extends('templates.app')

@section('content')
    <div class="container mt-3">
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
          @if (Session::get('error'))
            <div class="alert alert-danger">{{ Session::get('error') }}</div>
        @endif
        <div class="d-flex justify-content-end">
              <a href="{{ route('admin.cinemas.export') }}" class="btn btn-secondary me-2"> Export (.xlsx)</a>
              {{-- <a href="{{ route('admin.cinemas.trash') }}" class="btn btn-secondary ">Data Sampah</a> --}}
            <a href="{{ route('admin.cinemas.create') }}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5 class="mt-3">Data Bioskop</h5>
        <table class="table table-bordered" id="tableCinema">
            <tr>
                <th>#</th>
                <th>Nama Bioskop</th>
                <th>Lokasi</th>
                <th>Aksi</th>
            </tr>
            <!-- $cinemas dari compact -->
             <!-- foreach karena $cinemas pake ::all() datanya lebih dari satu dan berbentuk array -->
        </table>
    </div>
@endsection

@push('script')
<script>
    $(function() {
        $("#tableCinema").DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route('admin.cinemas.datatables') }}',
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'location', name: 'location' },
                { data: 'action', name: 'action', orderable: false, searchable: false },
            ]
        });
    });

    function showModal(item) {
        let image = "{{ asset('storage') }}" + "/" + item.poster;
        let content = `
            <img src="${image}" width="120" class="d-block mx-auto my-3">
            <ul>
                <li>Judul : ${item.title}</li>
                <li>Duration : ${item.duration}</li>
                <li>Genre : ${item.genre}</li>
                <li>Sutradara : ${item.director}</li>
                <li>Usia Minimal : <span class="badge badge-danger">${item.age_rating}</span></li>
                <li>Sinopsis : ${item.description}</li>
            </ul>
        `;
        document.querySelector('#modalDetailBody').innerHTML = content;
        new bootstrap.Modal(document.querySelector('#modalDetail')).show();
    }
</script>
@endpush
