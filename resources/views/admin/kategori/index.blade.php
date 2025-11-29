@extends('adminlte::page')

@section('title', 'Data Kategori')

@section('content_header')
    <h1>Data Kategori</h1>
@stop 

@section('content')
<a href="{{route('kategori.create')}}" class="btn btn-primary mb-3">+ Tambah Kategori</a>

@if(session('success'))
    <div class="alert alert-success">{{session('success')}}</div>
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

<table class="table table-borderd">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($kategoris as $k)
        <tr>
            <td>{{ $k->nama }}</td>
            <td>
                <a href="{{ route('kategori.edit', $k->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('kategori.destroy', $k->id) }}" method="POST" style="display:inline;">
                @csrf     
                @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@stop