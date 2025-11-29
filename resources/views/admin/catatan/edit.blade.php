@extends('adminlte::page')

@section('title', 'Edit Catatan')

@section('content_header')
    <h1>Edit Catatan</h1>
@stop

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@section('content')
<form action="{{ route('catatan.update', $catatan->id) }}" method="POST">
    @csrf
    @method('PUT')

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan!</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Judul -->
    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="judul" value="{{ $catatan->judul }}" class="form-control" required>
    </div>

    <!-- Isi -->
    <div class="mb-3">
        <label>Isi</label>
        <textarea name="isi" class="form-control" rows="4" required>{{ $catatan->isi }}</textarea>
    </div>

    <!-- Kategori -->
    <div class="mb-3">
        <label>Kategori</label>
        <select name="kategori_id" class="form-control" required>
            <option value="">-- Pilih Kategori --</option>
            @foreach($kategoris as $k)
                <option value="{{ $k->id }}"
                    {{ $catatan->kategori_id == $k->id ? 'selected' : '' }}>
                    {{ $k->nama }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Tanggal -->
    <div class="mb-3">
        <label>Tanggal</label>
        <input type="date" name="tanggal" value="{{ $catatan->tanggal }}" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
    <a href="{{ route('catatan.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@stop
