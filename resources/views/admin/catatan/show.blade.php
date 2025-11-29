@extends('adminlte::page')

@section('title', 'Detail Catatan')

@section('content_header')
    <h1>Detail Catatan</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">

        <div class="mb-3">
            <label><strong>Judul:</strong></label>
            <p>{{ $catatan->judul }}</p>
        </div>

        <div class="mb-3">
            <label><strong>Kategori:</strong></label>
            <p>{{ $catatan->kategori->nama ?? '-' }}</p>
        </div>

        <div class="mb-3">
            <label><strong>Tanggal:</strong></label>
            <p>{{ $catatan->tanggal }}</p>
        </div>

        <div class="mb-3">
            <label><strong>Isi Catatan:</strong></label>
            <div class="border p-3 rounded" style="background: #f9f9f9;">
                {!! nl2br(e($catatan->isi)) !!}
            </div>
        </div>


    </div>

    <div class="card-footer">
        <a href="{{ route('catatan.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@stop
