@extends('templates.app')

@section('content')
    <div class="container mt-3">
        {{-- Pesan sukses --}}
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif

        {{-- Tombol di pojok kanan atas --}}
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('staff.promos.export') }}" class="btn btn-secondary me-2">Export (.xlsx)</a>
            <a href="{{ route('staff.promos.create') }}" class="btn btn-success">Tambahkan Data</a>
        </div>

        <h5 class="mt-3">Data Promo</h5>

        {{-- Tabel DataTables --}}
        <table class="table table-bordered" id="tablePromo">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kode Promo</th>
                    <th>Total Potongan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
@endsection

@push('script')
    <script>
        $(function() {
            $('#tablePromo').DataTable({
                processing: true, // menampilkan animasi loading
                serverSide: true, // data diolah dari controller (bukan semua langsung di-load)
                ajax: "{{ route('staff.promos.datatables') }}", // ambil data JSON dari route
                columns: [
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'promo_code',
                        name: 'promo_code'
                    },
                    {
                        data: 'discount',
                        name: 'discount'
                    },
                    {
                        data: 'actions', // ✅ ubah dari 'btnActions' ke 'actions'
                        name: 'actions',
                        orderable: false,
                        searchable: false
                    },
                ]
            });
        });
    </script>
@endpush
 