@extends('adminlte::page')

@section('title', 'Ganti Password Admin')

@section('content_header')
    <h1>Ganti Password</h1>
@stop

@section('content')
<div class="card col-md-6">
    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('admin.password.update') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Password Lama</label>
                <input type="password" name="current_password" class="form-control">
            </div>

            <div class="form-group mt-2">
                <label>Password Baru</label>
                <input type="password" name="new_password" class="form-control">
            </div>

            <div class="form-group mt-2">
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="new_password_confirmation" class="form-control">
            </div>

            <button class="btn btn-primary mt-3">Simpan</button>
        </form>

    </div>
</div>
@stop
