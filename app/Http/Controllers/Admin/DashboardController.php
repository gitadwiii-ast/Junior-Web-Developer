<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total semua catatan
        $totalCatatan = DB::table('catatans')->count();
        // Total semua kategori 
        $totalKategori = DB::table('kategoris')->count();

        // Jumlah catatan per kategori
        $dataKategori = DB::table('catatans')
            ->join('kategoris', 'catatans.kategori_id', '=', 'kategoris.id')
            ->select('kategoris.nama as kategori', DB::raw('COUNT(*) as total'))
            ->groupBy('kategoris.nama')
            ->orderBy('kategoris.nama', 'ASC')
            ->get();

        // Menyiapkan data untuk chart
        $labels = $dataKategori->pluck('kategori');
        $totals = $dataKategori->pluck('total');

        // untuk membuat variabel menjadi array
        return view('layouts.adminlte', compact('totalCatatan', 'totalKategori', 'labels', 'totals'));
        
    }
}
