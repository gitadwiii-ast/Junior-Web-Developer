@extends('adminlte::page')

@section('title', 'Data Catatan')

@section('content_header')
    <h1>Data Catatan</h1>
@stop 

@section('content')
<a href="{{ route('catatan.create') }}" class="btn btn-primary mb-3">+ Tambah Catatan</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Terjadi Kesalahan!</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Judul</th>
            <th>Kategori</th>
            <th>Isi</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach($catatans as $c)
        <tr>
            <td>{{ $c->judul }}</td>
            <td>{{ $c->kategori->nama }}</td>
            <td>{{ $c->isi }}</td>
            <td>{{ $c->tanggal }}</td>

            <td>
                <!-- Tombol Edit -->
                <a href="{{ route('catatan.edit', $c->id) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <!-- Tombol Hapus -->
                <form action="{{ route('catatan.destroy', $c->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus catatan ini?')">
                        Hapus
                    </button>
                </form>
                <a href="{{ route('catatan.show', $c->id) }}" class="btn btn-success btn-sm">Detail</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@stop
