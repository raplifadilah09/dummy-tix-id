@extends('templates.app')

@section('content')
<div class="container mt-3">
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.users.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
        <a href="{{ route('admin.users.create') }}" class="btn btn-success">Tambah Data</a>
    </div>

    <h5 class="mt-3">Data Pengguna & Staff</h5>

    <table class="table table-bordered" id="tableUser">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>
@endsection

@push('script')
<script>
    $(function() {
        $('#tableUser').DataTable({
            processing: true, // tampilkan loading
            serverSide: true, // proses data di controller
            ajax: "{{ route('admin.users.datatables') }}", // ambil data dari route
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
                { data: 'role', name: 'role' },
                { data: 'actions', name: 'actions', orderable: false, searchable: false },
            ]
        });
    });
</script>
@endpush
