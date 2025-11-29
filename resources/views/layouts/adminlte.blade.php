@extends('adminlte::page')

@section('title', 'Dashboard Admin')

@section('content_header')
    <h1>Dashboard</h1>
@stop

@section('content')
    <div class="row">

        <!-- total catatan -->
        <div class="col-md-3">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{ $totalCatatan }}</h3>
                    <p>Total Catatan</p>
                </div>
                <div class="icon">
                    <i class="fas fa-book"></i>
                </div>
            </div>
        </div>


        <!-- total kategoru -->
        <div class="col-md-3">
            <div class="small-box bg-primary">
                <div class="inner">
                    <h3>{{ $totalKategori }}</h3>
                    <p>Total Kategori</p>
                </div>
                <div class="icon">
                    <i class="fas fa-book"></i>
                </div>
            </div>
        </div>

    </div>

    <!-- grafik catatan per kategori -->
    <div class="row mt-3">
        <div class="col-md-12">
            <div class="card card-primary">
                <div class="card-header">
                    <h3>Jumlah Catatan Berdasarkan Kategori</h3>
                </div>
                <div class="card-body">
                    <canvas id="catatanChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

@stop

@section('css')
@stop

@section('js')
    <!-- import library chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // mengambil elemen canvas untuk grafik
        const ctx = document.getElementById('catatanChart').getContext('2d');

        // mengambil data dari controller
        const labels = @json($labels);
        const totals = @json($totals);

        // membuat grafik
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Catatan',
                    data: totals,
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            // opsi untuk menampilkan grafik dengan menyesuaikan layar
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    </script>

@stop
