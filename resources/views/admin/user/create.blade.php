@extends('templates.app')

@section('content')
    <div class="w-75 d-block m-auto my-5 p-4">
        <h5 class="text-center my-3">Buat Data Staff</h5>
        <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div data-mdb-input-init class="form-outline mb-4">
                <input type="text" id="formName" class="form-control @error('name') is-invalid @enderror" name="name">
                <label class="form-label" for="formName">Nama Lengkap</label>
            </div>
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div data-mdb-input-init class="form-outline mb-4">
                <input type="email" id="formEmail" class="form-control @error('email') is-invalid @enderror" name="email">
                <label class="form-label" for="formEmail">Email</label>
            </div>
            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
            <div data-mdb-input-init class="form-outline mb-4">
                <input type="password" id="formPassword" class="form-control @error('password') is-invalid @enderror" name="password">
                <label class="form-label" for="formPassword">Password</label>
            </div>
            <button type="submit" class="btn btn-primary btn-block">BUAT</button>
        </form>
    </div>
@endsection
