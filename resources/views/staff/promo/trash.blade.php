@extends('templates.app')

@section('content')
<div class="container my-3">
    <div class="d-flex justify-content-end mb-2">
        <a href="{{ route('staff.schedules.index') }}" class="btn btn-secondary ">Kembali</a>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalAdd">Tambah Data</button>
    </div>
    <h3 class="my-3">Data Jadwal Tayangan</h3>
    @if (Session::get('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
     @if (Session::get('error'))
        <div class="alert alert-danger">{{ Session::get('error') }}</div>
         @endif
    <table class="table table-bordered">
        <tr>
            <th>#</th>
            <th>Nama Bioskop</th>
            <th>Judul Film</th>
            <th>Aksi</th>
        </tr>

        @foreach ($scheduleTrash as $key => $schedule )
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $schedule['cinema']['name'] ?? ''}}</td>
                <td>{{ $schedule['movie']['title'] ?? ''}}</td>
                <td class="d-flex">
                    <form action="{{ route('staff.schedules.restore', $schedule->id)}}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-success ms-2>Kembalikan">
                            Kembalikan
                        </button>
                    </form>
                    <form action="{{ route('staff.schedules.delete_permanent', $schedule->id)}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger ms-2>Kembalikan">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</div>
@endsection


