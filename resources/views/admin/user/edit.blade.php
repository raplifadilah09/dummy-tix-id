@extends('templates.app')

@section('content')
    <div class="w-75 d-block m-auto my-5 p-4">
        <h5 class="text-center my-3">Edit Data Pengguna & Staff</h5>
        <form method="POST" action="{{ route('admin.users.update', $user['id']) }}">
            @csrf
            <!-- mengubah method POST menjadi PUT seperti routenya -->
            @method('PUT')
            <div class="mb-3">
                <label for="name" class="form-label">Nama Pengguna / Staff</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ $user ['name'] }}">
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <textarea id="email" cols="30" rows="5" class="form-control @error('email') is-invalid @enderror" name="email">{{ $user['email'] }}</textarea>
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <textarea id="password" cols="30" rows="5" class="form-control @error('password') is-invalid @enderror" name="password"></textarea>
                @error('password')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Tambah Data</button>
        </form>
    </div>
@endsection
